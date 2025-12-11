<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // User yang melakukan checkout
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Alamat pengiriman
            $table->foreignId('address_id')->constrained('addresses')->onDelete('cascade');

            // Nomor order unik (misal: INV-20241211-0001)
            $table->string('order_number')->unique();

            // Total harga yang harus dibayar
            $table->integer('total_amount');

            // Status: pending, paid, shipping, completed, canceled
            $table->enum('status', ['pending', 'paid', 'shipping', 'completed', 'canceled'])
                    ->default('pending');

            // Untuk Midtrans / payment gateway
            $table->string('payment_method')->nullable();  // midtrans, cod, qris, dll
            $table->string('payment_token')->nullable();
            $table->string('payment_url')->nullable();

            // Tracking pengiriman
            $table->string('shipping_tracking')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
