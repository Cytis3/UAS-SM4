<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'pelanggans_id',
        'no_pesanan',
        'no_meja',
        'tipe_pesanan',
        'status',
        'total_harga',
        'metode_bayar',
        'catatan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
    ];

    // ===== RELASI =====

    /**
     * Pesanan MILIK satu Pelanggan
     * Relasi: belongsTo
     * Akses: $pesanan->pelanggan->nama_pelanggan
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggans_id');
    }

    /**
     * Pesanan MEMILIKI banyak Transaksi (berdasarkan ERD)
     * Relasi: hasMany
     */
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'pesanans_id');
    }

    // ===== HELPER: format harga ke Rupiah =====
    public static function formatRupiah(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    // ===== SCOPE =====

    // Scope: filter tipe pesanan (Dine In / Take Away)
    // Penggunaan: Pesanan::tipe('Dine In')->get()
    public function scopeTipe($query, string $tipe)
    {
        return $query->where('tipe_pesanan', $tipe);
    }

    // Scope: filter status pesanan
    // Penggunaan: Pesanan::status('Diproses')->get()
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Scope: khusus pesanan yang sudah selesai
    // Penggunaan: Pesanan::selesai()->get()
    public function scopeSelesai($query)
    {
        return $query->where('status', 'Selesai');
    }

    // ===== ACCESSOR & MUTATOR =====

    // Accessor: tampilkan total harga dengan format Rupiah langsung
    // Akses: $pesanan->harga_format
    protected function hargaFormat(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp ' . number_format((float)$this->total_harga, 0, ',', '.')
        );
    }

    // Accessor: warna badge berdasarkan status pesanan (sesuai nilai ENUM migration)
    // Akses: $pesanan->warna_badge
    protected function warnaBadge(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->status) {
                'Selesai' => 'success',
                'Diproses' => 'warning',
                'Pending' => 'secondary',
                'Dibatalkan' => 'danger',
                default => 'light',
            }
        );
    }
}
