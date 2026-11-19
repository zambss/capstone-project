<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kandang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'kapasitas',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    public function penggunaanPakans(): HasMany
    {
        return $this->hasMany(PenggunaanPakan::class);
    }

    public function produksiTelurs(): HasMany
    {
        return $this->hasMany(ProduksiTelur::class);
    }
}