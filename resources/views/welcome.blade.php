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

        .page {
            width: 780px;
            min-height: 550px;
            background: #ddb3c5;
            padding: 25px 30px 35px;
        }

        /* ================= HEADER ================= */

        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 35px;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 25px;
            font-weight: 700;
            color: #000;
        }

        .book-icon {
            width: 70px;
            height: 70px;
        }

        /* ================= FORM CARD ================= */

        .form-card {
            width: 420px;
            background: #eeecdf;
            margin: 0 auto;
            padding: 15px 55px 13px;
        }

        .form-group {
            margin-bottom: 7px;
        }

        .form-group label {
            display: block;
            font-size: 20px;
            font-weight: bold;
            color: #111;
            margin-bottom: 3px;
        }

        /* ================= INPUT ================= */

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-wrapper input,
        .input-wrapper textarea {
            width: 100%;
            height: 36px;
            border: 1.5px solid #222;
            border-radius: 7px;
            background: #eeecdf;
            padding: 7px 10px 7px 50px;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            outline: none;
        }

        .input-wrapper textarea {
            height: 36px;
            resize: none;
            padding-top: 9px;
        }

        .input-wrapper input::placeholder,
        .input-wrapper textarea::placeholder {
            color: #aaa;
            font-weight: 600;
        }

        .input-wrapper input:focus,
        .input-wrapper textarea:focus {
            border-color: #d17da2;
            box-shadow: 0 0 0 2px rgba(209, 125, 162, 0.15);
        }

        /* ================= ICON ================= */

        .icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 25px;
            height: 25px;
            color: #d47da4;
            pointer-events: none;
        }

        /* ================= BUTTON ================= */

        .submit-btn {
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
            transition: 0.2s;
        }

        .submit-btn:hover {
            background: #c36f94;
        }

        .submit-btn:active {
            transform: scale(0.98);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 600px) {

            body {
                align-items: flex-start;
                padding: 20px 10px;
            }

            .page {
                width: 100%;
                min-height: auto;
                padding: 25px 15px 30px;
            }

            .header {
                gap: 15px;
            }

            .header h1 {
                font-size: 20px;
            }

            .book-icon {
                width: 55px;
                height: 55px;
            }

            .form-card {
                width: 100%;
                max-width: 420px;
                padding: 15px 30px;
            }

            .form-group label {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- HEADER -->
    <div class="header">

        <h1>Kunjungan</h1>

        <!-- Icon buku -->
        <svg class="book-icon"
             viewBox="0 0 100 100"
             xmlns="http://www.w3.org/2000/svg">

            <path
                d="M12 20
                   C28 14 42 17 50 23
                   V82
                   C39 75 26 73 12 78
                   Z"
                fill="#ffffff"
                stroke="#12395a"
                stroke-width="4"
                stroke-linejoin="round"/>

            <path
                d="M88 20
                   C72 14 58 17 50 23
                   V82
                   C61 75 74 73 88 78
                   Z"
                fill="#ffffff"
                stroke="#12395a"
                stroke-width="4"
                stroke-linejoin="round"/>

            <line x1="50" y1="23" x2="50" y2="82"
                  stroke="#12395a"
                  stroke-width="4"/>

            <line x1="21" y1="30" x2="43" y2="34"
                  stroke="#12395a"
                  stroke-width="2"/>

            <line x1="21" y1="40" x2="43" y2="44"
                  stroke="#12395a"
                  stroke-width="2"/>

            <line x1="21" y1="50" x2="43" y2="54"
                  stroke="#12395a"
                  stroke-width="2"/>

            <line x1="57" y1="34" x2="79" y2="30"
                  stroke="#12395a"
                  stroke-width="2"/>

            <line x1="57" y1="44" x2="79" y2="40"
                  stroke="#12395a"
                  stroke-width="2"/>

            <line x1="57" y1="54" x2="79" y2="50"
                  stroke="#12395a"
                  stroke-width="2"/>
        </svg>

        <h1>Perpustakaan</h1>

    </div>


    <!-- FORM -->
    <div class="form-card">

        <form action="#" method="POST">

            @csrf

            <!-- NIP/NISN -->
            <div class="form-group">
                <label for="nip_nisn">NIP/NISN</label>

                <div class="input-wrapper">

                    <svg class="icon"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="3" y="5" width="18" height="14"
                              rx="2"/>

                        <circle cx="8" cy="11" r="2"/>

                        <path d="M5.5 16
                                 C6.5 14
                                 9.5 14
                                 10.5 16"/>

                        <line x1="13" y1="9" x2="18" y2="9"/>
                        <line x1="13" y1="12" x2="18" y2="12"/>
                        <line x1="13" y1="15" x2="16" y2="15"/>

                    </svg>

                    <input
                        type="text"
                        id="nip_nisn"
                        name="nip_nisn"
                        placeholder="Masukkan NIP/NISN"
                        required>
                </div>
            </div>


            <!-- NAMA -->
            <div class="form-group">

                <label for="nama">Nama Lengkap</label>

                <div class="input-wrapper">

                    <svg class="icon"
                         viewBox="0 0 24 24"
                         fill="currentColor">

                        <circle cx="12" cy="8" r="4"/>

                        <path d="M4 21
                                 C4 16
                                 7.5 13
                                 12 13
                                 C16.5 13
                                 20 16
                                 20 21
                                 Z"/>

                    </svg>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan Nama Lengkap"
                        required>

                </div>
            </div>


            <!-- KELAS/JABATAN -->
            <div class="form-group">

                <label for="kelas_jabatan">Kelas/Jabatan</label>

                <div class="input-wrapper">

                    <svg class="icon"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path d="M3 21h18"/>
                        <path d="M5 21V9l7-5 7 5v12"/>

                        <path d="M8 12h2"/>
                        <path d="M14 12h2"/>
                        <path d="M8 16h2"/>
                        <path d="M14 16h2"/>

                        <path d="M10 21v-4h4v4"/>

                    </svg>

                    <input
                        type="text"
                        id="kelas_jabatan"
                        name="kelas_jabatan"
                        placeholder="Masukkan Kelas/Jabatan"
                        required>

                </div>
            </div>


            <!-- TANGGAL -->
            <div class="form-group">

                <label for="tanggal">Tanggal Kunjungan</label>

                <div class="input-wrapper">

                    <svg class="icon"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="3" y="5" width="18" height="16"
                              rx="2"/>

                        <line x1="3" y1="10" x2="21" y2="10"/>

                        <line x1="8" y1="3" x2="8" y2="7"/>
                        <line x1="16" y1="3" x2="16" y2="7"/>

                        <circle cx="8" cy="14" r="1"/>
                        <circle cx="12" cy="14" r="1"/>
                        <circle cx="16" cy="14" r="1"/>

                        <circle cx="8" cy="18" r="1"/>
                        <circle cx="12" cy="18" r="1"/>
                        <circle cx="16" cy="18" r="1"/>

                    </svg>

                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        required>

                </div>
            </div>


            <!-- KEPERLUAN -->
            <div class="form-group">

                <label for="keperluan">Keperluan</label>

                <div class="input-wrapper">

                    <svg class="icon"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path d="M6 3h9l3 3v15H6z"/>

                        <path d="M15 3v4h4"/>

                        <line x1="9" y1="11" x2="16" y2="11"/>
                        <line x1="9" y1="14" x2="16" y2="14"/>
                        <line x1="9" y1="17" x2="14" y2="17"/>

                    </svg>

                    <input
                        type="text"
                        id="keperluan"
                        name="keperluan"
                        placeholder="Masukkan Keperluan Kunjungan"
                        required>

                </div>
            </div>


            <!-- SUBMIT -->
            <button type="submit" class="submit-btn">
                Submit
            </button>

        </form>

    </div>

</div>

</body>
</html>