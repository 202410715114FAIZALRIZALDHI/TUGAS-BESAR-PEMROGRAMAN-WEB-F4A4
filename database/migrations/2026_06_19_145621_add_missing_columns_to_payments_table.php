<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom yang dibutuhkan fitur pembayaran.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('payments', 'payment_method')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('payment_method')
                    ->nullable()
                    ->after('order_id');
            });
        }

        if (!Schema::hasColumn('payments', 'amount')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->decimal('amount', 12, 2)
                    ->default(0)
                    ->after('payment_method');
            });
        }

        if (!Schema::hasColumn('payments', 'proof_image')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('proof_image')
                    ->nullable()
                    ->after('amount');
            });
        }

        if (!Schema::hasColumn('payments', 'status')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('status')
                    ->default('unpaid')
                    ->after('proof_image');
            });
        }

        if (!Schema::hasColumn('payments', 'paid_at')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->timestamp('paid_at')
                    ->nullable()
                    ->after('status');
            });
        }

        if (!Schema::hasColumn('payments', 'confirmed_at')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->timestamp('confirmed_at')
                    ->nullable()
                    ->after('paid_at');
            });
        }
    }

    /**
     * Rollback kolom tambahan.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'confirmed_at')) {
                $table->dropColumn('confirmed_at');
            }

            if (Schema::hasColumn('payments', 'paid_at')) {
                $table->dropColumn('paid_at');
            }

            if (Schema::hasColumn('payments', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('payments', 'proof_image')) {
                $table->dropColumn('proof_image');
            }

            if (Schema::hasColumn('payments', 'amount')) {
                $table->dropColumn('amount');
            }

            if (Schema::hasColumn('payments', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
        });
    }
};