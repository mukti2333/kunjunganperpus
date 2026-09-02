@extends('layouts.app')

@section('title', 'Daftar Pengunjung')

@section('content')

<style>

    .arsip-daftar-page {
        padding: 20px 30px 40px;
        background: #f8f9fc;
        min-height: 100vh;
    }


    .arsip-breadcrumb {
        margin-bottom: 20px;
        font-size: 15px;
        font-weight: 600;
        color: #637895;
    }


    .arsip-breadcrumb .arrow {
        color: #c985a8;
        margin: 0 8px;
    }


    .daftar-card {
        width: 100%;
        background: #ffffff;
        border-left: 6px solid #c985a8;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }


    .daftar-header {
        min-height: 115px;
        padding: 22px 30px;
        background: #f5f6fa;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }


    .daftar-header-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }


    .daftar-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: #dba3bd;
        color: #000000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        flex-shrink: 0;
    }


    .daftar-title h1 {
        margin: 0 0 5px;
        color: #d13f82;
        font-size: 27px;
        font-weight: 700;
    }


    .daftar-title p {
        margin: 0;
        color: #71829a;
        font-size: 15px;
    }


    .tanggal-badge {
        background: #dba3bd;
        color: #000000;
        padding: 11px 20px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }


    .daftar-content {
        padding: 25px 35px 30px;
    }


    .info-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding: 14px 18px;
        background: #fff4f8;
        border-radius: 10px;
        border: 1px solid #f1d4e0;
    }


    .info-text {
        color: #49627d;
        font-size: 15px;
        font-weight: 600;
    }


    .info-jumlah {
        color: #c45c88;
        font-weight: 700;
    }


    .table-card {
        background: #ffffff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(0, 0, 0, 0.07);
        border: 1px solid #edf0f5;
    }


    .table-wrapper {
        overflow-x: auto;
    }


    .arsip-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }


    .arsip-table thead {
        background: #efd2df;
    }


    .arsip-table th {
        padding: 15px 12px;
        color: #333333;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        border-right: 1px solid #e2c3d1;
        white-space: nowrap;
    }


    .arsip-table th:last-child {
        border-right: none;
    }


    .arsip-table td {
        padding: 15px 12px;
        color: #4a5568;
        font-size: 14px;
        text-align: center;
        border-top: 1px solid #edf0f5;
        border-right: 1px solid #edf0f5;
    }


    .arsip-table td:last-child {
        border-right: none;
    }


    .arsip-table tbody tr:hover {
        background: #fff8fb;
    }


    .arsip-table .nama {
        font-weight: 700;
        color: #334155;
        text-align: left;
    }


    .jumlah-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 45px;
        height: 40px;
        padding: 0 13px;
        border-radius: 25px;
        background: #f1d4e0;
        color: #c45c88;
        font-weight: 700;
    }


    .btn-wrapper {
        margin-top: 25px;
        display: flex;
        justify-content: flex-start;
    }


    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 20px;
        background: #ffffff;
        color: #c45c88;
        border: 2px solid #c985a8;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
    }


    .btn-kembali:hover {
        background: #dba3bd;
        color: #000000;
        text-decoration: none;
    }


    .empty-data {
        padding: 35px !important;
        color: #71829a !important;
        text-align: center !important;
    }


    @media (max-width: 768px) {

        .arsip-daftar-page {
            padding: 15px;
        }


        .daftar-header {
            padding: 20px;
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }


        .daftar-title h1 {
            font-size: 22px;
        }


        .daftar-content {
            padding: 20px;
        }


        .info-box {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

    }

</style>


<div class="arsip-daftar-page">


    <div class="arsip-breadcrumb">

        <span>Admin</span>

        <span class="arrow">›</span>

        <span>Arsip Kunjungan</span>

        <span class="arrow">›</span>

        <span>Daftar Pengunjung</span>

    </div>


    <div class="daftar-card">


        <div class="daftar-header">


            <div class="daftar-header-left">


                <div class="daftar-icon">

                    <i class="fas fa-users"></i>

                </div>


                <div class="daftar-title">

                    <h1>
                        Daftar Pengunjung
                    </h1>

                    <p>
                        Daftar kunjungan perpustakaan
                    </p>

                </div>


            </div>


            <div class="tanggal-badge">

                <i class="far fa-calendar-alt"></i>

                {{ $namaBulan[$bulan] }} {{ $tahun }}

            </div>


        </div>


        <div class="daftar-content">


            <div class="info-box">

                <div class="info-text">

                    Daftar pengunjung bulan
                    <span class="info-jumlah">
                        {{ $namaBulan[$bulan] }} {{ $tahun }}
                    </span>

                </div>


                <div class="info-text">

                    Total:
                    <span class="info-jumlah">
                        {{ $dataPengunjung->count() }} orang
                    </span>

                </div>

            </div>


            <div class="table-card">


                <div class="table-wrapper">


                    <table class="arsip-table">


                        <thead>

                            <tr>

                                <th>
                                    No
                                </th>

                                <th>
                                    Nama Pengunjung
                                </th>

                                <th>
                                    Jumlah Kunjungan
                                </th>

                                <th>
                                    NISN / NIP
                                </th>

                                <th>
                                    Kelas / Jabatan
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            @forelse($dataPengunjung as $pengunjungId => $kunjunganGrup)


                                @php

                                    $kunjunganPertama =
                                        $kunjunganGrup->first();

                                @endphp


                                <tr>


                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    <td class="nama">

                                        {{ $kunjunganPertama->pengunjung->nama ?? '-' }}

                                    </td>


                                    <td>

                                        <span class="jumlah-badge">

                                            {{ $kunjunganGrup->count() }}

                                        </span>

                                    </td>


                                    <td>

                                        {{ $kunjunganPertama->pengunjung->nisn_nip ?? '-' }}

                                    </td>


                                    <td>

                                        {{ $kunjunganPertama->pengunjung->kelas_jabatan ?? '-' }}

                                    </td>


                                </tr>


                            @empty


                                <tr>

                                    <td
                                        colspan="5"
                                        class="empty-data"
                                    >

                                        Belum ada data kunjungan.

                                    </td>

                                </tr>


                            @endforelse


                        </tbody>


                    </table>


                </div>


            </div>


            <div class="btn-wrapper">


                <a
                    href="{{ route('admin.arsip.show', [$tahun, $bulan]) }}"
                    class="btn-kembali"
                >

                    <i class="fas fa-arrow-left"></i>

                    Kembali ke Detail Arsip

                </a>


            </div>


        </div>

    </div>

</div>

@endsection