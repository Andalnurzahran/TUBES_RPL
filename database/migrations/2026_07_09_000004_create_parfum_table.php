<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parfum', function (Blueprint $table) {
            $table->id('id_parfum');
            $table->foreignId('id_admin')->constrained('admin', 'id_admin')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_parfum', 100);
            $table->string('kategori_aroma', 50)->nullable();
            $table->decimal('harga', 12, 2);
            $table->integer('stok_parfum')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parfum');
    }
};
