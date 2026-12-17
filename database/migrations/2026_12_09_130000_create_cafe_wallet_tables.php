<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * sql/update.sql is the source of truth for the café wallet schema.
     * Each table is created only when it does not already exist, so running
     * `php artisan migrate` after `update.sql` is a safe no-op.
     */
    public function up(): void
    {
        if (!Schema::hasTable('cafe_wallets')) {
            Schema::create('cafe_wallets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('member_id')->unique();
                $table->string('wallet_number', 32)->unique();
                $table->string('status', 16)->default('active'); // active | on_hold | frozen | closed
                $table->char('currency', 3)->default('GBP');
                $table->decimal('balance', 14, 2)->default(0); // Spendable balance
                $table->decimal('held_balance', 14, 2)->default(0);
                $table->decimal('low_balance_threshold', 14, 2)->nullable(); // null disables alert
                $table->decimal('transaction_limit', 14, 2)->nullable(); // null means no limit
                $table->boolean('allow_card_topups')->default(true);
                $table->boolean('email_on_activation')->default(true);
                $table->timestamp('activated_at')->nullable();
                $table->unsignedBigInteger('activated_by_admin_id')->nullable();
                $table->timestamp('status_changed_at')->nullable();
                $table->unsignedBigInteger('status_changed_by_admin_id')->nullable();
                $table->text('status_reason')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('activated_by_admin_id');
                $table->index('status_changed_by_admin_id');
            });
        }

        if (!Schema::hasTable('cafe_wallet_transactions')) {
            Schema::create('cafe_wallet_transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('wallet_id');
                $table->string('transaction_ref', 64)->unique();
                $table->string('type', 32); // activation_credit | credit | top_up | debit | refund | hold | hold_release | hold_capture | status_change | reversal
                $table->string('status', 16)->default('completed'); // pending | completed | failed | reversed
                $table->decimal('amount', 14, 2);
                $table->char('currency', 3)->default('GBP');
                $table->decimal('balance_before', 14, 2);
                $table->decimal('balance_after', 14, 2);
                $table->decimal('held_balance_before', 14, 2)->default(0);
                $table->decimal('held_balance_after', 14, 2)->default(0);
                $table->string('description', 255);
                $table->text('note')->nullable();
                $table->string('source_type', 50)->nullable(); // event | workshop | course | card | admin
                $table->unsignedBigInteger('source_id')->nullable();
                $table->string('external_reference', 100)->nullable();
                $table->unsignedBigInteger('related_transaction_id')->nullable();
                $table->string('idempotency_key', 100)->nullable()->unique();
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();

                $table->foreign('wallet_id', 'cafe_wallet_transactions_wallet_fk')
                    ->references('id')->on('cafe_wallets')->restrictOnDelete();
                $table->foreign('related_transaction_id', 'cafe_wallet_transactions_related_fk')
                    ->references('id')->on('cafe_wallet_transactions')->restrictOnDelete();
                $table->index(['wallet_id', 'created_at'], 'cafe_wallet_transactions_wallet_created_idx');
                $table->index(['wallet_id', 'type', 'status'], 'cafe_wallet_transactions_wallet_type_status_idx');
                $table->index('source_id');
                $table->index('external_reference');
                $table->index('admin_id');
            });
        }

        if (!Schema::hasTable('cafe_wallet_audit_logs')) {
            Schema::create('cafe_wallet_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('wallet_id');
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->string('action', 50); // activated | settings_updated | put_on_hold | frozen | resumed | closed
                $table->string('transaction_ref', 64)->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->text('note')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();

                $table->foreign('wallet_id', 'cafe_wallet_audit_logs_wallet_fk')
                    ->references('id')->on('cafe_wallets')->restrictOnDelete();
                $table->index(['wallet_id', 'created_at'], 'cafe_wallet_audit_logs_wallet_created_idx');
                $table->index('admin_id');
                $table->index('action');
                $table->index('transaction_ref', 'cafe_wallet_audit_logs_transaction_ref_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cafe_wallet_audit_logs');
        Schema::dropIfExists('cafe_wallet_transactions');
        Schema::dropIfExists('cafe_wallets');
    }
};
