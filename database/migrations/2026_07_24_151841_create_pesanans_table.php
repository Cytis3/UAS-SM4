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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('no_pesanan', 20)->unique();
            $table->string('no_meja', 10);

            $table->enum('tipe_pesanan', [
                'Dine In',
                'Take Away'
            ]);

            $table->enum('status', [
                'Pending',
                'Diproses',
                'Selesai',
                'Dibatalkan'
            ]);

            $table->decimal('total_harga', 15, 2);

            $table->string('metode_bayar', 20);

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
