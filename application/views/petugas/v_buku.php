<div class="container-fluid">

    <div class="card shadow-sm">

        <!-- Header -->
        <div class="card-header text-center">
            <h4 class="mb-0">Data Buku</h4>
        </div>

        <div class="card-body">

            <!-- Tombol Tambah -->
            <div class="d-flex justify-content-end mb-3">
                <a href="<?= base_url('petugas/buku_tambah'); ?>"
                   class="btn btn-success">
                    <i class="fa fa-plus"></i>
                    Buku Baru
                </a>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Stok</th>
                            <th width="15%">Opsi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        if (!empty($buku)) {

                            foreach ($buku as $b) {
                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <span class="badge text-bg-secondary">
                                    <?= $b->KODE_BUKU; ?>
                                </span>
                            </td>

                            <td>
                                <strong><?= $b->JUDUL; ?></strong>
                            </td>

                            <td><?= $b->PENGARANG; ?></td>

                            <td><?= $b->PENERBIT; ?></td>

                            <td><?= $b->TAHUN_TERBIT; ?></td>

                            <td>
                                <?php if ($b->STOK > 0) { ?>

                                    <span class="badge text-bg-success">
                                        <?= $b->STOK; ?> Buku
                                    </span>

                                <?php } else { ?>

                                    <span class="badge text-bg-danger">
                                        Kosong
                                    </span>

                                <?php } ?>
                            </td>

                            <td>

                                <a href="<?= base_url('petugas/buku_edit/' . $b->ID); ?>"
                                   class="btn btn-sm btn-warning">
                                    <i class="fa fa-wrench"></i>
                                    Edit
                                </a>

                                <a href="<?= base_url('petugas/buku_hapus/' . $b->ID); ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?');">
                                    <i class="fa fa-trash"></i>
                                    Hapus
                                </a>

                            </td>

                        </tr>

                        <?php
                            }

                        } else {
                        ?>

                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fa fa-book fa-2x mb-2"></i>
                                <br>
                                Belum ada data buku.
                            </td>
                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>