<div class="container-fluid py-4">

    <div class="card shadow-sm">

        <!-- Header -->
        <div class="card-header text-center">
            <h4 class="mb-0">Tambah Buku Baru</h4>
        </div>

        <div class="card-body">

            <!-- Tombol Kembali -->
            <div class="d-flex justify-content-end mb-4">
                <a href="<?= base_url('petugas/buku'); ?>"
                   class="btn btn-sm btn-light border border-dark">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Form -->
            <form method="post"
                  action="<?= base_url('petugas/buku_tambah_aksi'); ?>">

                <div class="row">

                    <!-- ID Kategori -->
                    <div class="col-md-6 mb-3">
                    <label for="id_kategori" class="form-label fw-bold">
                        Kategori Buku
                    </label>

                    <select class="form-select" name="id_kategori" id="id_kategori" required>

                    <option value="">- Pilih Kategori -</option>

                    <?php foreach ($kategori as $k) { ?>

                     <option value="<?= $k->ID; ?>">
                    <?= $k->NAMA_KATEGORI; ?>
                        </option>

                    <?php } ?>

                    </select>
                    </div>

                    <!-- Kode Buku -->
                    <div class="col-md-6 mb-3">
                        <label for="kode_buku" class="form-label fw-bold">
                            Kode Buku
                        </label>

                        <input type="text"
                               class="form-control"
                               id="kode_buku"
                               name="kode_buku"
                               placeholder="Masukkan kode buku"
                               required>
                    </div>

                    <!-- Judul -->
                    <div class="col-md-12 mb-3">
                        <label for="judul" class="form-label fw-bold">
                            Judul Buku
                        </label>

                        <input type="text"
                               class="form-control"
                               id="judul"
                               name="judul"
                               placeholder="Masukkan judul buku"
                               required>
                    </div>

                    <!-- Pengarang -->
                    <div class="col-md-6 mb-3">
                        <label for="pengarang" class="form-label fw-bold">
                            Pengarang
                        </label>

                        <input type="text"
                               class="form-control"
                               id="pengarang"
                               name="pengarang"
                               placeholder="Masukkan nama pengarang"
                               required>
                    </div>

                    <!-- Penerbit -->
                    <div class="col-md-6 mb-3">
                        <label for="penerbit" class="form-label fw-bold">
                            Penerbit
                        </label>

                        <input type="text"
                               class="form-control"
                               id="penerbit"
                               name="penerbit"
                               placeholder="Masukkan nama penerbit"
                               required>
                    </div>

                    <!-- Tahun Terbit -->
                    <div class="col-md-6 mb-3">
                        <label for="tahun_terbit" class="form-label fw-bold">
                            Tahun Terbit
                        </label>

                        <select class="form-select"
                                id="tahun_terbit"
                                name="tahun_terbit"
                                required>

                            <option value="">- Pilih Tahun -</option>

                            <?php
                            for ($tahun = date('Y'); $tahun >= 1990; $tahun--) {
                            ?>
                                <option value="<?= $tahun; ?>">
                                    <?= $tahun; ?>
                                </option>
                            <?php
                            }
                            ?>

                        </select>
                    </div>

                    <!-- Stok -->
                    <div class="col-md-6 mb-3">
                        <label for="stok" class="form-label fw-bold">
                            Stok
                        </label>

                        <input type="number"
                               class="form-control"
                               id="stok"
                               name="stok"
                               min="0"
                               placeholder="Masukkan jumlah stok"
                               required>
                    </div>

                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan Buku
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>