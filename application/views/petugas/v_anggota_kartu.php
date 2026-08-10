<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Kartu Anggota</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .kartu {
            width: 500px;
            border: 2px solid #212529;
            border-radius: 15px;
            margin: 50px auto;
            padding: 25px;
            background: white;
        }

        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h4 {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .judul p {
            margin: 0;
            color: #6c757d;
        }

        .data {
            font-size: 16px;
        }

        .data td {
            padding: 7px;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 100px;
        }

        @media print {
            body {
                background: white;
            }

            .kartu {
                margin: 0;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body>

    <?php foreach ($anggota as $a) { ?>

        <div class="kartu shadow-sm">

            <div class="judul">
                <h4>📚 KARTU ANGGOTA PERPUSTAKAAN</h4>
                <p>SI Perpustakaan</p>
            </div>

            <hr>

            <table class="data w-100">

                <tr>
                    <td class="label">Nomor</td>
                    <td>:</td>
                    <td><?= $a->ID; ?></td>
                </tr>

                <tr>
                    <td class="label">NIS</td>
                    <td>:</td>
                    <td><?= $a->NIS; ?></td>
                </tr>

                <tr>
                    <td class="label">Nama</td>
                    <td>:</td>
                    <td><?= $a->NAMA; ?></td>
                </tr>

                <tr>
                    <td class="label">Kelas</td>
                    <td>:</td>
                    <td><?= $a->KELAS; ?></td>
                </tr>

                <tr>
                    <td class="label">Jenis Kelamin</td>
                    <td>:</td>
                    <td><?= $a->JENIS_KELAMIN; ?></td>
                </tr>

                <tr>
                    <td class="label">Alamat</td>
                    <td>:</td>
                    <td><?= $a->ALAMAT; ?></td>
                </tr>

                <tr>
                    <td class="label">No HP</td>
                    <td>:</td>
                    <td><?= $a->NO_HP; ?></td>
                </tr>

            </table>

        </div>

    <?php } ?>

    <script>
        window.print();
    </script>

</body>

</html>