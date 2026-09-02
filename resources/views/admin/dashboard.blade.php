@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>

    body,
    #content-wrapper {
        background: #fff7fa !important;
    }


    .dashboard-page {
        padding: 16px 24px 18px !important;
    }


    .dashboard-header {
        margin-bottom: 14px !important;
    }


    .dashboard-title {
        color: #222 !important;
        font-size: 22px !important;
        font-weight: 700 !important;
        margin: 0 !important;
    }


    #currentDateDisplay {
        background: #d18eae !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 6px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        padding: 7px 11px !important;
    }


    .dashboard-stat-row {
        margin-bottom: 2px !important;
    }


    .dashboard-stat-row > div {
        margin-bottom: 14px !important;
    }


    .dashboard-card {
        background: #ffffff !important;
        border: none !important;
        border-left: 4px solid #d18eae !important;
        border-radius: 8px !important;

        box-shadow:
            0 2px 7px
            rgba(0, 0, 0, 0.05) !important;

        min-height: 88px !important;
        transition: 0.2s ease !important;
    }


    .dashboard-card:hover {
        transform: translateY(-2px);

        box-shadow:
            0 4px 10px
            rgba(0, 0, 0, 0.08) !important;
    }


    .dashboard-card .card-body {
        padding: 14px 18px !important;
    }


    .dashboard-card-title {
        color: #777 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        margin-bottom: 6px !important;
    }


    .dashboard-card-number {
        color: #222 !important;
        font-size: 22px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
    }


    .dashboard-card-icon {
        color: #d18eae !important;
        font-size: 25px !important;
    }


    .chart-row {
        margin-top: 0 !important;
    }


    .chart-card {
        background: #ffffff !important;
        border: none !important;
        border-radius: 8px !important;

        box-shadow:
            0 2px 7px
            rgba(0, 0, 0, 0.05) !important;

        overflow: hidden !important;
        margin-bottom: 0 !important;
    }


    .chart-card .card-header {
        background: #dfb4c8 !important;
        border: none !important;
        padding: 10px 16px !important;
    }


    .chart-card .card-header h6 {
        color: #222 !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        margin: 0 !important;
    }


    .chart-card .card-header i {
        color: #222 !important;
        font-size: 14px !important;
    }


    .chart-card .card-body {
        padding: 14px 20px 12px !important;
    }


    .chart-container {
        position: relative;
        width: 100%;
        height: 240px !important;
    }


    .chart-container canvas {
        width: 100% !important;
        height: 100% !important;
    }


    .chart-info {
        display: flex;
        justify-content: space-between;
        align-items: center;

        margin-top: 8px !important;
        padding-top: 9px !important;

        border-top: 1px solid #eeeeee;

        color: #666 !important;
        font-size: 12px !important;
    }


    .chart-info strong {
        color: #c56f95 !important;
        font-weight: 700 !important;
    }


    @media (max-width: 768px) {

        .dashboard-page {
            padding: 15px 18px !important;
        }


        .dashboard-title {
            font-size: 20px !important;
        }


        .chart-container {
            height: 220px !important;
        }


        .chart-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

    }


    @media (max-width: 576px) {

        .dashboard-page {
            padding: 14px 15px !important;
        }


        .dashboard-title {
            font-size: 19px !important;
        }


        #currentDateDisplay {
            margin-top: 8px;
        }


        .chart-container {
            height: 200px !important;
        }

    }

</style>


<div class="container-fluid dashboard-page">


    <div
        class="
            dashboard-header
            d-sm-flex
            align-items-center
            justify-content-between
        "
    >

        <h1 class="dashboard-title">
            Kunjungan Perpustakaan
        </h1>


        <span
            class="badge"
            id="currentDateDisplay"
        ></span>

    </div>


    <div class="row dashboard-stat-row">


        <div class="col-xl-6 col-md-6">

            <div class="card dashboard-card h-100">

                <div class="card-body">

                    <div
                        class="
                            row
                            no-gutters
                            align-items-center
                        "
                    >

                        <div class="col mr-2">

                            <div class="dashboard-card-title">
                                Total Kunjungan Hari Ini
                            </div>


                            <div class="dashboard-card-number">
                                {{ $totalHariIni }} Orang
                            </div>

                        </div>


                        <div class="col-auto">

                            <i
                                class="
                                    fas
                                    fa-users
                                    dashboard-card-icon
                                "
                            ></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-xl-6 col-md-6">

            <div class="card dashboard-card h-100">

                <div class="card-body">

                    <div
                        class="
                            row
                            no-gutters
                            align-items-center
                        "
                    >

                        <div class="col mr-2">

                            <div class="dashboard-card-title">
                                Total Kunjungan Minggu Ini
                            </div>


                            <div class="dashboard-card-number">
                                {{ $totalMingguIni }} Orang
                            </div>

                        </div>


                        <div class="col-auto">

                            <i
                                class="
                                    fas
                                    fa-calendar-week
                                    dashboard-card-icon
                                "
                            ></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    </div>


    <div class="row chart-row">

        <div class="col-lg-12">

            <div class="card chart-card">


                <div class="card-header">

                    <h6>

                        <i
                            class="
                                fas
                                fa-chart-line
                                mr-2
                            "
                        ></i>

                        Grafik Kunjungan Minggu Ini

                    </h6>

                </div>


                <div class="card-body">


                    <div class="chart-container">

                        <canvas
                            id="chartKunjungan"
                        ></canvas>

                    </div>


                    <div class="chart-info">

                        <div>

                            <strong>Periode:</strong>

                            Senin - Minggu

                        </div>


                        <div>

                            <strong>Keterangan:</strong>

                            Jumlah Kunjungan Per Hari

                        </div>

                    </div>


                </div>

            </div>

        </div>

    </div>


</div>


@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        function tampilkanTanggal() {

            var now = new Date();


            var hari = [

                'Minggu',
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu'

            ];


            var bulan = [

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


            var tanggal =

                hari[now.getDay()]

                + ', '

                + now.getDate()

                + ' '

                + bulan[now.getMonth()]

                + ' '

                + now.getFullYear();


            var display = document.getElementById(
                'currentDateDisplay'
            );


            if (display) {

                display.textContent = tanggal;

            }

        }


        tampilkanTanggal();


        var canvas = document.getElementById(
            'chartKunjungan'
        );


        if (!canvas) {
            return;
        }


        var ctx = canvas.getContext('2d');


        new Chart(ctx, {

            type: 'line',


            data: {

                labels: [

                    'Senin',
                    'Selasa',
                    'Rabu',
                    'Kamis',
                    'Jumat',
                    'Sabtu',
                    'Minggu'

                ],


                datasets: [

                    {

                        label: 'Jumlah Kunjungan',

                        data: @json($dataGrafik),

                        borderColor: '#d18eae',

                        backgroundColor:
                            'rgba(223, 180, 200, 0.18)',

                        borderWidth: 2,

                        tension: 0.4,

                        fill: true,

                        pointBackgroundColor:
                            '#d18eae',

                        pointBorderColor:
                            '#ffffff',

                        pointBorderWidth: 2,

                        pointRadius: 4,

                        pointHoverRadius: 6

                    }

                ]

            },


            options: {

                responsive: true,

                maintainAspectRatio: false,


                scales: {

                    y: {

                        beginAtZero: true,


                        ticks: {

                            precision: 0,

                            stepSize: 1,

                            font: {
                                size: 11
                            }

                        },


                        grid: {

                            color:
                                'rgba(0, 0, 0, 0.05)'

                        }

                    },


                    x: {

                        ticks: {

                            font: {
                                size: 11
                            }

                        },


                        grid: {

                            display: false

                        }

                    }

                },


                plugins: {

                    legend: {

                        display: false

                    },


                    tooltip: {

                        backgroundColor:
                            '#d18eae',

                        displayColors:
                            false,


                        callbacks: {

                            label:
                                function(context) {

                                    return
                                        context.parsed.y
                                        + ' Orang';

                                }

                        }

                    }

                }

            }

        });


    }

);

</script>

@endpush