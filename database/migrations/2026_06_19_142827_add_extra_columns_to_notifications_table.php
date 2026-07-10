<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom tambahan ke tabel notifications.
     */
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'title')) {
                $table->string('title')
                    ->default('Notifikasi')
                    ->after('user_id');
            }

            if (!Schema::hasColumn('notifications', 'type')) {
                $table->enum('type', [
                    'info',
                    'order',
                    'payment',
                    'review',
                    'seller',
                ])
                    ->default('info')
                    ->after('message');
            }

            if (!Schema::hasColumn('notifications', 'link')) {
                $table->string('link')
                    ->nullable()
                    ->after('type');
            }

            if (!Schema::hasColumn('notifications', 'read_at')) {
                $table->timestamp('read_at')
                    ->nullable()
                    ->after('is_read');
            }
        });
    }

    /**
     * Menghapus kolom tambahan jika rollback.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (Schema::hasColumn('notifications', 'read_at')) {
                $table->dropColumn('read_at');
            }

            if (Schema::hasColumn('notifications', 'link')) {
                $table->dropColumn('link');
            }

            if (Schema::hasColumn('notifications', 'type')) {
                $table->dropColumn('type');
            }

            if (Schema::hasColumn('notifications', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};