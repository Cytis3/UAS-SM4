<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi menggunakan Mass Assignment.
     */
    protected $fillable = [
        'pelanggan_id',
        'no_pesanan',
        'no_meja',
        'tipe_pesanan',
        'status',
        'total_harga',
        'metode_bayar',
        'catatan',
    ];

    /**
     * Satu pesanan dimiliki oleh satu pelanggan.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id',
            'id'
        );
    }

    /**
     * Satu pesanan memiliki banyak transaksi.
     */
    public function transaksis(): HasMany
    {
        return $this->hasMany(
            Transaksi::class,
            'pesanan_id',
            'id'
        );
    }
}
