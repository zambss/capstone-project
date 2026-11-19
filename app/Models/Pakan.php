<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakan extends Model
{
    use HasFactory;

    protected $fillable = ['kandang_id', 'tanggal', 'jumlah_kg', 'catatan', 'created_by'];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_kg' => 'decimal:2',
    ];

    public function kandang()
    {
        return $this->belongsTo(Kandang::class);
    }
}
