<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('host_managements', function (Blueprint $table) {
            if (!Schema::hasColumn('host_managements', 'consultant_signature')) {
                $table->string('consultant_signature')->nullable()->after('reject_reason');
            }
            if (!Schema::hasColumn('host_managements', 'consultant_full_name')) {
                $table->string('consultant_full_name')->nullable()->after('consultant_signature');
            }
            if (!Schema::hasColumn('host_managements', 'consultant_signature_date')) {
                $table->date('consultant_signature_date')->nullable()->after('consultant_full_name');
            }
            if (!Schema::hasColumn('host_managements', 'consultant_signed_at')) {
                $table->timestamp('consultant_signed_at')->nullable()->after('consultant_signature_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('host_managements', function (Blueprint $table) {
            $columns = [
                'consultant_signature',
                'consultant_full_name',
                'consultant_signature_date',
                'consultant_signed_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('host_managements', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
