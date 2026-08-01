<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id('id_keranjang');
            $table->foreignId('id_kasir')->constrained('kasir', 'id_kasir')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_parfum')->constrained('parfum', 'id_parfum')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_botol')->constrained('botol', 'id_botol')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('jumlah_barang')->default(1);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};
