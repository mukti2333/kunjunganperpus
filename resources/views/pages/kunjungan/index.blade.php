@extends('layouts.app')

@section('title', 'Data Kunjungan Hari Ini')


@section('content')

<div class="container-fluid">


    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">

            Data Kunjungan Hari Ini

            <small class="text-muted" style="font-size: 14px;">

                {{ \Carbon\Carbon::now()->format('d M Y') }}

            </small>

        </h1>

    </div>


    <div class="card shadow-sm border-0">

        <div class="card-body">


            <div class="table-responsive">


                <table
                    class="table table-bordered table-hover datatable"
                    width="100%"
                    cellspacing="0">


                    <thead>

                        <tr>

                            <th>No</th>

                            <th>NIP/NISN</th>

                            <th>Nama</th>

                            <th>Kelas/Jabatan</th>

                            <th>Tanggal</th>

                            <th>Keperluan</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>


                        @forelse ($kunjungan as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <td>
                                    {{ $item->pengunjung->nisn_nip ?? '-' }}
                                </td>


                                <td>
                                    {{ $item->pengunjung->nama ?? '-' }}
                                </td>


                                <td>
                                    {{ $item->pengunjung->kelas_jabatan ?? '-' }}
                                </td>


                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('M d, Y') }}
                                </td>


                                <td>
                                    {{ $item->keperluan ?? '-' }}
                                </td>


                                <td>

                                    <div class="d-flex justify-content-center align-items-center">

                                        <a
                                            href="{{ route('admin.kunjungan.show', encrypt($item->id_kunjungan)) }}"
                                            class="btn btn-link btn-aksi p-0 mx-2"
                                            title="Detail">

                                            <i class="fas fa-search"></i>

                                        </a>


                                        <button
                                            type="button"
                                            class="btn btn-link btn-aksi p-0 mx-2"
                                            title="Hapus"
                                            onclick="handleDestroy('{{ route('admin.kunjungan.destroy', $item->id_kunjungan) }}')">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-4">

                                    <i
                                        class="fas fa-info-circle text-muted mb-2 d-block"
                                        style="font-size: 24px;">
                                    </i>

                                    <span class="text-muted">

                                        Belum ada data kunjungan hari ini

                                    </span>

                                </td>

                            </tr>

                        @endforelse


                    </tbody>

                </table>


            </div>


        </div>

    </div>


</div>


<form
    id="form-destroy"
    method="POST"
    style="display: none;">

    @csrf

    @method('DELETE')

</form>


@endsection



@push('styles')


<link
    rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">


<style>


    h1 {
        font-size: 24px;
    }


    h1 small {
        font-weight: 400;
    }


    .datatable thead th {

        background-color: #e1b9ca !important;

        color: #000000 !important;

        font-weight: 600;

        text-align: center;

        vertical-align: middle;

    }


    .datatable tbody td {

        vertical-align: middle;

        font-size: 13px;

        color: #000000 !important;

        background-color: #ffffff !important;

    }


    /* =========================
       BARIS TABEL
    ========================= */

    .datatable tbody tr {

        cursor: pointer !important;

    }


    /* SAAT MOUSE DIARAHKAN */

    .datatable tbody tr:hover > td {

        background-color: #d3d3d3 !important;

        color: #000000 !important;

    }


    /* SAAT BARIS DIKLIK */

    .datatable tbody tr.selected > td {

        background-color: #d3d3d3 !important;

        color: #000000 !important;

    }


    /* =========================
       NOMOR DAN AKSI
    ========================= */

    .datatable th:first-child,
    .datatable td:first-child {

        text-align: center;

    }


    .datatable th:last-child,
    .datatable td:last-child {

        text-align: center;

    }


    .card {

        border-radius: 8px;

    }


    /* =========================
       SEARCH
    ========================= */

    .dataTables_filter {

        position: relative;

    }


    .dataTables_filter label {

        position: relative;

    }


    .dataTables_filter input {

        border: 2px solid #777 !important;

        border-radius: 25px !important;

        padding: 7px 45px 7px 20px !important;

        margin-left: 0 !important;

        width: 280px !important;

        height: 55px !important;

        font-size: 16px !important;

        outline: none !important;

        box-shadow: none !important;

    }


    .dataTables_filter input:focus {

        outline: none !important;

        box-shadow: none !important;

        border-color: #777 !important;

    }


    .dataTables_filter label::after {

        content: "\f002";

        font-family: "Font Awesome 5 Free";

        font-weight: 900;

        position: absolute;

        right: 16px;

        top: 50%;

        transform: translateY(-50%);

        color: #666;

        font-size: 22px;

        pointer-events: none;

    }


    /* =========================
       PAGINATION
    ========================= */

    .page-item.active .page-link {

        background-color: #e479a5;

        border-color: #e479a5;

        color: #000;

    }


    .page-link {

        color: #000;

    }


    /* =========================
       ICON AKSI
    ========================= */

    .datatable tbody td .fas {

        color: #000000 !important;

    }


    .btn-aksi {

        color: #000000 !important;

        outline: none !important;

        box-shadow: none !important;

        border: none !important;

        background-color: transparent !important;

        text-decoration: none !important;

        cursor: pointer;

        -webkit-tap-highlight-color: transparent;

    }


    .btn-aksi:hover {

        color: #555555 !important;

        background-color: transparent !important;

        text-decoration: none !important;

    }


    .btn-aksi:focus,
    .btn-aksi:active,
    .btn-aksi:focus-visible {

        outline: none !important;

        box-shadow: none !important;

        border: none !important;

        background-color: transparent !important;

        text-decoration: none !important;

    }


    .btn-aksi:visited {

        color: #000000 !important;

    }


    .btn-link {

        background-color: transparent !important;

    }


    .btn-link:focus,
    .btn-link:active {

        outline: none !important;

        box-shadow: none !important;

        background-color: transparent !important;

    }


</style>


@endpush



@push('scripts')


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>


<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


    $(document).ready(function () {


        let table = $('.datatable').DataTable({

            ordering: false,

            language: {

                search: "",

                searchPlaceholder: "Cari NIP/NISN, Nama...",

                lengthMenu: "Tampilkan _MENU_ data",

                zeroRecords: "Data tidak ditemukan",

                info: "Showing _START_ to _END_ of _TOTAL_ entries",

                infoEmpty: "Tidak ada data",

                paginate: {

                    previous: "<",

                    next: ">"

                }

            }

        });


        $('.dataTables_filter input').on('input', function () {

            table
                .search($(this).val())
                .draw();

        });


        /* =========================
           KLIK BARIS
        ========================= */

        $('.datatable tbody').on('click', 'tr', function (event) {


            /* Jangan pilih baris saat klik tombol aksi */

            if ($(event.target).closest('.btn-aksi').length) {

                return;

            }


            $('.datatable tbody tr').removeClass('selected');


            $(this).addClass('selected');


        });

    });



    function handleDestroy(url) {


        Swal.fire({

            title: 'Hapus Data?',

            text: 'Data kunjungan yang dihapus tidak dapat dikembalikan!',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#bd7894',

            cancelButtonColor: '#777777',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result) => {


            if (result.isConfirmed) {


                const form = document.getElementById('form-destroy');


                form.action = url;


                form.submit();

            }

        });

    }


</script>



@if (Session::has('success'))


<script>

    Swal.fire({

        title: 'Berhasil!',

        text: "{{ Session::get('success') }}",

        icon: 'success',

        timer: 2000,

        showConfirmButton: false

    });

</script>


@endif



@endpush