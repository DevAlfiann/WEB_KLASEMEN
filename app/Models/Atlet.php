<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atlet extends Model
{
    protected $fillable = [
        'nama',
        'asal',
        'kategori',
        'berat_badan',
        'tanding',
        'menang',
        'kalah',
        'poin',
        'total_skor'
    ];
}