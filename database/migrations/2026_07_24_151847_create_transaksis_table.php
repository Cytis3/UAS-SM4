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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanans_id')
                ->constrained('pesanans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('kode_menu', 20);
            $table->string('nama_menu', 100);
            $table->string('kategori_menu', 100)->nullable();

            $table->unsignedInteger('jumlah');

            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
