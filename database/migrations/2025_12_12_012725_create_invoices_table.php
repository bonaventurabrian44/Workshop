<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('address_id')->constrained()->cascadeOnDelete();

            $table->bigInteger('total_amount');

            $table->enum('status', ['pending', 'paid', 'completed'])
                ->default('pending');

            // Midtrans
            $table->string('payment_method')->nullable();
            $table->string('payment_token')->nullable();
            $table->string('payment_url')->nullable();

            // Tracking pengiriman
            $table->string('shipping_tracking')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
