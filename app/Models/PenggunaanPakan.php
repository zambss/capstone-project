<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggunaanPakan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kandang_id',
        'user_id',
        'tanggal',
        'jenis_pakan',
        'jumlah_kg',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_kg' => 'decimal:2',
    ];

    public function kandang(): BelongsTo
    {
        return $this->belongsTo(Kandang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}