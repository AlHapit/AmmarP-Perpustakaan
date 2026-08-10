<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cetak Laporan Peminjaman Buku</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #fff;
            color: #000;
        }

        .laporan-header {
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        @media print {

            @page {
                size: A4 landscape;
                margin: 15mm;
            }

            body {
                font-size: 12px;
            }

            .no-print {
                display: none !important;
            }

            .table {
                border-color: #000 !important;
            }

            .table th,
            .table td {
                border-color: #000 !important;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid py-4">

    <!-- Header Laporan -->
    <div class="laporan-header text-center">

        <h3 class="fw-bold mb-1">
            LAPORAN PEMINJAMAN BUKU
        </h3>

        <p class="mb-0">
            Sistem Informasi Perpustakaan
        </p>

        <?php if (!empty($tanggal_mulai) && !empty($tanggal_sampai)) : ?>

            <small class="text-muted">
                Periode:
                <?= date('d-m-Y', strtotime($tanggal_mulai)); ?>
                s/d
                <?= date('d-m-Y', strtotime($tanggal_sampai)); ?>
            </small>

        <?php endif; ?>

    </div>


    <!-- Tombol -->
    <div class="d-flex justify-content-end mb-3 no-print">

        <button
            type="button"
            onclick="window.print()"
            class="btn btn-primary"
        >
            <i class="fa fa-print me-1"></i>
            Cetak
        </button>

    </div>


    <!-- Tabel -->
    <div class="table-responsive">

        <table class="table table-bordered">

            <thead class="table-dark">

                <tr>

                    <th width="5%" class="text-center">
                        No
                    </th>

                    <th width="12%">
                        NIS
                    </th>

                    <th width="20%">
                        Nama Anggota
                    </th>

                    <th>
                        Buku
                    </th>

                    <th width="12%">
                        Tgl Pinjam
                    </th>

                    <th width="12%">
                        Tgl Kembali
                    </th>

                    <th width="12%" class="text-center">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($peminjaman)) : ?>

                    <?php $no = 1; ?>

                    <?php foreach ($peminjaman as $p) : ?>

                        <tr>

                            <!-- No -->
                            <td class="text-center">
                                <?= $no++; ?>
                            </td>


                            <!-- NIS -->
                            <td>
                                <?= htmlspecialchars($p->NIS); ?>
                            </td>


                            <!-- Nama -->
                            <td>
                                <?= htmlspecialchars($p->NAMA_ANGGOTA); ?>
                            </td>


                            <!-- Buku -->
                            <td>

                                <div class="fw-semibold">
                                    <i class="fa fa-book me-1"></i>

                                    <?= htmlspecialchars($p->JUDUL); ?>

                                </div>

                                <small class="text-muted">
                                    Jumlah:
                                    <?= htmlspecialchars($p->JUMLAH); ?>
                                </small>

                            </td>


                            <!-- Tanggal Pinjam -->
                            <td>
                                <?= date(
                                    'd-m-Y',
                                    strtotime($p->TGL_PINJAM)
                                ); ?>
                            </td>


                            <!-- Tanggal Kembali -->
                            <td>

                                <?php if (!empty($p->TGL_KEMBALI)) : ?>

                                    <?= date(
                                        'd-m-Y',
                                        strtotime($p->TGL_KEMBALI)
                                    ); ?>

                                <?php else : ?>

                                    -

                                <?php endif; ?>

                            </td>


                            <!-- Status -->
                            <td class="text-center">

                                <?php if ($p->STATUS == 'Dipinjam') : ?>

                                    <span class="badge bg-warning text-dark">
                                        Dipinjam
                                    </span>

                                <?php elseif ($p->STATUS == 'Dikembalikan') : ?>

                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>

                                <?php else : ?>

                                    <span class="badge bg-secondary">
                                        Tidak Diketahui
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>

                        <td
                            colspan="7"
                            class="text-center py-4"
                        >

                            Tidak ada data peminjaman.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- Footer -->
    <div class="row mt-5">

        <div class="col-8"></div>

        <div class="col-4 text-center">

            <p class="mb-5">
                Petugas Perpustakaan
            </p>

            <strong>
                <?= $this->session->userdata('NAMA'); ?>
            </strong>

        </div>

    </div>

</div>


<script>
    // Otomatis membuka dialog print saat halaman dibuka
    window.onload = function () {
        window.print();
    };
</script>

</body>

</html>