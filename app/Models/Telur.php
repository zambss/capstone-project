<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Telur extends Model
{
    use HasFactory;

    protected $fillable = ['kandang_id', 'tanggal', 'jumlah_butir', 'berat_kg', 'catatan', 'created_by'];

    protected $casts = [
        'tanggal' => 'date',
        'berat_kg' => 'decimal:2',
    ];

    public function kandang()
    {
        return $this->belongsTo(Kandang::class);
    }

    public function getBeratPerButirAttribute()
    {
        if (!$this->jumlah_butir) return null;
        return ($this->berat_kg * 1000) / $this->jumlah_butir;
    }
}
