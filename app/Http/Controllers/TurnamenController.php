<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PertandinganSilat;

class TurnamenController extends Controller
{

    public function jadwal()
    {
        $jadwal = PertandinganSilat::with(['merah','biru'])
                ->orderBy('tanggal','asc')
                ->get();

        return view('jadwal', compact('jadwal'));
    }

    public function hasil()
    {
        $hasil = PertandinganSilat::with(['merah','biru'])
                ->where('status','selesai')
                ->get();

        return view('hasil', compact('hasil'));
    }

    public function bracket()
    {
        $delapanBesar = PertandinganSilat::with(['merah','biru'])
                        ->where('round','8besar')
                        ->get();

        $semiFinal = PertandinganSilat::with(['merah','biru'])
                        ->where('round','semifinal')
                        ->get();

        $final = PertandinganSilat::with(['merah','biru'])
                        ->where('round','final')
                        ->get();

        return view('bracket', compact('delapanBesar','semiFinal','final'));
    }

}