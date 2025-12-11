<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_detail', function (Blueprint $table) {
        $table->id();

        $table->foreignId('invoice_id')
            ->constrained('invoices')
            ->onDelete('cascade');

        // Kolom FK yang cocok dengan id_produk (INT UNSIGNED)
        $table->unsignedInteger('product_id');

        // Foreign key manual
        $table->foreign('product_id')
            ->references('id_produk')
            ->on('tblproduk')
            ->onDelete('cascade');

        $table->integer('price');
        $table->integer('quantity');
        $table->integer('subtotal');

        $table->timestamps();
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_detail');
    }
};
