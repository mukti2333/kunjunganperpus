@extends('layouts.app')

@section('title', 'Arsip Kunjungan')

@section('content')

<div class="container-fluid archive-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="archive-header">

        <h1>
            Arsip Kunjungan
        </h1>

        <div class="filter-area">

            {{-- FILTER TAHUN --}}
            <select class="archive-filter" id="filterTahun">

                <option value="all">
                    📅 Semua Tahun
                </option>

                @foreach($kunjungan->groupBy(function($item) {
                    return \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('Y');
                })->keys()->sortDesc() as $tahun)

                    <option value="{{ $tahun }}">
                        📅 {{ $tahun }}
                    </option>

                @endforeach

            </select>


            {{-- FILTER BULAN --}}
            <select class="archive-filter" id="filterBulan">

                <option value="all">
                    📅 Semua Bulan
                </option>

                <option value="01">Januari</option>
                <option value="02">Februari</option>
                <option value="03">Maret</option>
                <option value="04">April</option>
                <option value="05">Mei</option>
                <option value="06">Juni</option>
                <option value="07">Juli</option>
                <option value="08">Agustus</option>
                <option value="09">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>

            </select>

        </div>

    </div>


    {{-- =====================================================
         SUMMARY CARD
    ====================================================== --}}

    @php

        $tahunSekarang = now()->format('Y');
        $bulanSekarang = now()->format('m');

        /*
        |--------------------------------------------------------------------------
        | TOTAL KUNJUNGAN BULAN SEKARANG
        |--------------------------------------------------------------------------
        */

        $totalBulanSekarang = $kunjungan->filter(function ($item) use (
            $tahunSekarang,
            $bulanSekarang
        ) {

            $tanggal = \Carbon\Carbon::parse(
                $item->tanggal_kunjungan
            );

            return
                $tanggal->format('Y') == $tahunSekarang &&
                $tanggal->format('m') == $bulanSekarang;

        })->count();


        /*
        |--------------------------------------------------------------------------
        | BULAN TERTINGGI
        |--------------------------------------------------------------------------
        */

        $bulanTertinggiData = $kunjungan
            ->groupBy(function ($item) {

                return \Carbon\Carbon::parse(
                    $item->tanggal_kunjungan
                )->format('Y-m');

            })
            ->sortByDesc(function ($data) {

                return $data->count();

            })
            ->first();


        $bulanTertinggi = '-';

        if ($bulanTertinggiData) {

            $tanggalTertinggi = \Carbon\Carbon::parse(
                $bulanTertinggiData->first()->tanggal_kunjungan
            );

            $bulanTertinggi =
                $tanggalTertinggi->translatedFormat('F');
        }

    @endphp


    <div class="row summary-row">

        {{-- TAHUN --}}
        <div class="col-xl-4 col-md-6 mb-4">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div class="summary-content">

                    <div class="summary-label">
                        Tahun
                    </div>

                    <div class="summary-value"
                         id="tahunAktif">

                        {{ $tahunSekarang }}

                    </div>

                </div>

            </div>

        </div>


        {{-- TOTAL KUNJUNGAN --}}
        <div class="col-xl-4 col-md-6 mb-4">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="summary-content">

                    <div class="summary-label">

                        Total
                        <br>
                        Kunjungan/th

                    </div>

                    <div class="summary-value"
                         id="totalKunjungan">

                        {{ $totalBulanSekarang }}

                    </div>

                </div>

            </div>

        </div>


        {{-- BULAN TERTINGGI --}}
        <div class="col-xl-4 col-md-6 mb-4">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="summary-content">

                    <div class="summary-label">

                        Bulan
                        <br>
                        tertinggi

                    </div>

                    <div class="summary-value">

                        {{ $bulanTertinggi }}

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         TABEL ARSIP
    ====================================================== --}}

    <div class="archive-table-card">

        <div class="table-responsive">

            <table class="table archive-table"
                   id="tableArsip"
                   width="100%"
                   cellspacing="0">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Bulan</th>

                        <th>Tahun</th>

                        <th>Total Pengunjung</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                    @php

                        $dataBulan = $kunjungan
                            ->groupBy(function($item) {

                                return \Carbon\Carbon::parse(
                                    $item->tanggal_kunjungan
                                )->format('Y-m');

                            })
                            ->sortKeysDesc();

                    @endphp


                    @forelse($dataBulan as $periode => $data)

                        @php

                            $tanggal =
                                \Carbon\Carbon::createFromFormat(
                                    'Y-m',
                                    $periode
                                );


                            /*
                            |--------------------------------------------------------------------------
                            | HITUNG PENGUNJUNG TERBANYAK
                            |--------------------------------------------------------------------------
                            */

                            $pengunjungTerbanyak = $data
                                ->groupBy('pengunjung_id')
                                ->sortByDesc(function ($pengunjung) {

                                    return $pengunjung->count();

                                })
                                ->first();


                            $namaPengunjungTerbanyak = '-';

                            $jumlahKunjunganTerbanyak = 0;


                            if ($pengunjungTerbanyak) {

                                $jumlahKunjunganTerbanyak =
                                    $pengunjungTerbanyak->count();


                                $namaPengunjungTerbanyak =
                                    optional(
                                        $pengunjungTerbanyak->first()->pengunjung
                                    )->nama ?? '-';

                            }

                        @endphp


                        <tr class="archive-row"
                            data-tahun="{{ $tanggal->format('Y') }}"
                            data-bulan="{{ $tanggal->format('m') }}">

                            {{-- NO --}}
                            <td class="text-center">

                                {{ $loop->iteration }}

                            </td>


                            {{-- BULAN --}}
                            <td class="text-center font-weight-bold">

                                {{ $tanggal->translatedFormat('F') }}

                            </td>


                            {{-- TAHUN --}}
                            <td class="text-center">

                                {{ $tanggal->format('Y') }}

                            </td>


                            {{-- TOTAL --}}
                            <td class="text-center font-weight-bold">

                                {{ $data->count() }}

                            </td>


                            {{-- AKSI --}}
                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn-detail"

                                    onclick="lihatDetail(
                                        '{{ $tanggal->format('Y') }}',
                                        '{{ $tanggal->format('m') }}',
                                        @js($namaPengunjungTerbanyak),
                                        {{ $jumlahKunjunganTerbanyak }},
                                        {{ $data->count() }}
                                    )"

                                    title="Lihat detail">

                                    <i class="fas fa-file-invoice"></i>
                                    <i class="fas fa-search"></i>

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="empty-data">

                                <i class="fas fa-folder-open"></i>

                                <div>
                                    Belum ada arsip kunjungan.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =================================================
             FOOTER TABLE
        ================================================== --}}

        <div class="table-footer">

            <div id="showingText">

                Showing
                <strong id="jumlahEntries">
                    0
                </strong>
                entries

            </div>


            <div class="pagination-custom">

                <button type="button"
                        class="page-arrow"
                        id="prevPage">

                    &lt;

                </button>


                <button type="button"
                        class="page-number active">

                    1

                </button>


                <button type="button"
                        class="page-number">

                    2

                </button>


                <button type="button"
                        class="page-arrow"
                        id="nextPage">

                    &gt;

                </button>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     MODAL DETAIL
========================================================= --}}

<div class="modal fade"
     id="detailModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content detail-modal">

            {{-- HEADER MODAL --}}
            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="fas fa-archive mr-2"></i>

                    Detail Arsip Kunjungan

                </h5>


                <button type="button"
                        class="close"
                        data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            {{-- BODY --}}
            <div class="modal-body">

                <div class="detail-info">

                    {{-- BULAN --}}
                    <div>

                        <span>
                            Bulan
                        </span>

                        <strong id="detailBulan">
                            -
                        </strong>

                    </div>


                    {{-- TAHUN --}}
                    <div>

                        <span>
                            Tahun
                        </span>

                        <strong id="detailTahun">
                            -
                        </strong>

                    </div>


                    {{-- TOTAL --}}
                    <div>

                        <span>
                            Total Pengunjung
                        </span>

                        <strong id="detailTotal">
                            -
                        </strong>

                    </div>


                    {{-- PENGUNJUNG TERBANYAK --}}
                    <div>

                        <span>
                            Pengunjung Terbanyak
                        </span>

                        <strong id="detailPengunjungTerbanyak">
                            -
                        </strong>

                        <small id="detailJumlahTerbanyak">
                            -
                        </small>

                    </div>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                    Tutup

                </button>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     CSS
========================================================= --}}

<style>

    /* =====================================================
       HALAMAN
    ====================================================== */

    .archive-page {

        padding: 35px 38px 50px;

        background: #f4f5f9;

        min-height: calc(100vh - 70px);

    }


    /* =====================================================
       HEADER
    ====================================================== */

    .archive-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 25px;

    }


    .archive-header h1 {

        margin: 0;

        font-size: 32px;

        font-weight: 700;

        color: #111;

    }


    /* =====================================================
       FILTER
    ====================================================== */

    .filter-area {

        display: flex;

        gap: 12px;

    }


    .archive-filter {

        height: 42px;

        min-width: 135px;

        padding: 0 14px;

        border: none;

        border-radius: 10px;

        background: #fff;

        color: #222;

        font-size: 15px;

        font-weight: 500;

        box-shadow: 0 2px 8px rgba(0,0,0,.06);

        cursor: pointer;

        outline: none;

    }


    .archive-filter:focus {

        box-shadow:
            0 0 0 2px #e4a7c1;

    }


    /* =====================================================
       SUMMARY
    ====================================================== */

    .summary-row {

        margin-left: -8px;

        margin-right: -8px;

    }


    .summary-row > div {

        padding-left: 8px;

        padding-right: 8px;

    }


    .summary-card {

        background: #fff;

        min-height: 112px;

        border-radius: 15px;

        display: flex;

        align-items: center;

        padding: 17px;

        box-shadow:
            0 4px 15px rgba(0,0,0,.05);

    }


    .summary-icon {

        width: 76px;

        height: 76px;

        border-radius: 12px;

        background: #f0bfd3;

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

    }


    .summary-icon i {

        color: #cf82a8;

        font-size: 39px;

    }


    .summary-content {

        padding-left: 15px;

    }


    .summary-label {

        font-size: 15px;

        color: #333;

        line-height: 1.25;

        margin-bottom: 4px;

    }


    .summary-value {

        font-size: 22px;

        font-weight: 700;

        color: #000;

    }


    /* =====================================================
       TABLE CARD
    ====================================================== */

    .archive-table-card {

        background: #fff;

        border-radius: 15px;

        padding: 18px;

        box-shadow:
            0 4px 15px rgba(0,0,0,.05);

        margin-top: 2px;

    }


    .archive-table {

        margin-bottom: 0;

        border-collapse: collapse;

    }


    .archive-table thead th {

        background: #e8b6cd;

        color: #111;

        font-size: 14px;

        font-weight: 600;

        text-align: center;

        vertical-align: middle;

        height: 51px;

        border: 1px solid #ddd;

    }


    .archive-table tbody td {

        height: 51px;

        vertical-align: middle;

        border: 1px solid #ddd;

        color: #111;

        font-size: 14px;

    }


    .archive-table tbody tr:hover {

        background: #fff6fa;

    }


    /* =====================================================
       LEBAR KOLOM
    ====================================================== */

    .archive-table th:nth-child(1) {

        width: 8%;

    }


    .archive-table th:nth-child(2) {

        width: 30%;

    }


    .archive-table th:nth-child(3) {

        width: 15%;

    }


    .archive-table th:nth-child(4) {

        width: 30%;

    }


    .archive-table th:nth-child(5) {

        width: 17%;

    }


    /* =====================================================
       BUTTON DETAIL
    ====================================================== */

    .btn-detail {

        width: 38px;

        height: 38px;

        border: 1px solid #efd4e1;

        border-radius: 8px;

        background: #fff8fb;

        color: #555;

        cursor: pointer;

        transition: .2s;

    }


    .btn-detail:hover {

        background: #e8b0c9;

        color: #111;

        transform: translateY(-1px);

    }


    .btn-detail i {

        font-size: 14px;

    }


    /* =====================================================
       TABLE FOOTER
    ====================================================== */

    .table-footer {

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 20px 10px 5px;

        font-size: 14px;

        color: #222;

    }


    .pagination-custom {

        display: flex;

        align-items: center;

        gap: 5px;

    }


    .page-arrow,

    .page-number {

        min-width: 32px;

        height: 32px;

        border: none;

        background: transparent;

        border-radius: 5px;

        cursor: pointer;

        font-size: 14px;

    }


    .page-number.active {

        background: #e4a7c1;

        color: #fff;

    }


    .page-number:hover,

    .page-arrow:hover {

        background: #f3d4e1;

    }


    /* =====================================================
       EMPTY DATA
    ====================================================== */

    .empty-data {

        text-align: center;

        padding: 50px !important;

        color: #888 !important;

    }


    .empty-data i {

        font-size: 40px;

        margin-bottom: 10px;

        color: #d99ab8;

    }


    /* =====================================================
       MODAL
    ====================================================== */

    .detail-modal {

        border: none;

        border-radius: 15px;

        overflow: hidden;

    }


    .detail-modal .modal-header {

        background: #e4afc8;

        border: none;

        padding: 20px 25px;

    }


    .detail-modal .modal-title {

        font-weight: 700;

        color: #111;

        font-size: 22px;

    }


    .detail-modal .modal-body {

        padding: 25px;

    }


    .detail-info {

        display: grid;

        grid-template-columns: repeat(2, 1fr);

        gap: 15px;

    }


    .detail-info div {

        background: #fff5f9;

        border-radius: 10px;

        padding: 20px;

        text-align: center;

    }


    .detail-info span {

        display: block;

        color: #777;

        font-size: 14px;

        margin-bottom: 7px;

    }


    .detail-info strong {

        display: block;

        color: #111;

        font-size: 20px;

        font-weight: 700;

    }


    .detail-info small {

        display: block;

        margin-top: 5px;

        color: #777;

        font-size: 13px;

    }


    .detail-modal .modal-footer {

        border-top: 1px solid #eee;

        padding: 15px 25px;

    }


    /* =====================================================
       RESPONSIVE
    ====================================================== */

    @media (max-width: 992px) {

        .archive-header {

            flex-direction: column;

            align-items: flex-start;

            gap: 15px;

        }


        .filter-area {

            width: 100%;

        }


        .archive-filter {

            flex: 1;

        }

    }


    @media (max-width: 768px) {

        .archive-page {

            padding: 25px 15px;

        }


        .archive-header h1 {

            font-size: 26px;

        }


        .summary-card {

            min-height: 100px;

        }


        .summary-icon {

            width: 65px;

            height: 65px;

        }


        .summary-icon i {

            font-size: 30px;

        }


        .detail-info {

            grid-template-columns: 1fr;

        }


        .table-footer {

            flex-direction: column;

            align-items: flex-start;

            gap: 15px;

        }

    }

</style>


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const filterTahun =
        document.getElementById('filterTahun');

    const filterBulan =
        document.getElementById('filterBulan');

    const rows =
        document.querySelectorAll('.archive-row');

    const tahunAktif =
        document.getElementById('tahunAktif');

    const totalKunjungan =
        document.getElementById('totalKunjungan');

    const showingText =
        document.getElementById('showingText');

    const jumlahEntries =
        document.getElementById('jumlahEntries');


    /*
    |--------------------------------------------------------------------------
    | TAHUN DAN BULAN SEKARANG
    |--------------------------------------------------------------------------
    */

    const tahunSekarang =
        new Date().getFullYear().toString();

    const bulanSekarang =
        String(new Date().getMonth() + 1)
            .padStart(2, '0');


    /*
    |--------------------------------------------------------------------------
    | SET DEFAULT FILTER
    |--------------------------------------------------------------------------
    */

    filterTahun.value = tahunSekarang;

    filterBulan.value = bulanSekarang;


    /*
    |--------------------------------------------------------------------------
    | FILTER ARSIP
    |--------------------------------------------------------------------------
    */

    function filterArsip() {

        const tahun =
            filterTahun.value;

        const bulan =
            filterBulan.value;


        let jumlah = 0;

        let total = 0;


        rows.forEach(function(row) {

            const rowTahun =
                row.getAttribute('data-tahun');

            const rowBulan =
                row.getAttribute('data-bulan');


            const cocokTahun =
                tahun === 'all' ||
                rowTahun === tahun;


            const cocokBulan =
                bulan === 'all' ||
                rowBulan === bulan;


            if (cocokTahun && cocokBulan) {

                row.style.display = '';

                jumlah++;


                /*
                |--------------------------------------------------------------------------
                | AMBIL TOTAL PENGUNJUNG DARI KOLOM KE-4
                |--------------------------------------------------------------------------
                */

                const kolomTotal =
                    row.querySelectorAll('td')[3];


                if (kolomTotal) {

                    total +=
                        parseInt(
                            kolomTotal.textContent.trim()
                        ) || 0;

                }

            } else {

                row.style.display = 'none';

            }

        });


        /*
        |--------------------------------------------------------------------------
        | UPDATE TAHUN CARD
        |--------------------------------------------------------------------------
        */

        if (tahun !== 'all') {

            tahunAktif.textContent =
                tahun;

        } else {

            tahunAktif.textContent =
                new Date().getFullYear();

        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE TOTAL CARD
        |--------------------------------------------------------------------------
        */

        totalKunjungan.textContent =
            total;


        /*
        |--------------------------------------------------------------------------
        | UPDATE SHOWING
        |--------------------------------------------------------------------------
        */

        jumlahEntries.textContent =
            jumlah;

    }


    /*
    |--------------------------------------------------------------------------
    | EVENT FILTER
    |--------------------------------------------------------------------------
    */

    filterTahun.addEventListener(
        'change',
        filterArsip
    );


    filterBulan.addEventListener(
        'change',
        filterArsip
    );


    /*
    |--------------------------------------------------------------------------
    | DETAIL ARSIP
    |--------------------------------------------------------------------------
    */

    window.lihatDetail = function (
        tahun,
        bulan,
        namaPengunjung,
        jumlahPengunjung,
        totalPengunjung
    ) {


        const namaBulan = [

            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'

        ];


        /*
        |--------------------------------------------------------------------------
        | BULAN
        |--------------------------------------------------------------------------
        */

        document.getElementById(
            'detailBulan'
        ).textContent =
            namaBulan[
                parseInt(bulan) - 1
            ];


        /*
        |--------------------------------------------------------------------------
        | TAHUN
        |--------------------------------------------------------------------------
        */

        document.getElementById(
            'detailTahun'
        ).textContent =
            tahun;


        /*
        |--------------------------------------------------------------------------
        | TOTAL PENGUNJUNG
        |--------------------------------------------------------------------------
        */

        document.getElementById(
            'detailTotal'
        ).textContent =
            totalPengunjung;


        /*
        |--------------------------------------------------------------------------
        | PENGUNJUNG TERBANYAK
        |--------------------------------------------------------------------------
        */

        document.getElementById(
            'detailPengunjungTerbanyak'
        ).textContent =
            namaPengunjung;


        /*
        |--------------------------------------------------------------------------
        | JUMLAH KUNJUNGAN ORANG TERBANYAK
        |--------------------------------------------------------------------------
        */

        document.getElementById(
            'detailJumlahTerbanyak'
        ).textContent =
            jumlahPengunjung +
            ' kali berkunjung';


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN MODAL
        |--------------------------------------------------------------------------
        */

        $('#detailModal').modal('show');

    };


    /*
    |--------------------------------------------------------------------------
    | JALANKAN FILTER SAAT HALAMAN DIBUKA
    |--------------------------------------------------------------------------
    */

    filterArsip();

});

</script>

@endsection