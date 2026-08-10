<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <!-- Header -->
        <div class="card-header bg-white text-center py-3">
            <h4 class="mb-1 fw-bold">
                Data Buku
            </h4>

            <small class="text-muted">
                Daftar buku perpustakaan
            </small>
        </div>

        <!-- Body -->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="12%">Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th width="10%">Tahun Terbit</th>
                            <th width="10%" class="text-center">Stok</th>
                            <th width="12%" class="text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($buku)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($buku as $b) : ?>

                                <tr>

                                    <!-- No -->
                                    <td class="text-center">
                                        <?= $no++; ?>
                                    </td>

                                    <!-- Kode Buku -->
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($b->KODE_BUKU); ?>
                                        </span>
                                    </td>

                                    <!-- Judul -->
                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($b->JUDUL); ?>
                                        </strong>
                                    </td>

                                    <!-- Pengarang -->
                                    <td>
                                        <?= htmlspecialchars($b->PENGARANG); ?>
                                    </td>

                                    <!-- Penerbit -->
                                    <td>
                                        <?= htmlspecialchars($b->PENERBIT); ?>
                                    </td>

                                    <!-- Tahun -->
                                    <td>
                                        <?= htmlspecialchars($b->TAHUN_TERBIT); ?>
                                    </td>

                                    <!-- Stok -->
                                    <td class="text-center">

                                        <?php if ($b->STOK > 0) : ?>

                                            <span class="badge bg-success">
                                                <?= $b->STOK; ?> Buku
                                            </span>

                                        <?php else : ?>

                                            <span class="badge bg-danger">
                                                Kosong
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- Status -->
                                    <td class="text-center">

                                        <?php if ($b->STOK > 0) : ?>

                                            <span class="badge bg-success">
                                                <i class="fa fa-check me-1"></i>
                                                Tersedia
                                            </span>

                                        <?php else : ?>

                                            <span class="badge bg-warning text-dark">
                                                <i class="fa fa-book me-1"></i>
                                                Sedang Dipinjam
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
                                        Belum ada data buku.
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