<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    // Field yang disesuaikan dengan migration tabel pelanggans
    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'no_telpon',
        'tipe_pelanggan',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ===== RELASI =====
    // Relasi One-to-Many ke model Pesanan (Satu pelanggan bisa memiliki banyak pesanan)
    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'pelanggans_id');
    }

    // ===== SCOPE =====
    // Memfilter pelanggan yang statusnya 'Aktif'
    public function scopeAktif($q)
    {
        return $q->where('status', 'Aktif');
    }

    // Memfilter berdasarkan tipe pelanggan (misal: 'Member')
    public function scopeMember($q)
    {
        return $q->where('tipe_pelanggan', 'Member');
    }

    // Fitur pencarian berdasarkan nama atau kode pelanggan
    public function scopeCari($q, string $kw)
    {
        return $q->where(
            fn($s) =>
            $s->where('nama_pelanggan', 'like', "%{$kw}%")
                ->orWhere('kode_pelanggan', 'like', "%{$kw}%")
        );
    }

    // ===== ACCESSOR & MUTATOR =====
    // Memastikan format nama pelanggan selalu Huruf Kapital di Awal Kata
    protected function namaPelanggan(): Attribute
    {
        return Attribute::make(get: fn($v) => ucwords(strtolower($v)));
    }

    // Memastikan format kode pelanggan otomatis huruf besar semua dan tanpa spasi berlebih
    protected function kodePelanggan(): Attribute
    {
        return Attribute::make(set: fn($v) => strtoupper(trim($v)));
    }

    // Label warna untuk UI berdasarkan ENUM status pelanggan
    protected function statusLabel(): Attribute
    {
        return Attribute::make(get: fn() => match ($this->status) {
            'Aktif' => 'success',
            'Nonaktif' => 'danger',
            default => 'secondary',
        });
    }

    // ===== HELPER =====
    // Helper untuk menghitung total pesanan yang pernah dilakukan oleh pelanggan ini
    public function getJumlahPesananAttribute(): int
    {
        return $this->pesanans->count();
    }
}
