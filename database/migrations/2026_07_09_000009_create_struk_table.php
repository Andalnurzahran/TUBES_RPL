<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('struk', function (Blueprint $table) {
            $table->id('id_struk');
            $table->foreignId('id_transaksi')->unique()
                ->constrained('transaksi', 'id_transaksi')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->dateTime('tanggal_cetak')->useCurrent();
            $table->decimal('total_pembayaran', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('struk');
    }
};
