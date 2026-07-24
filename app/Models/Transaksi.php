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
    protected $fillable = [
        'pesanan_id',
        'kode_menu',
        'nama_menu',
        'kategori_menu',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    /**
     * Satu transaksi dimiliki oleh satu pesanan.
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'pesanan_id',
            'id'
        );
    }
}
