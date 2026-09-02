@extends('layouts.app')

@section('title', 'Daftar Pengunjung')

@section('content')

<style>

    /* ================================
       HALAMAN
    ================================ */

    .daftar-pengunjung-page {
        padding: 10px 16px 30px;
    }


    /* ================================
       BREADCRUMB
    ================================ */

    .breadcrumb-arsip {
        margin-bottom: 10px;

        font-size: 13px;
        font-weight: 600;

        color: #333;
    }


    /* ================================
       HEADER
    ================================ */

    .daftar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;

        margin-bottom: 20px;
    }


    .daftar-title {
        margin: 0;

        font-size: 28px;
        font-weight: 700;

        color: #252b35;
    }


    /* ================================
       SEARCH
    ================================ */

    .search-box {
        position: relative;

        width: 260px;
    }


    .search-box input {
        width: 100%;
        height: 44px;

        padding: 0 45px 0 18px;

        border: 2px solid #6f7780;
        border-radius: 25px;

        background: #f8f9fb;

        outline: none;

        font-size: 14px;
    }


    .search-box i {
        position: absolute;

        right: 16px;
        top: 50%;

        transform: translateY(-50%);

        font-size: 20px;

        color: #59616b;
    }


    /* ================================
       TABLE
    ================================ */

    .table-pengunjung-wrapper {
        width: 100%;

        overflow-x: auto;
    }


    .table-pengunjung {
        width: 100%;

        border-collapse: collapse;

        background: #ffffff;
    }


    .table-pengunjung thead th {
        padding: 16px 10px;

        background: #d3b2c0;

        font-size: 14px;
        font-weight: 600;

        color: #222;

        text-align: center;
        white-space: nowrap;
    }


    .table-pengunjung tbody td {
        padding: 16px 10px;

        border-bottom: 1px solid #dddddd;
        border-right: 1px solid #e5e5e5;

        font-size: 15px;

        color: #303640;

        text-align: center;
    }


    .table-pengunjung tbody tr:hover {
        background: #faf6f8;
    }


    /* ================================
       EMPTY
    ================================ */

    .empty-pengunjung {
        padding: 35px !important;

        text-align: center;

        color: #777;
    }


    /* ================================
       FOOTER
    ================================ */

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;

        margin-top: 45px;

        padding: 0 20px;

        font-size: 16px;
        font-weight: 600;

        color: #222;
    }


    /* ================================
       PAGINATION
    ================================ */

    .pagination-custom {
        display: flex;
        align-items: center;

        gap: 8px;
    }


    .pagination-item {
        min-width: 26px;
        height: 26px;

        display: flex;
        justify-content: center;
        align-items: center;

        border: 1px solid #d4d4d4;

        text-decoration: none;

        color: #333;

        font-size: 14px;
    }


    .pagination-item.active {
        background: #d3b2c0;
    }


    .pagination-arrow {
        border: none;

        font-size: 18px;

        background: transparent;

        cursor: pointer;
    }


    /* ================================
       BUTTON BACK
    ================================ */

    .back-button-wrapper {
        display: flex;
        justify-content: flex-end;

        margin-top: 30px;
    }


    .btn-back-arsip {
        display: inline-flex;
        justify-content: center;
        align-items: center;

        min-width: 230px;
        height: 40px;

        border: 1px solid #777;
        border-radius: 6px;

        background: #f5f5f5;

        color: #222;

        text-decoration: none;

        font-size: 15px;
        font-weight: 600;
    }


    .btn-back-arsip:hover {
        background: #d3b2c0;

        color: #222;

        text-decoration: none;
    }


    /* ================================
       RESPONSIVE
    ================================ */

    @media (max-width: 768px) {

        .daftar-header {
            flex-direction: column;

            align-items: flex-start;

            gap: 15px;
        }


        .search-box {
            width: 100%;
        }


        .table-footer {
            flex-direction: column;

            align-items: flex-start;

            gap: 20px;

            padding: 0;
        }


        .back-button-wrapper {
            justify-content: flex-start;
        }

    }

</style>



<div class="daftar-pengunjung-page">


    {{-- ================================
       BREADCRUMB
    ================================ --}}

    <div class="breadcrumb-arsip">

        Arsip Kunjungan
        >
        Detail Arsip Kunjungan
        >
        Lihat Daftar Pengunjung

    </div>



    {{-- ================================
       HEADER
    ================================ --}}

    <div class="daftar-header">

        <h1 class="daftar-title">

            Daftar Pengunjung

        </h1>


        {{-- SEARCH --}}

        <div class="search-box">

            <input
                type="text"
                id="searchPengunjung"
                placeholder="Cari NIP/NISN, Nama..."
            >

            <i class="fas fa-search"></i>

        </div>


    </div>



    {{-- ================================
       TABLE
    ================================ --}}

    <div class="table-pengunjung-wrapper">

        <table class="table-pengunjung">


            <thead>

                <tr>

                    <th>No</th>

                    <th>NIP/NISN</th>

                    <th>Nama</th>

                    <th>Kelas/Jabatan</th>

                    <th>Jumlah Kunjungan</th>

                </tr>

            </thead>



            <tbody id="pengunjungTable">


                @forelse ($pengunjungs as $index => $pengunjung)

                    <tr>

                        {{-- NO --}}

                        <td>

                            {{ $index + 1 }}

                        </td>



                        {{-- NIP NISN --}}

                        <td>

                            {{ $pengunjung['nisn_nip'] }}

                        </td>



                        {{-- NAMA --}}

                        <td>

                            {{ $pengunjung['nama'] }}

                        </td>



                        {{-- KELAS JABATAN --}}

                        <td>

                            {{ $pengunjung['kelas_jabatan'] }}

                        </td>



                        {{-- JUMLAH KUNJUNGAN --}}

                        <td>

                            {{ $pengunjung['jumlah_kunjungan'] }}

                        </td>


                    </tr>


                @empty


                    <tr>

                        <td
                            colspan="5"
                            class="empty-pengunjung"
                        >

                            Belum ada data pengunjung.

                        </td>

                    </tr>


                @endforelse


            </tbody>


        </table>

    </div>



    {{-- ================================
       FOOTER
    ================================ --}}

    <div class="table-footer">


        <div>

            Showing

            @if ($pengunjungs->count() > 0)

                1 to {{ $pengunjungs->count() }}

            @else

                0

            @endif

            of {{ $pengunjungs->count() }} entries

        </div>


        <div class="pagination-custom">

            <button class="pagination-arrow">

                &lt;

            </button>


            <span class="pagination-item active">

                1

            </span>


            <button class="pagination-arrow">

                &gt;

            </button>

        </div>


    </div>



    {{-- ================================
       BACK BUTTON
    ================================ --}}

    <div class="back-button-wrapper">

        <a
            href="{{ route(
                'admin.arsip.show',
                [
                    'tahun' => $tahun,
                    'bulan' => $bulan
                ]
            ) }}"
            class="btn-back-arsip"
        >

            ← Kembali ke Detail Arsip

        </a>

    </div>


</div>



{{-- ================================
   SEARCH SCRIPT
================================ --}}

<script>

    document
        .getElementById('searchPengunjung')
        .addEventListener(
            'keyup',
            function () {

                let keyword =
                    this.value.toLowerCase();


                let rows =
                    document.querySelectorAll(
                        '#pengunjungTable tr'
                    );


                rows.forEach(
                    function (row) {

                        let text =
                            row.innerText.toLowerCase();


                        if (
                            text.includes(keyword)
                        ) {

                            row.style.display = '';

                        } else {

                            row.style.display = 'none';

                        }

                    }
                );

            }
        );

</script>

@endsection