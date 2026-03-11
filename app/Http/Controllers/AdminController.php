<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Atlet;
use App\Models\PertandinganSilat;

class AdminController extends Controller
{

    // ===============================
    // DASHBOARD
    // ===============================
    public function dashboard()
    {
        $atlets = Atlet::all();

        $atletMerah = Atlet::where('kategori', 'Merah')->get();
        $atletBiru  = Atlet::where('kategori', 'Biru')->get();

        $pertandingans = PertandinganSilat::with(['merah','biru'])
                            ->latest()
                            ->get();

        return view('admin.dashboard', compact(
            'atlets',
            'atletMerah',
            'atletBiru',
            'pertandingans'
        ));
    }


    // ===============================
    // SIMPAN ATLET
    // ===============================
    public function simpanAtlet(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'asal' => 'required',
            'kategori' => 'required',
            'berat_badan' => 'required|numeric|min:1'
        ]);

        Atlet::create([
            'nama' => $request->nama,
            'asal' => $request->asal,
            'kategori' => $request->kategori,
            'berat_badan' => $request->berat_badan,
            'tanding' => 0,
            'menang' => 0,
            'kalah' => 0,
            'poin' => 0,
            'total_skor' => 0
        ]);

        return back()->with('success', 'Atlet berhasil ditambahkan');
    }


    // ===============================
    // UPDATE ATLET (FITUR EDIT)
    // ===============================
    public function updateAtlet(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'asal' => 'required',
            'kategori' => 'required',
            'berat_badan' => 'required|numeric|min:1'
        ]);

        $atlet = Atlet::findOrFail($id);

        $atlet->update([
            'nama' => $request->nama,
            'asal' => $request->asal,
            'kategori' => $request->kategori,
            'berat_badan' => $request->berat_badan
        ]);

        return back()->with('success', 'Atlet berhasil diupdate');
    }


    // ===============================
    // DELETE ATLET
    // ===============================
    public function hapusAtlet($id)
    {
        $atlet = Atlet::find($id);

        if(!$atlet){
            return back()->with('error','Atlet tidak ditemukan');
        }

        $cek = PertandinganSilat::where('merah_id',$id)
                ->orWhere('biru_id',$id)
                ->count();

        if($cek > 0){
            return back()->with('error','Atlet tidak bisa dihapus karena sudah memiliki riwayat pertandingan');
        }

        $atlet->delete();

        return back()->with('success','Atlet berhasil dihapus');
    }


    // ===============================
    // SIMPAN HASIL PERTANDINGAN
    // ===============================
    public function simpan(Request $request)
    {
        $request->validate([
            'merah_id'   => 'required|different:biru_id|exists:atlets,id',
            'biru_id'    => 'required|exists:atlets,id',
            'skor_merah' => 'required|integer|min:0',
            'skor_biru'  => 'required|integer|min:0',
        ]);

        $merah = Atlet::findOrFail($request->merah_id);
        $biru  = Atlet::findOrFail($request->biru_id);

        if ($request->skor_merah > $request->skor_biru) {

            $status_merah = 'menang';
            $status_biru  = 'kalah';

            $merah->menang += 1;
            $merah->poin += 3;
            $biru->kalah += 1;

        } elseif ($request->skor_merah < $request->skor_biru) {

            $status_merah = 'kalah';
            $status_biru  = 'menang';

            $biru->menang += 1;
            $biru->poin += 3;
            $merah->kalah += 1;

        } else {

            return back()->with('error', 'Skor tidak boleh seri!');

        }

        $merah->tanding += 1;
        $biru->tanding += 1;

        $merah->total_skor += $request->skor_merah;
        $biru->total_skor  += $request->skor_biru;

        $merah->save();
        $biru->save();

        PertandinganSilat::create([
            'merah_id'      => $merah->id,
            'biru_id'       => $biru->id,
            'skor_merah'    => $request->skor_merah,
            'skor_biru'     => $request->skor_biru,
            'status_merah'  => $status_merah,
            'status_biru'   => $status_biru,
            'tanggal'       => now(),
            'status'        => 'selesai'
        ]);

        return back()->with('success', 'Hasil pertandingan berhasil disimpan');
    }


    // ===============================
    // DELETE PERTANDINGAN
    // ===============================
    public function hapusPertandingan($id)
    {
        $pertandingan = PertandinganSilat::find($id);

        if(!$pertandingan){
            return back()->with('error','Data pertandingan tidak ditemukan');
        }

        $merah = Atlet::find($pertandingan->merah_id);
        $biru  = Atlet::find($pertandingan->biru_id);

        $merah->tanding -= 1;
        $biru->tanding -= 1;

        $merah->total_skor -= $pertandingan->skor_merah;
        $biru->total_skor  -= $pertandingan->skor_biru;

        if($pertandingan->status_merah == 'menang'){
            $merah->menang -= 1;
            $merah->poin -= 3;
            $biru->kalah -= 1;
        }

        if($pertandingan->status_biru == 'menang'){
            $biru->menang -= 1;
            $biru->poin -= 3;
            $merah->kalah -= 1;
        }

        $merah->save();
        $biru->save();

        $pertandingan->delete();

        return back()->with('success','Riwayat pertandingan berhasil dihapus');
    }

}