<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kartu Anggota Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            background: #f1f5f9;
            font-family: Arial, Helvetica, sans-serif;
        }

        .card-wrapper {
            width: 500px;
            margin: 0 auto;
        }

        .card {
            width: 500px;
            min-height: 290px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        /* Header kartu */
        .card-header {
            background: #212529;
            color: white;
            padding: 20px 25px;
            text-align: center;
        }

        .card-header h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .card-header p {
            margin: 6px 0 0;
            font-size: 12px;
            color: #d1d5db;
        }

        /* Body */
        .card-body {
            padding: 25px;
        }

        .card-content {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        /* Icon anggota */
        .profile {
            width: 90px;
            height: 90px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #e9ecef;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 42px;
            color: #495057;
        }

        /* Data */
        .data {
            flex: 1;
        }

        .data-row {
            display: flex;
            margin-bottom: 9px;
            font-size: 14px;
        }

        .label {
            width: 85px;
            font-weight: bold;
            color: #495057;
        }

        .separator {
            width: 15px;
        }

        .value {
            flex: 1;
            color: #212529;
        }

        /* Footer */
        .card-footer {
            border-top: 1px solid #e5e7eb;
            padding: 12px 25px;
            text-align: right;
            font-size: 11px;
            color: #6b7280;
        }

        /* Tombol */
        .print-button {
            display: block;
            width: 500px;
            margin: 20px auto 0;

            padding: 10px 20px;

            border: none;
            border-radius: 7px;

            background: #0d6efd;
            color: white;

            font-size: 14px;
            cursor: pointer;
        }

        .print-button:hover {
            background: #0b5ed7;
        }


        /* =========================
           PRINT
        ========================= */

        @media print {

            @page {
                size: auto;
                margin: 10mm;
            }

            body {
                padding: 0;
                background: white;
            }

            .card-wrapper {
                margin: 0;
            }

            .card {
                box-shadow: none;
                border: 1px solid #000;
            }

            .print-button {
                display: none;
            }
        }
    </style>

</head>

<body>

    <?php foreach ($anggota as $a) : ?>

        <div class="card-wrapper">

            <div class="card">

                <!-- HEADER -->
                <div class="card-header">

                    <h2>
                        KARTU ANGGOTA PERPUSTAKAAN
                    </h2>

                    <p>
                        SISTEM INFORMASI PERPUSTAKAAN
                    </p>

                </div>


                <!-- BODY -->
                <div class="card-body">

                    <div class="card-content">

                        <!-- FOTO / ICON -->
                        <div class="profile">
                            👤
                        </div>


                        <!-- DATA ANGGOTA -->
                        <div class="data">

                            <div class="data-row">

                                <div class="label">
                                    Nomor
                                </div>

                                <div class="separator">
                                    :
                                </div>

                                <div class="value">
                                    <strong>
                                        <?= 10000 + $a->ID; ?>
                                    </strong>
                                </div>

                            </div>


                            <div class="data-row">

                                <div class="label">
                                    Nama
                                </div>

                                <div class="separator">
                                    :
                                </div>

                                <div class="value">
                                    <?= htmlspecialchars($a->NAMA); ?>
                                </div>

                            </div>


                            <div class="data-row">

                                <div class="label">
                                    NIS
                                </div>

                                <div class="separator">
                                    :
                                </div>

                                <div class="value">
                                    <?= htmlspecialchars($a->NIS); ?>
                                </div>

                            </div>


                            <div class="data-row">

                                <div class="label">
                                    Kelas
                                </div>

                                <div class="separator">
                                    :
                                </div>

                                <div class="value">
                                    <?= htmlspecialchars($a->KELAS); ?>
                                </div>

                            </div>


                            <div class="data-row">

                                <div class="label">
                                    Alamat
                                </div>

                                <div class="separator">
                                    :
                                </div>

                                <div class="value">
                                    <?= htmlspecialchars($a->ALAMAT); ?>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- FOOTER -->
                <div class="card-footer">

                    Kartu ini merupakan tanda keanggotaan perpustakaan.

                </div>

            </div>


            <!-- BUTTON -->
            <button
                class="print-button"
                onclick="window.print()">

                🖨️ Cetak Kartu

            </button>

        </div>

    <?php endforeach; ?>


</body>

</html>