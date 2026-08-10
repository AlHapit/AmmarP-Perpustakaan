<div class="container-fluid py-4">

    <div class="card shadow-sm">

        <div class="card-header text-center">
            <h4 class="mb-0">Edit Buku</h4>
        </div>

        <div class="card-body">

            <a href="<?= base_url('petugas/buku'); ?>"
               class="btn btn-sm btn-light border border-dark mb-4">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <?php foreach ($buku as $b) { ?>

            <form method="post"
                  action="<?= base_url('petugas/buku_update'); ?>">

                <!-- ID Buku -->
                <input type="hidden"
                       name="id"
                       value="<?= $b->ID; ?>">

                <!-- Kategori -->
                <div class="mb-3">
                    <label for="id_kategori" class="form-label fw-bold">
                        Kategori Buku
                    </label>

                    <select class="form-select"
                            name="id_kategori"
                            id="id_kategori"
                            required>

                        <option value="">- Pilih Kategori</option>

                        <?php foreach ($kategori as $k) { ?>

                            <option value="<?= $k->ID; ?>"
                                <?= ($k->ID == $b->ID_KATEGORI) ? 'selected' : ''; ?>>
                                <?= $k->NAMA_KATEGORI; ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>

                <!-- Kode Buku -->
                <div class="mb-3">
                    <label for="kode_buku" class="form-label fw-bold">
                        Kode Buku
                    </label>

                    <input type="text"
                           class="form-control"
                           id="kode_buku"
                           name="kode_buku"
                           placeholder="Masukkan kode buku"
                           value="<?= $b->KODE_BUKU; ?>"
                           required>
                </div>

                <!-- Judul Buku -->
                <div class="mb-3">
                    <label for="judul" class="form-label fw-bold">
                        Judul Buku
                    </label>

                    <input type="text"
                           class="form-control"
                           id="judul"
                           name="judul"
                           placeholder="Masukkan judul buku"
                           value="<?= $b->JUDUL; ?>"
                           required>
                </div>

                <!-- Pengarang -->
                <div class="mb-3">
                    <label for="pengarang" class="form-label fw-bold">
                        Pengarang Buku
                    </label>

                    <input type="text"
                           class="form-control"
                           id="pengarang"
                           name="pengarang"
                           placeholder="Masukkan nama pengarang"
                           value="<?= $b->PENGARANG; ?>"
                           required>
                </div>

                <!-- Penerbit -->
                <div class="mb-3">
                    <label for="penerbit" class="form-label fw-bold">
                        Penerbit Buku
                    </label>

                    <input type="text"
                           class="form-control"
                           id="penerbit"
                           name="penerbit"
                           placeholder="Masukkan nama penerbit"
                           value="<?= $b->PENERBIT; ?>"
                           required>
                </div>

                <!-- Tahun Terbit -->
                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label fw-bold">
                        Tahun Terbit
                    </label>

                    <select class="form-select"
                            name="tahun_terbit"
                            id="tahun_terbit"
                            required>

                        <option value="">- Pilih Tahun</option>

                        <?php
                        for ($tahun = date('Y'); $tahun >= 1990; $tahun--) {
                        ?>

                            <option value="<?= $tahun; ?>"
                                <?= ($tahun == $b->TAHUN_TERBIT) ? 'selected' : ''; ?>>
                                <?= $tahun; ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>

                <!-- Stok -->
                <div class="mb-3">
                    <label for="stok" class="form-label fw-bold">
                        Stok Buku
                    </label>

                    <input type="number"
                           class="form-control"
                           id="stok"
                           name="stok"
                           min="0"
                           placeholder="Masukkan jumlah stok"
                           value="<?= $b->STOK; ?>"
                           required>
                </div>

                <!-- Tombol Simpan -->
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan
                </button>

            </form>

            <?php } ?>

        </div>

    </div>

</div>