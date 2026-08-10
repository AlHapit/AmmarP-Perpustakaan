<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">

        <!-- Header -->
        <div class="card-header bg-white text-center position-relative py-3">

    <h4 class="mb-1 fw-bold">
        Data Peminjaman Buku
    </h4>

    <small class="text-muted">
        Daftar transaksi peminjaman perpustakaan
    </small>

    <a href="<?= base_url('petugas/peminjaman_tambah'); ?>"
       class="btn btn-success position-absolute top-50 end-0 translate-middle-y me-3">
        <i class="fa fa-plus me-1"></i>
        Peminjaman Baru
    </a>

</div>

        <!-- Body -->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="12%">NIS</th>
                            <th width="18%">Nama Anggota</th>
                            <th>Daftar Buku</th>
                            <th width="12%">Tgl Pinjam</th>
                            <th width="12%">Tgl Kembali</th>
                            <th width="10%" class="text-center">Status</th>
                            <th width="15%" class="text-center">Opsi</th>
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
                                        <strong>
                                            <?= htmlspecialchars($p->NAMA_ANGGOTA); ?>
                                        </strong>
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

                                    <!-- Tanggal Pinjam -->
                                    <td>
                                        <?= date('d-m-Y', strtotime($p->TGL_PINJAM)); ?>
                                    </td>

                                    <!-- Tanggal Kembali -->
                                    <td>
                                        <?php if (!empty($p->TGL_KEMBALI)) : ?>

                                            <?= date('d-m-Y', strtotime($p->TGL_KEMBALI)); ?>

                                        <?php else : ?>

                                            <span class="text-muted">-</span>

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

                                    <!-- Opsi -->
                                    <td class="text-center">

                                        <?php if ($p->STATUS == 'Dipinjam') : ?>

                                            <a href="<?= base_url('petugas/peminjaman_selesai/' . $p->ID); ?>"
                                               class="btn btn-sm btn-success mb-1"
                                               onclick="return confirm('Tandai peminjaman ini sebagai selesai?');">
                                                <i class="fa fa-check"></i>
                                                Selesai
                                            </a>

                                            <a href="<?= base_url('petugas/peminjaman_batalkan/' . $p->ID); ?>"
                                               class="btn btn-sm btn-danger mb-1"
                                               onclick="return confirm('Yakin ingin membatalkan peminjaman ini?');">
                                                <i class="fa fa-times"></i>
                                                Batalkan
                                            </a>

                                        <?php else : ?>

                                            <span class="text-muted">
                                                -
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="fa fa-book fa-2x text-muted mb-3"></i>

                                    <p class="mb-0 text-muted">
                                        Belum ada data peminjaman.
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