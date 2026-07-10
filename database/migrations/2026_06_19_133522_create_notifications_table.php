<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel notifications.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('message');
            $table->boolean('is_read')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration tabel notifications.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};