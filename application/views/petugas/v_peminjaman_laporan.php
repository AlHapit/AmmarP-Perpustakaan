<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <!-- Header -->
        <div class="card-header bg-white text-center py-3">
            <h4 class="mb-1 fw-bold">
                Laporan Peminjaman Buku
            </h4>

            <small class="text-muted">
                Laporan transaksi peminjaman perpustakaan
            </small>
        </div>

        <div class="card-body">

            <!-- Filter -->
            <div class="row mb-4">

                <div class="col-md-5">

                    <div class="card border">

                        <div class="card-header text-center">
                            <strong>
                                Filter Berdasarkan Tanggal
                            </strong>
                        </div>

                        <div class="card-body">

                            <form method="get"
                                  action="<?= base_url('petugas/peminjaman_laporan'); ?>">

                                <div class="mb-3">

                                    <label class="form-label fw-bold">
                                        Tanggal Mulai Pinjam
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        name="tanggal_mulai"
                                        value="<?= htmlspecialchars($this->input->get('tanggal_mulai') ?? ''); ?>"
                                        required
                                    >

                                </div>

                                <div class="mb-3">

                                    <label class="form-label fw-bold">
                                        Tanggal Pinjam Sampai
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        name="tanggal_sampai"
                                        value="<?= htmlspecialchars($this->input->get('tanggal_sampai') ?? ''); ?>"
                                        required
                                    >

                                </div>

                                <button type="submit"
                                        class="btn btn-primary">

                                    <i class="fa fa-filter me-1"></i>
                                    Filter

                                </button>

                                <a href="<?= base_url('petugas/peminjaman_laporan'); ?>"
                                   class="btn btn-secondary">

                                    <i class="fa fa-refresh me-1"></i>
                                    Reset

                                </a>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Tombol Cetak -->
            <?php if (
                $this->input->get('tanggal_mulai') &&
                $this->input->get('tanggal_sampai')
            ) : ?>

                <div class="mb-3">

                    <a
                        href="<?= base_url('petugas/peminjaman_cetak?tanggal_mulai=' . urlencode($this->input->get('tanggal_mulai')) . '&tanggal_sampai=' . urlencode($this->input->get('tanggal_sampai'))); ?>"
                        target="_blank"
                        class="btn btn-primary"
                    >

                        <i class="fa fa-print me-1"></i>
                        Cetak Laporan

                    </a>

                </div>

            <?php endif; ?>


            <!-- Tabel -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="5%" class="text-center">
                                No
                            </th>

                            <th width="25%">
                                Daftar Buku
                            </th>

                            <th width="20%">
                                Peminjam
                            </th>

                            <th width="15%">
                                Tgl Pinjam
                            </th>

                            <th width="15%">
                                Tgl Kembali
                            </th>

                            <th width="15%" class="text-center">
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


                                    <!-- Buku -->
                                    <td>

                                        <?php
                                        $daftar_buku = explode(', ', $p->DAFTAR_BUKU);
                                        ?>

                                        <?php foreach ($daftar_buku as $buku) : ?>

                                            <span class="badge bg-light text-dark border mb-1">

                                                <i class="fa fa-book me-1"></i>

                                                <?= htmlspecialchars($buku); ?>

                                            </span>

                                        <?php endforeach; ?>

                                    </td>


                                    <!-- Peminjam -->
                                    <td>

                                        <strong>
                                            <?= htmlspecialchars($p->NAMA_ANGGOTA); ?>
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            NIS:
                                            <?= htmlspecialchars($p->NIS); ?>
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

                                            <span class="text-muted">
                                                -
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- Status -->
                                    <td class="text-center">

                                        <?php if ($p->STATUS == 'Dikembalikan') : ?>

                                            <span class="badge bg-success">

                                                <i class="fa fa-check me-1"></i>

                                                Dikembalikan

                                            </span>

                                        <?php elseif ($p->STATUS == 'Dipinjam') : ?>

                                            <span class="badge bg-warning text-dark">

                                                <i class="fa fa-book me-1"></i>

                                                Dipinjam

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

                                <td colspan="6"
                                    class="text-center py-5">

                                    <i class="fa fa-book fa-2x text-muted mb-3"></i>

                                    <p class="mb-0 text-muted">
                                        Tidak ada data peminjaman.
                                    </p>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>