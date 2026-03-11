<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PertandinganController extends Controller
{

    public function jadwal()
    {

        $jadwal = [
            [
                'tanggal' => '10 Juni 2026',
                'waktu' => '09:00',
                'merah' => 'Andi',
                'biru' => 'Budi',
                'kategori' => 'Kelas A'
            ],
            [
                'tanggal' => '10 Juni 2026',
                'waktu' => '10:00',
                'merah' => 'Rizki',
                'biru' => 'Fajar',
                'kategori' => 'Kelas B'
            ],
            [
                'tanggal' => '10 Juni 2026',
                'waktu' => '11:00',
                'merah' => 'Doni',
                'biru' => 'Agus',
                'kategori' => 'Kelas C'
            ]
        ];

        return view('jadwal', compact('jadwal'));
    }



    public function bracket()
    {

        $bracket = [
            ['Andi','Budi'],
            ['Rizki','Fajar'],
            ['Doni','Agus'],
            ['Rama','Yoga']
        ];

        return view('bracket', compact('bracket'));
    }

}