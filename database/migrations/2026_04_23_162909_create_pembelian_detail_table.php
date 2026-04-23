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
    Schema::create('pembelian_detail', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('pembelian_id');
        $table->unsignedBigInteger('barang_id');

        $table->integer('qty');
        $table->decimal('harga', 15, 2);
        $table->decimal('subtotal', 15, 2);

        $table->timestamps();

        // 🔗 foreign key manual (biar aman)
        $table->foreign('pembelian_id')
              ->references('id')
              ->on('pembelians')
              ->cascadeOnDelete();

        $table->foreign('barang_id')
              ->references('id')
              ->on('barang')
              ->cascadeOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelians_detail');
    }
};
