@extends('layouts.app')

@section('title', 'Arsip Kunjungan')

@section('content')

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            Arsip Kunjungan
        </h1>

        <form method="GET" action="{{ route('admin.arsip.index') }}" class="d-flex">

            <select name="tahun"
                    class="form-control"
                    onchange="this.form.submit()">

                @for ($i = date('Y'); $i >= date('Y') - 5; $i--)

                    <option value="{{ $i }}"
                        {{ $tahun == $i ? 'selected' : '' }}>
                        {{ $i }}
                    </option>

                @endfor

            </select>

        </form>

    </div>


    <div class="row">

        <div class="col-xl-4 col-md-6 mb-4">

            <div class="card shadow h-100 py-2">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Tahun
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $tahun }}
                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-calendar fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-xl-4 col-md-6 mb-4">

            <div class="card shadow h-100 py-2">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Total Kunjungan/{{ $tahun }}
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalTahun }}
                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-users fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-xl-4 col-md-6 mb-4">

            <div class="card shadow h-100 py-2">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Bulan Tertinggi
                            </div>

                            <div class="h5 mb-0 font-weight-bold text-gray-800">

                                @if ($bulanTertinggi)

                                    {{ $bulanTertinggi->nama_bulan }}

                                @else

                                    -

                                @endif

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">

                <i class="fas fa-archive mr-2"></i>

                Arsip Kunjungan Tahun {{ $tahun }}

            </h6>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead style="background-color: #dfb4c8;">

                        <tr>

                            <th>No</th>

                            <th>Bulan</th>

                            <th>Tahun</th>

                            <th>Total Pengunjung</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($arsip as $index => $data)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $data->nama_bulan }}
                                </td>

                                <td>
                                    {{ $data->tahun }}
                                </td>

                                <td>
                                    {{ $data->total_pengunjung }}
                                </td>

                                <td>

                                    <a href="{{ route('admin.kunjungan.index', ['bulan' => $data->bulan, 'tahun' => $data->tahun]) }}"
                                       class="btn btn-sm"
                                       style="background-color: #d18eae; color: #000;">

                                        <i class="fas fa-search"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center">

                                    Belum ada data kunjungan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection