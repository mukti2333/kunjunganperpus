<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kunjungan Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: #eeeeee;
            font-family: Arial, Helvetica, sans-serif;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 780px;
            min-height: 550px;

            background: #ddb3c5;

            padding: 22px 30px 33px;
        }

        /* HEADER */

        .header {
            display: flex;
            justify-content: center;
            align-items: center;

            gap: 35px;

            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 26px;
            font-weight: bold;
            color: #000;
        }

        .book {
            font-size: 65px;
            line-height: 1;
        }

        /* FORM */

        .form-box {
            width: 420px;

            margin: auto;

            background: #eeecdf;

            padding: 15px 55px 13px;
        }

        .form-group {
            margin-bottom: 7px;
        }

        label {
            display: block;

            font-size: 20px;
            font-weight: bold;

            margin-bottom: 3px;

            color: #111;
        }

        input {
            width: 100%;
            height: 36px;

            border: 1.5px solid #222;
            border-radius: 7px;

            background: #eeecdf;

            padding: 7px 10px;

            font-size: 13px;

            outline: none;
        }

        input::placeholder {
            color: #aaa;
            font-weight: 600;
        }

        input:focus {
            border-color: #cf7da1;
        }

        /* BUTTON */

        .submit {
            width: 100%;
            height: 43px;

            margin-top: 11px;

            border: none;
            border-radius: 11px;

            background: #cf7da1;

            color: #000;

            font-size: 24px;
            font-weight: bold;

            cursor: pointer;
        }

        .submit:hover {
            background: #c36f94;
        }

        /* ERROR */

        .error {
            color: red;
            font-size: 12px;
            margin-top: 3px;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {

            body {
                padding: 15px;
            }

            .container {
                width: 100%;
                min-height: auto;
            }

            .form-box {
                width: 100%;
                padding: 15px 30px;
            }

            .header {
                gap: 12px;
            }

            .header h1 {
                font-size: 20px;
            }

            .book {
                font-size: 45px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- JUDUL -->

    <div class="header">

        <h1>Kunjungan</h1>

        <div class="book">
            📖
        </div>

        <h1>Perpustakaan</h1>

    </div>


    <!-- FORM -->

    <div class="form-box">

        <form action="{{ route('kunjungan.store') }}" method="POST">

            @csrf


            <!-- NIP/NISN -->

            <div class="form-group">

                <label for="nip_nisn">
                    NIP/NISN
                </label>

                <input
                    type="text"
                    id="nip_nisn"
                    name="nip_nisn"
                    value="{{ old('nip_nisn') }}"
                    placeholder="Masukkan NIP/NISN"
                    required
                >

                @error('nip_nisn')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- NAMA LENGKAP -->

            <div class="form-group">

                <label for="nama">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan Nama Lengkap"
                    required
                >

                @error('nama')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- KELAS/JABATAN -->

            <div class="form-group">

                <label for="kelas_jabatan">
                    Kelas/Jabatan
                </label>

                <input
                    type="text"
                    id="kelas_jabatan"
                    name="kelas_jabatan"
                    value="{{ old('kelas_jabatan') }}"
                    placeholder="Masukkan Kelas/Jabatan"
                    required
                >

                @error('kelas_jabatan')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- TANGGAL KUNJUNGAN -->

            <div class="form-group">

                <label for="tanggal">
                    Tanggal Kunjungan
                </label>

                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ old('tanggal') }}"
                    required
                >

                @error('tanggal')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- KEPERLUAN -->

            <div class="form-group">

                <label for="keperluan">
                    Keperluan
                </label>

                <input
                    type="text"
                    id="keperluan"
                    name="keperluan"
                    value="{{ old('keperluan') }}"
                    placeholder="Masukkan Keperluan Kunjungan"
                    required
                >

                @error('keperluan')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <!-- SUBMIT -->

            <button type="submit" class="submit">
                Submit
            </button>

        </form>

    </div>

</div>

</body>

</html>