<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->dateTime('tanggal_transaksi')->useCurrent();
            $table->foreignId('id_kasir')->constrained('kasir', 'id_kasir')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_pelanggan')->nullable()
                ->constrained('pelanggan', 'id_pelanggan')
                ->cascadeOnUpdate()->nullOnDelete();
            $table->decimal('total_harga', 12, 2);
            $table->enum('metode_pembayaran', ['tunai', 'debit', 'qris', 'kartu_kredit']);
            $table->enum('status_transaksi', ['diproses', 'selesai', 'dibatalkan'])
                ->default('selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
