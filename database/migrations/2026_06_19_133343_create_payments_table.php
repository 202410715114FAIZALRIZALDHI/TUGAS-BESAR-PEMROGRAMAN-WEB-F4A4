<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel payments.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('payment_method')->nullable();
            $table->string('proof')->nullable();
            $table->enum('status', [
                'unpaid',
                'waiting_confirmation',
                'paid',
                'rejected',
            ])->default('unpaid');

            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration tabel payments.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};