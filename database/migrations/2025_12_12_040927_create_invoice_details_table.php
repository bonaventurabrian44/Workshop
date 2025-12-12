<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoice_details', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('invoice_id');

            // ⬇⬇⬇ PENTING: SAMAKAN DENGAN tblproduk.id_produk
            $table->unsignedInteger('product_id');

            $table->decimal('price', 15, 2);
            $table->integer('quantity');
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            // FK ke invoices
            $table->foreign('invoice_id')
                  ->references('id')
                  ->on('invoices')
                  ->onDelete('cascade');

            // FK ke tblproduk.id_produk
            $table->foreign('product_id')
                  ->references('id_produk')
                  ->on('tblproduk')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_details');
    }
};
