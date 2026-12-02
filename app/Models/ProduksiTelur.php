<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduksiTelur extends Model
{
    use HasFactory;

    protected $fillable = [
        'kandang_id',
        'user_id',
        'tanggal',
        'jumlah_butir',
        'berat_kg',
        'telur_rusak',
        'keterangan',
    ];

    protected $casts = [
        'tanggal'      => 'date',
        'jumlah_butir' => 'integer',
        'berat_kg'     => 'decimal:2',
        'telur_rusak'  => 'integer',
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