<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kunjungan Perpustakaan</title>


    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;

            background-color: #caa9b7;

            display: flex;
            justify-content: center;
            align-items: center;
        }


        .kunjungan-container {
            width: 100%;
            min-height: 100vh;

            background: #caa9b7;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 35px;
        }


        .title {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 28px;

            margin-bottom: 20px;
        }


        .title h1 {
            font-size: 30px;
            font-weight: bold;

            letter-spacing: 1px;

            color: #202124;
        }


        .title i {
            font-size: 60px;

            color: #1d344b;
        }


        .form-box {
            width: 560px;

            background: #e5e1d4;

            padding: 22px 65px;

            border-radius: 20px;
        }


        .form-group {
            margin-bottom: 10px;
        }


        .form-group label {
            display: block;

            font-size: 20px;
            font-weight: bold;

            color: #25272b;

            margin-bottom: 5px;
        }


        .input-wrapper {
            position: relative;

            width: 100%;
        }


        .input-wrapper i {
            position: absolute;

            left: 16px;
            top: 50%;

            transform: translateY(-50%);

            color: #d28ca8;

            font-size: 20px;
        }


        .form-group input {
            width: 100%;
            height: 42px;

            border: 1.5px solid #333;
            border-radius: 12px;

            background: #e4e2d8;

            padding-left: 52px;
            padding-right: 15px;

            font-size: 14px;
            font-weight: bold;

            color: #25272b;

            outline: none;

            -webkit-appearance: none;
            appearance: none;
        }


        .form-group input::placeholder {
            color: #858990;

            opacity: 1;
        }


        .form-group input:-webkit-autofill,
        .form-group input:-webkit-autofill:hover,
        .form-group input:-webkit-autofill:focus,
        .form-group input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #e4e2d8 inset !important;

            -webkit-text-fill-color: #25272b !important;

            caret-color: #25272b;

            transition: background-color 9999s ease-out 0s;
        }


        .form-group input:focus {
            border-color: #c7839e;

            background: #e4e2d8;
        }


        .btn-submit {
            width: 100%;
            height: 48px;

            border: none;

            border-radius: 15px;

            background: #bd7894;

            color: #202124;

            font-size: 24px;
            font-weight: bold;

            letter-spacing: 1px;

            cursor: pointer;

            margin-top: 12px;

            transition: 0.2s;
        }


        .btn-submit:hover {
            background: #aa6682;

            transform: scale(1.01);
        }


        @media (max-width: 600px) {

            .kunjungan-container {
                padding: 20px 15px;
            }


            .title {
                gap: 12px;

                margin-bottom: 20px;
            }


            .title h1 {
                font-size: 20px;
            }


            .title i {
                font-size: 40px;
            }


            .form-box {
                width: 100%;

                padding: 20px;

                border-radius: 18px;
            }

        }

    </style>

</head>


<body>


    <div class="kunjungan-container">


        {{-- JUDUL --}}

        <div class="title">

            <h1>
                Kunjungan
            </h1>


            <i class="fa-solid fa-book-open"></i>


            <h1>
                Perpustakaan
            </h1>

        </div>


        {{-- FORM KUNJUNGAN --}}

        <div class="form-box">


            <form action="{{ route('kunjungan.store') }}" method="POST">

                @csrf


                {{-- NIP / NISN --}}

                <div class="form-group">

                    <label>
                        NISN/NIP
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-regular fa-id-card"></i>


                        <input
                            type="text"
                            name="nisn_nip"
                            placeholder="Masukan NIP/NISN"
                            autocomplete="off"
                            required>

                    </div>

                </div>


                {{-- NAMA LENGKAP --}}

                <div class="form-group">

                    <label>
                        Nama Lengkap
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-solid fa-user"></i>


                        <input
                            type="text"
                            name="nama"
                            placeholder="Masukan Nama Lengkap"
                            autocomplete="off"
                            required>

                    </div>

                </div>


                {{-- KELAS / JABATAN --}}

                <div class="form-group">

                    <label>
                        Kelas/Jabatan
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-solid fa-school"></i>


                        <input
                            type="text"
                            name="kelas_jabatan"
                            placeholder="Masukan Kelas/Jabatan"
                            autocomplete="off"
                            required>

                    </div>

                </div>


                {{-- TANGGAL KUNJUNGAN --}}

                <div class="form-group">

                    <label>
                        Tanggal Kunjungan
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-regular fa-calendar"></i>


                        <input
                            type="date"
                            name="tanggal_kunjungan"
                            required>

                    </div>

                </div>


                {{-- KEPERLUAN --}}

                <div class="form-group">

                    <label>
                        Keperluan
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-regular fa-clipboard"></i>


                        <input
                            type="text"
                            name="keperluan"
                            placeholder="Masukan Keperluan Kunjungan"
                            autocomplete="off"
                            required>

                    </div>

                </div>


                {{-- BUTTON --}}

                <button
                    type="submit"
                    class="btn-submit">

                    Submit

                </button>


            </form>

        </div>


    </div>


</body>

</html>