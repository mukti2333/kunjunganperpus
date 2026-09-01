<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function dashboard()
    {
        $totalHariIni = Kunjungan::whereDate(
            'tanggal_kunjungan',
            today()
        )->count();


        $awalMinggu = now()->startOfWeek();

        $akhirMinggu = now()->endOfWeek();


        $totalMingguIni = Kunjungan::whereBetween(
            'tanggal_kunjungan',
            [
                $awalMinggu->toDateString(),
                $akhirMinggu->toDateString()
            ]
        )->count();


        $hariIni = now()->startOfDay();


        $labels = [];

        $dataGrafik = [];


        for (
            $tanggal = $awalMinggu->copy();
            $tanggal->lte($hariIni);
            $tanggal->addDay()
        ) {

            $labels[] = $tanggal->translatedFormat('l');


            $dataGrafik[] = Kunjungan::whereDate(
                'tanggal_kunjungan',
                $tanggal->toDateString()
            )->count();

        }


        return view(
            'admin.dashboard',
            compact(
                'totalHariIni',
                'totalMingguIni',
                'labels',
                'dataGrafik'
            )
        );
    }


    public function index()
    {
        $kunjungan = Kunjungan::with('pengunjung')
            ->whereDate(
                'tanggal_kunjungan',
                today()
            )
            ->orderBy(
                'id_kunjungan',
                'desc'
            )
            ->get();


        return view(
            'pages.kunjungan.index',
            compact('kunjungan')
        );
    }


    public function create()
    {
        return view('pages.kunjungan.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nisn_nip' => 'required',
            'nama' => 'required',
            'kelas_jabatan' => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keperluan' => 'required',
        ]);


        $pengunjung = Pengunjung::firstOrCreate(
            [
                'nisn_nip' => $request->nisn_nip,
            ],
            [
                'nama' => $request->nama,
                'kelas_jabatan' => $request->kelas_jabatan,
            ]
        );


        Kunjungan::create([
            'pengunjung_id' => $pengunjung->id_pengunjung,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'keperluan' => $request->keperluan,
        ]);


        return redirect()
            ->route('home')
            ->with(
                'success',
                'Data kunjungan berhasil disimpan.'
            );
    }


    public function show($id)
    {
        $id = decrypt($id);


        $kunjungan = Kunjungan::with('pengunjung')
            ->where(
                'id_kunjungan',
                $id
            )
            ->firstOrFail();


        return view(
            'pages.kunjungan.show',
            compact('kunjungan')
        );
    }


    public function edit(string $id)
    {
        //
    }


    public function update(
        Request $request,
        string $id
    ) {
        //
    }


    public function destroy(string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);


        $kunjungan->delete();


        return redirect()
            ->route('admin.kunjungan.index')
            ->with(
                'success',
                'Data kunjungan berhasil dihapus.'
            );
    }


    public function arsip()
    {
        $kunjungan = Kunjungan::with('pengunjung')
            ->orderBy(
                'tanggal_kunjungan',
                'desc'
            )
            ->get();


        return view(
            'pages.arsip.index',
            compact('kunjungan')
        );
    }
}