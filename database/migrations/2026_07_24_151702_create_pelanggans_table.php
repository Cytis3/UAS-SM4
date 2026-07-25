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
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pelanggan', 15)->unique();
            $table->string('nama_pelanggan', 100);
            $table->string('no_telpon', 20)->nullable();

            $table->enum('tipe_pelanggan', [
                'Umum',
                'Member',
                'VIP',
            ]);

            $table->enum('status', [
                'Aktif',
                'Nonaktif',
            ]);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
