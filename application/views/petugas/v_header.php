<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Petugas</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet"
          href="<?php echo base_url('asset/DataTables/datatables.css'); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- jQuery -->
    <script src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>

    <!-- DataTables -->
    <script src="<?php echo base_url('asset/DataTables/datatables.js'); ?>"></script>

    <!-- Bootstrap 5 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand fw-bold"
           href="<?= base_url('petugas'); ?>">
            SI Perpustakaan
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarText"
                aria-controls="navbarText"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarText">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= base_url('petugas'); ?>">
                        <i class="fa fa-home"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= base_url('petugas/anggota'); ?>">
                        <i class="fa fa-users"></i> Anggota
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= base_url('petugas/buku'); ?>">
                        <i class="fa fa-book"></i> Buku
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= base_url('petugas/peminjaman'); ?>">
                        <i class="fa fa-file-lines"></i> Peminjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= base_url('petugas/peminjaman_laporan'); ?>">
                        <i class="fa fa-file-lines"></i> Laporan Peminjaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= base_url('petugas/ganti_password'); ?>">
                        <i class="fa fa-lock"></i> Ganti Password
                    </a>
                </li>

            </ul>

            <span class="navbar-text text-white me-3">

                Halo,
                <strong>
                    <?= $this->session->userdata('USERNAME'); ?>
                </strong>
                (petugas)

            </span>

            <a href="<?= base_url('petugas/logout'); ?>"
               class="btn btn-outline-light">

                <i class="fa fa-power-off"></i> KELUAR

            </a>

        </div>

    </div>

</nav>