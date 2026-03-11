<?php

namespace App\Http\Controllers;

use App\Models\Atlet;
use App\Models\PertandinganSilat;

class KlasemenController extends Controller
{
    // Tampilkan klasemen
    public function index()
    {
        $atlets = Atlet::orderByDesc('poin')
            ->orderByDesc('total_skor')
            ->get();

        return view('klasemen', compact('atlets'));
    }

    // Tampilkan jadwal
    public function jadwal()
    {
        $jadwal = PertandinganSilat::where('status', 'jadwal')->get();
        return view('jadwal', compact('jadwal'));
    }

    // Tampilkan hasil pertandingan
    public function hasil()
    {
        $hasil = PertandinganSilat::where('status', 'selesai')->get();
        return view('hasil', compact('hasil'));
    }
}