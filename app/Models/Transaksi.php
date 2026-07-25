<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi menggunakan Mass Assignment.
     */
    protected $table = 'transaksis';

    protected $fillable = [
        'pesanans_id',
        'kode_menu',
        'nama_menu',
        'kategori_menu',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    /**
     * Satu transaksi dimiliki oleh satu pesanan.
     * Relasi: belongsTo
     * Akses: $transaksi->pesanan->no_pesanan
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'pesanans_id',
            'id'
        );
    }
}
