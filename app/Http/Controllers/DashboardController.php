<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKunjungan = Kunjungan::count();

        $dataGrafik = Kunjungan::selectRaw('DATE(tanggal_kunjungan) as tanggal, COUNT(*) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labels = $dataGrafik->pluck('tanggal');
        $data = $dataGrafik->pluck('total');

        return view('admin.dashboard', compact(
            'totalKunjungan',
            'labels',
            'data'
        ));
    }
}