<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matkul;
use App\Models\Krs;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    // DASHBOARD
    public function dashboard()
    {
        return view('dosen.dashboard');
    }

    // KELAS DOSEN
    public function kelas()
    {
        $matkuls = Matkul::withCount('krs')->get();
        return view('dosen.kelas', compact('matkuls'));
    }

    // DETAIL KELAS
        public function detailKelas($id)
    {
        $user = Auth::user();

        $matkul = Matkul::where('id', $id)
            ->where('dosen_id', $user->id)
            ->firstOrFail();

        $mahasiswas = Krs::where('matkul_id', $id)
            ->with('mahasiswa')
            ->get();

        return view('dosen.detail_kelas', compact('matkul', 'mahasiswas'));
    }

    // INPUT NILAI
public function inputNilai()
{
    $matkuls = \App\Models\Matkul::all();

    return view('dosen.input_nilai', compact('matkuls'));
}
    // SIMPAN NILAI
   public function simpanNilai(Request $request)
    {
        foreach ($request->nilai as $krs_id => $nilai) {
        Krs::where('id', $krs_id)
            ->update(['nilai' => $nilai]);
        }

       return back()->with('success', 'Nilai berhasil disimpan');
    }
    }