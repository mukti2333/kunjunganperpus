<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        $arsip = Kunjungan::selectRaw('
                MONTH(tanggal_kunjungan) as bulan,
                YEAR(tanggal_kunjungan) as tahun,
                COUNT(*) as total_pengunjung
            ')
            ->whereYear('tanggal_kunjungan', $tahun)
            ->groupBy('tahun', 'bulan')
            ->orderBy('bulan')
            ->get();

        $totalKunjungan = $arsip->sum('total_pengunjung');

        $bulanTertinggi = $arsip
            ->sortByDesc('total_pengunjung')
            ->first();

        return view('pages.kunjungan.arsip', compact(
            'arsip',
            'tahun',
            'totalKunjungan',
            'bulanTertinggi'
        ));
    }
}