<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        // =====================================
        // TAHUN DAN BULAN YANG DIPILIH
        // =====================================

        $tahun = $request->get(
            'tahun',
            Carbon::now()->year
        );

        $bulan = $request->get(
            'bulan',
            Carbon::now()->month
        );


        // =====================================
        // NAMA BULAN BAHASA INDONESIA
        // =====================================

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


        // =====================================
        // TAHUN YANG TERSEDIA
        // =====================================

        $tahunTersedia = Kunjungan::selectRaw(
            'YEAR(tanggal_kunjungan) as tahun'
        )
        ->distinct()
        ->orderBy('tahun', 'desc')
        ->pluck('tahun');


        // Kalau database belum ada data
        if ($tahunTersedia->isEmpty()) {

            $tahunTersedia = collect([
                Carbon::now()->year
            ]);

        }


        // =====================================
        // DATA ARSIP PER BULAN
        // =====================================

        $arsips = Kunjungan::selectRaw('
                YEAR(tanggal_kunjungan) as tahun,
                MONTH(tanggal_kunjungan) as bulan,
                COUNT(*) as total_pengunjung
            ')
            ->whereYear(
                'tanggal_kunjungan',
                $tahun
            )
            ->groupBy(
                'tahun',
                'bulan'
            )
            ->orderBy(
                'bulan',
                'asc'
            )
            ->get();


        // =====================================
        // TOTAL KUNJUNGAN TAHUN TERPILIH
        // =====================================

        $totalKunjungan = Kunjungan::whereYear(
            'tanggal_kunjungan',
            $tahun
        )->count();


        // =====================================
        // BULAN DENGAN KUNJUNGAN TERTINGGI
        // =====================================

        $bulanTertinggiData = Kunjungan::selectRaw('
                MONTH(tanggal_kunjungan) as bulan,
                COUNT(*) as total
            ')
            ->whereYear(
                'tanggal_kunjungan',
                $tahun
            )
            ->groupBy(
                'bulan'
            )
            ->orderByDesc(
                'total'
            )
            ->first();


        if ($bulanTertinggiData) {

            $bulanTerakhir =
                $namaBulan[
                    $bulanTertinggiData->bulan
                ];

        } else {

            $bulanTerakhir = '-';

        }


        // =====================================
        // KIRIM DATA KE VIEW
        // =====================================

        return view(
            'admin.arsip.index',
            compact(
                'arsips',
                'tahun',
                'bulan',
                'tahunTersedia',
                'namaBulan',
                'totalKunjungan',
                'bulanTerakhir'
            )
        );
    }


    // =====================================
    // HALAMAN DETAIL ARSIP
    // =====================================

    public function show($tahun, $bulan)
{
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


    // =====================================
    // DATA KUNJUNGAN SESUAI BULAN & TAHUN
    // =====================================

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


    // =====================================
    // TOTAL KUNJUNGAN
    // =====================================

    $totalPengunjung = $kunjungans->count();


    // =====================================
    // PENGUNJUNG PALING SERING BERKUNJUNG
    // =====================================

    $pengunjungTerbanyak = '-';

    $jumlahKunjunganTerbanyak = 0;


    if ($kunjungans->isNotEmpty()) {

        $kunjunganTerbanyak = $kunjungans
            ->groupBy('pengunjung_id')
            ->sortByDesc(function ($data) {

                return $data->count();

            })
            ->first();


        if ($kunjunganTerbanyak) {

            $jumlahKunjunganTerbanyak =
                $kunjunganTerbanyak->count();


            $pengunjung =
                $kunjunganTerbanyak
                    ->first()
                    ->pengunjung;


            if ($pengunjung) {

                $pengunjungTerbanyak =
                    $pengunjung->nama;

            }
        }
    }


    // =====================================
    // KIRIM DATA KE VIEW
    // =====================================

    return view(
        'admin.arsip.show',
        compact(
            'kunjungans',
            'tahun',
            'bulan',
            'namaBulan',
            'totalPengunjung',
            'pengunjungTerbanyak',
            'jumlahKunjunganTerbanyak'
        )
    );

}

public function pengunjung($tahun, $bulan)
{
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


    // =====================================
    // AMBIL DATA KUNJUNGAN
    // =====================================

    $kunjungans = Kunjungan::with('pengunjung')
        ->whereYear(
            'tanggal_kunjungan',
            $tahun
        )
        ->whereMonth(
            'tanggal_kunjungan',
            $bulan
        )
        ->get();


    // =====================================
    // KELOMPOKKAN BERDASARKAN PENGUNJUNG
    // =====================================

    $pengunjungs = $kunjungans
        ->groupBy('pengunjung_id')
        ->map(function ($data) {

            $pengunjung = $data->first()->pengunjung;

            return [
                'id_pengunjung' => $pengunjung->id_pengunjung,
                'nisn_nip' => $pengunjung->nisn_nip,
                'nama' => $pengunjung->nama,
                'kelas_jabatan' => $pengunjung->kelas_jabatan,
                'jumlah_kunjungan' => $data->count(),
            ];

        })
        ->values();


    return view(
        'admin.arsip.pengunjung',
        compact(
            'tahun',
            'bulan',
            'namaBulan',
            'pengunjungs'
        )
    );
}

}