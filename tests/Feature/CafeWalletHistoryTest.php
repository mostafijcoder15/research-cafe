<?php

namespace Tests\Feature;

use App\Models\CafeWallet;
use App\Models\CafeWalletTransaction;
use App\Models\ResearchCafe;
use App\Services\CafeWalletHistory;
use App\Services\CafeWalletService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CafeWalletHistoryTest extends TestCase
{
    private CafeWalletService $wallets;
    private CafeWalletHistory $history;
    private ResearchCafe $member;
    private CafeWallet $wallet;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.prefix' => '',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('research_cafes', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->unsignedTinyInteger('has_cafe_wallet_access')->default(0);
            $table->unsignedTinyInteger('current_level')->default(0);
            $table->timestamps();
        });
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('create_type')->nullable();
            $table->string('session_type')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->string('start_time')->nullable();
            $table->unsignedBigInteger('host_member_id')->nullable();
            $table->timestamps();
        });
        Schema::create('seat_reservation_memberships', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id')->nullable();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->string('ref_no')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();
        });

        foreach ([
            '2026_12_09_130000_create_cafe_wallet_tables.php',
            '2026_12_13_000002_add_transaction_ref_to_cafe_wallet_audit_logs.php',
            '2026_12_13_000001_create_cafe_wallet_reference_sequences_table.php',
        ] as $migration) {
            (require database_path('migrations/' . $migration))->up();
        }

        $this->member = ResearchCafe::create(['has_cafe_wallet_access' => 1, 'first_name' => 'Host', 'last_name' => 'One']);
        $this->wallets = new CafeWalletService();
        $this->history = new CafeWalletHistory();
        $this->wallet = $this->wallets->activate($this->member, 1, ['opening_credit' => '20.00']);
    }

    private function moveTo(CafeWalletTransaction $tx, string $datetime): void
    {
        DB::table('cafe_wallet_transactions')->where('id', $tx->id)->update([
            'created_at' => $datetime,
            'updated_at' => $datetime,
        ]);
    }

    public function test_history_groups_months_and_maps_every_type(): void
    {
        $opening = CafeWalletTransaction::where('type', 'activation_credit')->first();
        $this->moveTo($opening, '2026-10-12 15:40:00');

        $credit = $this->wallets->credit($this->wallet->id, '50.00', 'Manual top-up', 1);
        $this->moveTo($credit, '2026-10-13 10:02:00');

        $host = ResearchCafe::create(['has_cafe_wallet_access' => 1, 'first_name' => 'Post', 'last_name' => 'Doctorel']);
        $event = DB::table('events')->insertGetId([
            'title' => 'Writing a Literature Review', 'create_type' => 'workshop', 'session_type' => 'espresso',
            'start_date' => '2026-12-26 12:30:00', 'host_member_id' => $host->id,
        ]);
        $bookingId = DB::table('seat_reservation_memberships')->insertGetId([
            'event_id' => $event, 'member_id' => $this->member->id, 'ref_no' => 'BKG-1', 'quantity' => 1,
        ]);

        $debit = $this->wallets->debit($this->wallet->id, '12.00', 'Seat booking · Writing a Literature Review', 1, [
            'source_type' => 'seat_booking',
            'source_id' => $bookingId,
            'metadata' => ['event_id' => $event, 'event_title' => 'Writing a Literature Review', 'qty' => 1],
        ]);
        $this->moveTo($debit, '2026-11-04 10:41:00');

        $refund = $this->wallets->refund($this->wallet->id, $debit->id, '7.50', 'Session cancelled by host', 1);
        $this->moveTo($refund, '2026-11-05 09:00:00');

        $hold = $this->wallets->placeHold($this->wallet->id, '10.00', 'Seat hold — Viva Clinic', 1, [
            'source_type' => 'seat_booking',
            'source_id' => $bookingId,
        ]);
        $this->moveTo($hold, '2026-12-02 09:30:00');

        $released = $this->wallets->placeHold($this->wallet->id, '8.50', 'Second hold', 1);
        $release = $this->wallets->releaseHold($this->wallet->id, $released->id, 'Reservation cancelled', 1);
        $this->moveTo($released, '2026-12-03 09:00:00');
        $this->moveTo($release, '2026-12-04 09:00:00');

        $captured = $this->wallets->placeHold($this->wallet->id, '5.00', 'Third hold', 1);
        $capture = $this->wallets->captureHold($this->wallet->id, $captured->id, 'Reservation settled', 1);
        $this->moveTo($captured, '2026-12-05 09:00:00');
        $this->moveTo($capture, '2026-12-06 09:00:00');

        $status = $this->wallets->changeStatus($this->wallet->id, 'frozen', 1, 'Check');

        $history = $this->history->build($this->wallet->fresh());

        // status_change and hold_capture never appear as their own rows.
        $refs = collect($history['rows'])->pluck('ref');
        $this->assertFalse($refs->contains($status->transaction_ref ?? CafeWalletTransaction::where('type', 'status_change')->value('transaction_ref')));
        $this->assertFalse($refs->contains($capture->transaction_ref));
        $this->assertTrue($refs->contains($release->transaction_ref));

        // Months are newest first.
        $this->assertSame(['2026-12', '2026-11', '2026-10'], array_column($history['groups'], 'key'));

        $byRef = collect($history['rows'])->keyBy('ref');

        // Payment: arrow up-right, dark amount, negative.
        $pay = $byRef[$debit->transaction_ref];
        $this->assertSame('Payment', $pay['kind']);
        $this->assertSame('fi-rr-arrow-up-right', $pay['icon']);
        $this->assertSame('−£12.00', $pay['amount_text']);
        $this->assertFalse($pay['pos']);
        $this->assertSame('Completed', $pay['status_text']);
        $this->assertSame('green', $pay['badge_class']);
        $this->assertSame('Writing a Literature Review', $pay['title']);
        $this->assertSame('BKG-1', $pay['booking_ref']);
        $this->assertSame('BKG-1', $pay['display_ref']);
        $this->assertSame('Espresso Session · 1 Seat', $pay['sub']);
        $this->assertSame('26 Dec 2026, 12:30 PM', $pay['session']);
        $this->assertSame('04 Nov 2026, 10:41 AM', $pay['date']);
        $this->assertSame('10:41 AM', $pay['time']);

        // Refund: undo icon, positive, related original ref.
        $ref = $byRef[$refund->transaction_ref];
        $this->assertSame('Refund', $ref['kind']);
        $this->assertSame('fi-rr-undo', $ref['icon']);
        $this->assertSame('+£7.50', $ref['amount_text']);
        $this->assertTrue($ref['pos']);
        $this->assertSame($debit->transaction_ref . ' · Writing a Literature Review', $ref['related']);

        // Credit: arrow down-left, green.
        $cred = $byRef[$credit->transaction_ref];
        $this->assertSame('Credit', $cred['kind']);
        $this->assertSame('fi-rr-arrow-down-left', $cred['icon']);
        $this->assertSame('+£50.00', $cred['amount_text']);
        $this->assertTrue($cred['pos']);

        // Open hold: clock icon, On Hold orange.
        $openHold = $byRef[$hold->transaction_ref];
        $this->assertSame('Hold', $openHold['kind']);
        $this->assertSame('fi-rr-clock', $openHold['icon']);
        $this->assertSame('−£10.00', $openHold['amount_text']);
        $this->assertSame('On Hold', $openHold['status_text']);
        $this->assertSame('orange', $openHold['badge_class']);

        // Settled holds flip to Completed green.
        $this->assertSame('Completed', $byRef[$released->transaction_ref]['status_text']);
        $this->assertSame('green', $byRef[$released->transaction_ref]['badge_class']);
        $this->assertSame('Completed', $byRef[$captured->transaction_ref]['status_text']);

        // hold_release is incoming money (Credit kind).
        $rel = $byRef[$release->transaction_ref];
        $this->assertSame('Credit', $rel['kind']);
        $this->assertSame('+£8.50', $rel['amount_text']);
        $this->assertTrue($rel['pos']);

        // Month totals: Oct in 70.00, out 0; Nov in 7.50, out 12.00;
        // Dec in 8.50, out 10.00 + 8.50 + 5.00 = 23.50 (hold_capture excluded).
        $groups = collect($history['groups'])->keyBy('key');
        $this->assertSame('£70.00', $groups['2026-10']['in_text']);
        $this->assertSame('£0.00', $groups['2026-10']['out_text']);
        $this->assertSame('£7.50', $groups['2026-11']['in_text']);
        $this->assertSame('£12.00', $groups['2026-11']['out_text']);
        $this->assertSame('£8.50', $groups['2026-12']['in_text']);
        $this->assertSame('£23.50', $groups['2026-12']['out_text']);

        // Counts per tab.
        $this->assertSame($history['total'], $history['counts']['all']);
        $this->assertSame(
            $history['counts']['all'],
            $history['counts']['Payment'] + $history['counts']['Credit'] + $history['counts']['Refund'] + $history['counts']['Hold']
        );
        $this->assertSame(1, $history['counts']['Payment']);
        $this->assertSame(1, $history['counts']['Refund']);
        $this->assertSame(3, $history['counts']['Hold']); // open + released + captured
    }

    public function test_card_topup_rows_show_success_status(): void
    {
        $topup = $this->wallets->memberTopUp($this->wallet->id, '25.00', 'Wallet top-up', [
            'external_reference' => 'ch_demo_1',
            'idempotency_key' => 'ch_demo_1',
            'metadata' => ['last4' => '4242', 'card_brand' => 'visa'],
        ]);

        $manual = $this->wallets->credit($this->wallet->id, '10.00', 'Manual credit', 1);

        $history = $this->history->build($this->wallet->fresh());
        $rows = collect($history['groups'])->flatMap(fn ($group) => $group['rows'])->keyBy('ref');

        $topupRow = $rows[$topup->transaction_ref];
        $this->assertSame('Credit', $topupRow['kind']);
        $this->assertSame('Success', $topupRow['status_text']);
        $this->assertSame('green', $topupRow['badge_class']);
        $this->assertSame('Manually Topped-up', $topupRow['sub']);

        // Non-card credits keep the normal Completed badge.
        $manualRow = $rows[$manual->transaction_ref];
        $this->assertSame('Completed', $manualRow['status_text']);
        $this->assertSame('green', $manualRow['badge_class']);
    }

    public function test_history_is_empty_without_wallet(): void
    {
        $history = $this->history->build(null);

        $this->assertSame([], $history['groups']);
        $this->assertSame(0, $history['total']);
        $this->assertSame(0, $history['counts']['all']);
    }
}
