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


        $labels = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
            'Minggu'
        ];


        $dataGrafik = [];


        for ($i = 0; $i < 7; $i++) {

            $tanggal = $awalMinggu
                ->copy()
                ->addDays($i);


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
        return view(
            'pages.kunjungan.create'
        );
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
        $tahun = request(
            'tahun',
            now()->year
        );


        $tahunTersedia = Kunjungan::selectRaw(
            'YEAR(tanggal_kunjungan) as tahun'
        )
            ->distinct()
            ->orderBy(
                'tahun',
                'desc'
            )
            ->pluck('tahun');


        $kunjunganTahun = Kunjungan::whereYear(
            'tanggal_kunjungan',
            $tahun
        )->get();


        $totalKunjungan = $kunjunganTahun->count();


        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];


        $arsips = $kunjunganTahun
            ->groupBy(function ($item) {

                return date(
                    'n',
                    strtotime(
                        $item->tanggal_kunjungan
                    )
                );
            })
            ->map(function (
                $items,
                $bulan
            ) use ($tahun) {

                return (object) [

                    'bulan' => $bulan,

                    'tahun' => $tahun,

                    'total_pengunjung' => $items->count(),

                ];
            })
            ->sortBy('bulan')
            ->values();


        $bulanTerakhir = 'Belum ada data';


        if ($arsips->count() > 0) {

            $bulanTertinggi = $arsips
                ->sortByDesc(
                    'total_pengunjung'
                )
                ->first();


            $bulanTerakhir =
                $namaBulan[
                    $bulanTertinggi->bulan
                ];
        }


        return view(
            'pages.arsip.index',
            compact(
                'tahun',
                'tahunTersedia',
                'totalKunjungan',
                'bulanTerakhir',
                'arsips',
                'namaBulan'
            )
        );
    }


    public function arsipShow($tahun, $bulan)
    {
        $kunjungans = Kunjungan::with('pengunjung')
            ->whereYear(
                'tanggal_kunjungan',
                $tahun
            )
            ->whereMonth(
                'tanggal_kunjungan',
                $bulan
            )
            ->orderBy(
                'tanggal_kunjungan',
                'desc'
            )
            ->get();


        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];


        $totalPengunjung = $kunjungans->count();


        $dataPengunjung = $kunjungans
            ->groupBy('pengunjung_id');


        $pengunjungTerbanyak = $dataPengunjung
            ->sortByDesc(function ($items) {

                return $items->count();

            })
            ->first();


        if ($pengunjungTerbanyak) {

            $namaPengunjungTerbanyak =
                $pengunjungTerbanyak
                    ->first()
                    ->pengunjung
                    ->nama ?? '-';

        } else {

            $namaPengunjungTerbanyak = '-';

        }


        return view(
            'pages.arsip.show',
            compact(
                'tahun',
                'bulan',
                'namaBulan',
                'totalPengunjung',
                'namaPengunjungTerbanyak'
            )
        );
    }


    public function arsipDaftar($tahun, $bulan)
    {
        $kunjungans = Kunjungan::with('pengunjung')
            ->whereYear(
                'tanggal_kunjungan',
                $tahun
            )
            ->whereMonth(
                'tanggal_kunjungan',
                $bulan
            )
            ->orderBy(
                'tanggal_kunjungan',
                'desc'
            )
            ->get();


        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];


        $dataPengunjung = $kunjungans
            ->groupBy('pengunjung_id')
            ->sortByDesc(function ($items) {

                return $items->count();

            });


        return view(
            'pages.arsip.daftar',
            compact(
                'tahun',
                'bulan',
                'namaBulan',
                'dataPengunjung'
            )
        );
    }
}