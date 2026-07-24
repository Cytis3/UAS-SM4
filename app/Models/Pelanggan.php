<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi menggunakan Mass Assignment.
     */
    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'no_telpon',
        'tipe_pelanggan',
        'status',
    ];

    /**
     * Satu pelanggan dapat memiliki banyak pesanan.
     */
    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'pelanggan_id', 'id');
    }
}
