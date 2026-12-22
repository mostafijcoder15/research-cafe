<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CafeWallet;
use App\Models\CafeWalletAuditLog;
use App\Models\CafeWalletTransaction;
use App\Models\ResearchCafe;
use App\Services\CafeWalletService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class CafeWalletServiceTest extends TestCase
{
    private CafeWalletService $wallets;
    private ResearchCafe $member;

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

        $migration = require database_path('migrations/2026_12_09_130000_create_cafe_wallet_tables.php');
        $migration->up();

        $migration = require database_path('migrations/2026_12_13_000002_add_transaction_ref_to_cafe_wallet_audit_logs.php');
        $migration->up();

        $migration = require database_path('migrations/2026_12_13_000001_create_cafe_wallet_reference_sequences_table.php');
        $migration->up();

        $this->member = ResearchCafe::create(['has_cafe_wallet_access' => 1]);
        $this->wallets = new CafeWalletService();
    }

    public function test_activation_and_credit_are_ledgered_and_idempotent(): void
    {
        $wallet = $this->wallets->activate($this->member, 7, [
            'opening_credit' => '2.50',
            'low_balance_threshold' => '5.00',
            'allow_card_topups' => true,
        ]);

        $first = $this->wallets->credit($wallet->id, '10.25', 'Welcome credit', 7, [
            'idempotency_key' => 'credit-request-1',
        ]);
        $retry = $this->wallets->credit($wallet->id, '10.25', 'Welcome credit', 7, [
            'idempotency_key' => 'credit-request-1',
        ]);

        $this->assertSame($first->id, $retry->id);
        $this->assertSame('12.75', $wallet->fresh()->balance);
        $this->assertSame(2, CafeWalletTransaction::where('wallet_id', $wallet->id)->count());
        $this->assertSame(3, CafeWalletAuditLog::where('wallet_id', $wallet->id)->count());
    }

    public function test_debit_refund_and_balance_limit_are_enforced(): void
    {
        $wallet = $this->activateWithBalance('20.00');
        $debit = $this->wallets->debit($wallet->id, '7.35', 'Workshop booking', 4);
        $this->assertSame('12.65', $wallet->fresh()->balance);

        $refund = $this->wallets->refund($wallet->id, $debit->id, '2.15', 'Partial refund', 4);
        $this->assertSame($debit->id, $refund->related_transaction_id);
        $this->assertSame('14.80', $wallet->fresh()->balance);

        try {
            $this->wallets->refund($wallet->id, $debit->id, '5.21', 'Excess refund', 4);
            $this->fail('An over-refund should be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Refund amount exceeds the remaining refundable amount.', $exception->getMessage());
        }

        try {
            $this->wallets->debit($wallet->id, '100.00', 'Too expensive', 4);
            $this->fail('A debit larger than the balance should be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Insufficient wallet balance.', $exception->getMessage());
        }

        $this->assertSame('14.80', $wallet->fresh()->balance);
    }

    public function test_transaction_limit_and_on_hold_status_block_spending(): void
    {
        $wallet = $this->activateWithBalance('25.00');
        $this->wallets->updateSettings($wallet->id, ['transaction_limit' => '10.00'], 2);

        try {
            $this->wallets->debit($wallet->id, '10.01', 'Over limit', 2);
            $this->fail('A debit over the configured limit should be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Amount exceeds the per-transaction limit.', $exception->getMessage());
        }

        $this->wallets->changeStatus($wallet->id, 'on_hold', 2, 'Review pending');
        try {
            $this->wallets->placeHold($wallet->id, '5.00', 'Blocked hold', 2);
            $this->fail('An on-hold wallet should not place a hold.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Wallet is not active and cannot be used.', $exception->getMessage());
        }

        $this->assertSame('25.00', $wallet->fresh()->balance);
        $this->assertSame(1, CafeWalletAuditLog::where('wallet_id', $wallet->id)->where('action', 'put_on_hold')->count());
    }

    public function test_hold_can_be_released_or_captured_without_double_spend(): void
    {
        $wallet = $this->activateWithBalance('30.00');
        $hold = $this->wallets->placeHold($wallet->id, '8.50', 'Seat reservation', 3);
        $this->assertSame('21.50', $wallet->fresh()->balance);
        $this->assertSame('8.50', $wallet->fresh()->held_balance);

        $release = $this->wallets->releaseHold($wallet->id, $hold->id, 'Reservation cancelled', 3);
        $this->assertSame('30.00', $wallet->fresh()->balance);
        $this->assertSame('0.00', $wallet->fresh()->held_balance);
        $this->assertSame($hold->id, $release->related_transaction_id);

        $nextHold = $this->wallets->placeHold($wallet->id, '8.50', 'Second reservation', 3);
        $capture = $this->wallets->captureHold($wallet->id, $nextHold->id, 'Reservation settled', 3);
        $this->assertSame('21.50', $wallet->fresh()->balance);
        $this->assertSame('0.00', $wallet->fresh()->held_balance);
        $this->assertSame('hold_capture', $capture->type);
    }

    public function test_wallet_profile_endpoint_is_admin_only_and_returns_live_ledger(): void
    {
        $wallet = $this->activateWithBalance('9.75');
        $this->wallets->credit($wallet->id, '2.00', 'Manual credit', 1);
        $debit = $this->wallets->debit($wallet->id, '1.00', 'Purchase', 1);
        $this->wallets->refund($wallet->id, $debit->id, '0.50', 'Partial refund', 1);
        $hold = $this->wallets->placeHold($wallet->id, '1.25', 'Reservation', 1);
        $this->wallets->releaseHold($wallet->id, $hold->id, 'Reservation cancelled', 1);

        $this->get(route('admin.wallet.show', $this->member->id))
            ->assertRedirect(route('admin-login-form'));

        $admin = Admin::create(['name' => 'Wallet Admin', 'email' => 'wallet-admin@example.test']);
        $response = $this->actingAs($admin, 'admin')
            ->getJson(route('admin.wallet.show', $this->member->id));

        $response->assertOk()
            ->assertJsonPath('wallet.id', $wallet->id)
            ->assertJsonPath('summary.transaction_count', 6)
            ->assertJsonPath('summary.credit_count', 2)
            ->assertJsonPath('summary.debit_count', 1)
            ->assertJsonPath('summary.refund_count', 1)
            ->assertJsonPath('summary.hold_count', 2)
            ->assertJsonPath('transactions.0.type', 'hold_release');
    }

    public function test_member_wallet_route_requires_wallet_access(): void
    {
        $this->member->has_cafe_wallet_access = 0;
        $this->member->save();

        $this->actingAs($this->member, 'researchcafe')
            ->get(route('cafe.wallet'))
            ->assertForbidden();
    }

    public function test_admin_can_activate_and_credit_wallet_through_routes(): void
    {
        $admin = Admin::create(['name' => 'Wallet Admin', 'email' => 'wallet-admin@example.test']);
        $this->actingAs($admin, 'admin');

        $this->postJson(route('admin.wallet.activate', $this->member->id), [
            'opening_credit' => '1.25',
            'opening_credit_reason' => 'Welcome credit',
            'low_balance_threshold' => '5.00',
            'transaction_limit' => null,
            'allow_card_topups' => true,
            'email_on_activation' => false,
        ])->assertCreated()->assertJsonPath('wallet.balance', '1.25');

        $wallet = CafeWallet::where('member_id', $this->member->id)->firstOrFail();
        $this->postJson(route('admin.wallet.credit', $wallet->id), [
            'amount' => '3.75',
            'description' => 'Manual top-up',
            'idempotency_key' => 'route-credit-1',
        ])->assertOk()->assertJsonPath('wallet.balance', '5.00');

        $this->assertSame('5.00', $wallet->fresh()->balance);
        $this->assertDatabaseHas('cafe_wallet_audit_logs', [
            'wallet_id' => $wallet->id,
            'action' => 'credit',
        ]);
    }

    public function test_access_gate_and_frozen_wallet_prevent_use(): void
    {
        $this->member->has_cafe_wallet_access = 0;
        $this->member->save();

        try {
            $this->wallets->activate($this->member, 1);
            $this->fail('A wallet without member access should not activate.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Enable Café Wallet access', $exception->getMessage());
        }
        $this->assertSame(0, CafeWallet::count());

        $this->member->has_cafe_wallet_access = 1;
        $this->member->save();
        $wallet = $this->activateWithBalance('5.00');
        $this->wallets->changeStatus($wallet->id, 'frozen', 1, 'Admin review');

        try {
            $this->wallets->debit($wallet->id, '1.00', 'Blocked purchase', 1);
            $this->fail('A frozen wallet should not be usable.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Wallet is not active and cannot be used.', $exception->getMessage());
        }

        $this->assertSame('5.00', $wallet->fresh()->balance);
        $this->assertSame('frozen', $wallet->fresh()->status);
    }

    public function test_reference_codes_follow_operation_prefixes(): void
    {
        $year = now()->format('Y');
        $wallet = $this->activateWithBalance('20.00');

        $this->assertSame('SYS-' . $year . '-001', $wallet->transactions()->first()->transaction_ref);

        $credit = $this->wallets->credit($wallet->id, '5.00', 'Manual credit', 1);
        $this->assertSame('ADM-' . $year . '-001', $credit->transaction_ref);

        $debit = $this->wallets->debit($wallet->id, '3.00', 'Booking', 1);
        $this->assertSame('PAY-' . $year . '-001', $debit->transaction_ref);

        $refund = $this->wallets->refund($wallet->id, $debit->id, '1.00', 'Refund', 1);
        $this->assertSame('REF-' . $year . '-001', $refund->transaction_ref);

        $hold = $this->wallets->placeHold($wallet->id, '2.00', 'Hold', 1);
        $this->assertSame('HLD-' . $year . '-001', $hold->transaction_ref);

        $release = $this->wallets->releaseHold($wallet->id, $hold->id, 'Release', 1);
        $this->assertSame('HLD-' . $year . '-002', $release->transaction_ref);

        $topUp = $this->wallets->memberTopUp($wallet->id, '10.00', 'Card top-up');
        $this->assertSame('TOP-' . $year . '-001', $topUp->transaction_ref);
    }

    public function test_status_change_creates_ledger_entry_and_audit_reference(): void
    {
        $year = now()->format('Y');
        $wallet = $this->activateWithBalance('10.00');

        $this->wallets->changeStatus($wallet->id, 'frozen', 4, 'Admin review');
        $this->wallets->changeStatus($wallet->id, 'active', 4, 'Review complete');

        $changes = CafeWalletTransaction::where('wallet_id', $wallet->id)
            ->where('type', 'status_change')->orderBy('id')->get();
        $this->assertCount(2, $changes);
        $this->assertSame('SYS-' . $year . '-002', $changes[0]->transaction_ref);
        $this->assertSame('SYS-' . $year . '-003', $changes[1]->transaction_ref);
        $this->assertSame('frozen', $changes[0]->metadata['to_status']);
        $this->assertSame('active', $changes[1]->metadata['to_status']);

        $audits = CafeWalletAuditLog::where('wallet_id', $wallet->id)
            ->whereIn('action', ['frozen', 'resumed'])->orderBy('id')->get();
        $this->assertCount(2, $audits);
        $this->assertSame($changes[0]->transaction_ref, $audits[0]->transaction_ref);
        $this->assertSame($changes[1]->transaction_ref, $audits[1]->transaction_ref);
    }

    public function test_source_linkage_is_stored_and_inherited_by_refunds_and_holds(): void
    {
        $wallet = $this->activateWithBalance('30.00');

        $debit = $this->wallets->debit($wallet->id, '12.00', 'Seat booking', 1, [
            'source_type' => 'seat_booking',
            'source_id' => 77,
            'external_reference' => 'EB-26-0001',
            'metadata' => ['event_id' => 5, 'qty' => 1],
        ]);
        $this->assertSame('seat_booking', $debit->source_type);
        $this->assertSame(77, (int) $debit->source_id);
        $this->assertSame('EB-26-0001', $debit->external_reference);
        $this->assertSame(['event_id' => 5, 'qty' => 1], $debit->metadata);

        $refund = $this->wallets->refund($wallet->id, $debit->id, '4.00', 'Partial refund', 1);
        $this->assertSame('seat_booking', $refund->source_type);
        $this->assertSame(77, (int) $refund->source_id);
        $this->assertSame('EB-26-0001', $refund->external_reference);
        $this->assertSame(['event_id' => 5, 'qty' => 1], $refund->metadata);

        $hold = $this->wallets->placeHold($wallet->id, '5.00', 'Seat hold', 1, [
            'source_type' => 'seat_booking',
            'source_id' => 88,
            'external_reference' => 'EB-26-0002',
            'metadata' => ['event_id' => 6, 'qty' => 1],
        ]);
        $release = $this->wallets->releaseHold($wallet->id, $hold->id, 'Released', 1);
        $this->assertSame('seat_booking', $release->source_type);
        $this->assertSame(88, (int) $release->source_id);
        $this->assertSame('EB-26-0002', $release->external_reference);

        $hold2 = $this->wallets->placeHold($wallet->id, '5.00', 'Seat hold 2', 1, [
            'source_type' => 'seat_booking',
            'source_id' => 99,
            'external_reference' => 'EB-26-0003',
            'metadata' => ['event_id' => 7, 'qty' => 2],
        ]);
        $capture = $this->wallets->captureHold($wallet->id, $hold2->id, 'Captured', 1);
        $this->assertSame('seat_booking', $capture->source_type);
        $this->assertSame(99, (int) $capture->source_id);
        $this->assertSame('EB-26-0003', $capture->external_reference);
        $this->assertSame(['event_id' => 7, 'qty' => 2], $capture->metadata);
    }

    public function test_wallet_number_uses_year_user_type_and_random_digits(): void
    {
        $this->member->current_level = 2;
        $this->member->save();

        $wallet = $this->wallets->activate($this->member->fresh(), 1);
        $expectedPrefix = 'RCW ' . now()->format('y') . '02 ';

        $this->assertMatchesRegularExpression('/^' . preg_quote($expectedPrefix, '/') . '\d{4}$/', $wallet->wallet_number);
    }

    private function activateWithBalance(string $amount): CafeWallet
    {
        return $this->wallets->activate($this->member, 1, [
            'opening_credit' => $amount,
            'low_balance_threshold' => null,
        ]);
    }
}
