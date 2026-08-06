<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama_pelanggan',
        'no_telpon',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ===== RELASI =====
    // Relasi One-to-Many ke model Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'pelanggan_id');
    }

    // ===== SCOPE =====
    // Fitur pencarian berdasarkan nama pelanggan
    public function scopeCari($q, string $kw)
    {
        return $q->where('nama_pelanggan', 'like', "%{$kw}%");
    }

    // ===== ACCESSOR & MUTATOR =====
    // Memastikan format nama pelanggan selalu Huruf Kapital di Awal Kata
    protected function namaPelanggan(): Attribute
    {
        return Attribute::make(get: fn($v) => ucwords(strtolower($v)));
    }

    // ===== HELPER =====
    public function getJumlahTransaksiAttribute(): int
    {
        return $this->transaksis->count();
    }
}
