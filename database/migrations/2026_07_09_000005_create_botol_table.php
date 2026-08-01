<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('botol', function (Blueprint $table) {
            $table->id('id_botol');
            $table->foreignId('id_admin')->constrained('admin', 'id_admin')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('ukuran_botol', 20);
            $table->decimal('harga_botol', 12, 2);
            $table->integer('stok_botol')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('botol');
    }
};
