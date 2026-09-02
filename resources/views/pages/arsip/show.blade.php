@extends('layouts.app')

@section('title', 'Detail Arsip Kunjungan')

@section('content')

<style>

    .arsip-detail-page {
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


    .detail-card {
        width: 100%;
        background: #ffffff;
        border-left: 6px solid #c985a8;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }


    .detail-header {
        min-height: 115px;
        padding: 22px 30px;
        background: #f5f6fa;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }


    .detail-header-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }


    .detail-icon {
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


    .detail-title h1 {
        margin: 0 0 5px;
        color: #d13f82;
        font-size: 27px;
        font-weight: 700;
    }


    .detail-title p {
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


    .detail-content {
        padding: 25px 35px;
    }


    .detail-row {
        display: grid;
        grid-template-columns: 250px 25px 1fr;
        align-items: center;
        min-height: 70px;
        border-bottom: 2px solid #e1e5ec;
        font-size: 16px;
    }


    .detail-row:last-child {
        border-bottom: none;
    }


    .detail-label {
        color: #49627d;
        font-weight: 500;
    }


    .detail-colon {
        color: #c985a8;
        font-weight: 700;
        text-align: center;
    }


    .detail-value {
        color: #34495e;
        font-weight: 600;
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


    .button-wrapper {
        margin-top: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }


    .btn-daftar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: #c985a8;
        color: #ffffff;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: 0.2s;
    }


    .btn-daftar:hover {
        background: #b97096;
        color: #ffffff;
        text-decoration: none;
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


    @media (max-width: 768px) {

        .arsip-detail-page {
            padding: 15px;
        }


        .detail-header {
            padding: 20px;
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }


        .detail-title h1 {
            font-size: 22px;
        }


        .detail-content {
            padding: 20px;
        }


        .detail-row {
            grid-template-columns: 140px 20px 1fr;
            font-size: 14px;
        }


        .tanggal-badge {
            font-size: 13px;
        }


        .button-wrapper {
            flex-direction: column;
            align-items: stretch;
        }


        .btn-daftar,
        .btn-kembali {
            justify-content: center;
        }

    }

</style>


<div class="arsip-detail-page">


    <div class="arsip-breadcrumb">

        Arsip Kunjungan

        <span class="arrow">›</span>

        Detail Arsip Kunjungan

    </div>


    <div class="detail-card">


        <div class="detail-header">


            <div class="detail-header-left">


                <div class="detail-icon">

                    <i class="fas fa-book-open"></i>

                </div>


                <div class="detail-title">

                    <h1>
                        Detail Arsip Kunjungan
                    </h1>

                    <p>
                        Informasi kunjungan perpustakaan
                    </p>

                </div>


            </div>


            <div class="tanggal-badge">

                <i class="far fa-calendar-alt"></i>

                {{ $namaBulan[$bulan] }} {{ $tahun }}

            </div>


        </div>


        <div class="detail-content">


            <div class="detail-row">

                <div class="detail-label">
                    Bulan
                </div>

                <div class="detail-colon">
                    :
                </div>

                <div class="detail-value">
                    {{ $namaBulan[$bulan] }}
                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Tahun
                </div>

                <div class="detail-colon">
                    :
                </div>

                <div class="detail-value">
                    {{ $tahun }}
                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Total Pengunjung
                </div>

                <div class="detail-colon">
                    :
                </div>

                <div class="detail-value">

                    <span class="jumlah-badge">
                        {{ $totalPengunjung }}
                    </span>

                </div>

            </div>


            <div class="detail-row">

                <div class="detail-label">
                    Pengunjung Terbanyak
                </div>

                <div class="detail-colon">
                    :
                </div>

                <div class="detail-value">
                    {{ $namaPengunjungTerbanyak }}
                </div>

            </div>


        </div>


    </div>


    <div class="button-wrapper">


        <a href="{{ route('admin.arsip.index') }}"
           class="btn-kembali">

            <i class="fas fa-arrow-left"></i>

            Kembali ke Arsip

        </a>


        <a href="{{ route('admin.arsip.daftar', [$tahun, $bulan]) }}"
           class="btn-daftar">

            <i class="fas fa-users"></i>

            Lihat Daftar Pengunjung

        </a>


    </div>


</div>

@endsection