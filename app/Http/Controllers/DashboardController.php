<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Kunjungan::whereDate(
            'tanggal_kunjungan',
            Carbon::today()
        )->count();

        $mingguIni = Kunjungan::whereBetween(
            'tanggal_kunjungan',
            [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]
        )->count();

        $bulanIni = Kunjungan::whereMonth(
            'tanggal_kunjungan',
            Carbon::now()->month
        )
        ->whereYear(
            'tanggal_kunjungan',
            Carbon::now()->year
        )
        ->count();

        return view('admin.dashboard', compact(
            'hariIni',
            'mingguIni',
            'bulanIni'
        ));
    }
}