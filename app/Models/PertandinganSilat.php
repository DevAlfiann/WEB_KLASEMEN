<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PertandinganSilat extends Model
{
    use HasFactory;

    protected $table = 'pertandingan_silats';

    protected $fillable = [
        'merah_id',
        'biru_id',
        'skor_merah',
        'skor_biru',
        'status_merah',
        'status_biru',
        'tanggal',
        'status',
        'round'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function merah()
    {
        return $this->belongsTo(Atlet::class, 'merah_id');
    }

    public function biru()
    {
        return $this->belongsTo(Atlet::class, 'biru_id');
    }
}