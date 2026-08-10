<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">

        <!-- Header -->
        <div class="card-header bg-white text-center py-3">
            <h4 class="mb-1 fw-bold">
                Proses Transaksi Peminjaman Buku
            </h4>

            <small class="text-muted">
                Silakan pilih anggota dan buku yang ingin dipinjam
            </small>
        </div>

        <div class="card-body p-4">

            <!-- Tombol Kembali -->
            <div class="mb-4">
                <a href="<?= base_url('petugas/peminjaman'); ?>"
                   class="btn btn-sm btn-outline-dark">
                    <i class="fa fa-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>

            <form method="post"
                  action="<?= base_url('petugas/peminjaman_aksi'); ?>">

                <!-- Anggota -->
                <div class="mb-4">
    <label for="anggota" class="form-label fw-semibold">
        Anggota
    </label>

    <select name="anggota" id="anggota" class="form-select" required>
        <option value="">- Pilih Anggota -</option>

        <?php foreach ($anggota as $a) { ?>
            <option value="<?php echo $a->ID; ?>">
                <?php echo $a->NAMA . ' | NIS: ' . $a->NIS . ' | Kelas: ' . $a->KELAS; ?>
            </option>
        <?php } ?>
    </select>
</div>


                <!-- Daftar Buku -->
                <div class="mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <label class="form-label fw-semibold mb-0">
                            Buku yang Dipinjam
                        </label>

                        <button type="button"
                                class="btn btn-sm btn-success"
                                id="tambahBuku">
                            <i class="fa fa-plus me-1"></i>
                            Tambah Buku
                        </button>

                    </div>


                    <div id="daftarBuku">

                        <!-- Buku pertama -->
                        <div class="row g-2 buku-item mb-2">

                            <div class="col-md-9">

                                <select name="buku[]"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        - Pilih Buku -
                                    </option>

                                    <?php foreach ($buku as $b) : ?>

                                        <option value="<?= $b->ID; ?>">

                                            <?= htmlspecialchars($b->JUDUL); ?>

                                            |
                                            Stok: <?= $b->STOK; ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                       name="jumlah[]"
                                       class="form-control"
                                       min="1"
                                       value="1"
                                       placeholder="Jumlah"
                                       required>

                            </div>

                            <div class="col-md-1">

                                <button type="button"
                                        class="btn btn-outline-danger w-100 hapusBuku"
                                        disabled>
                                    <i class="fa fa-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="form-text">
                        Kamu bisa menambahkan lebih dari satu buku dalam satu transaksi.
                    </div>

                </div>


                <!-- Tanggal -->
                <div class="row">

                    <div class="col-md-6 mb-4">

                        <label for="tanggal_mulai"
                               class="form-label fw-semibold">
                            Tanggal Pinjam
                        </label>

                        <input type="date"
                               name="tanggal_mulai"
                               id="tanggal_mulai"
                               class="form-control"
                               value="<?= date('Y-m-d'); ?>"
                               required>

                    </div>


                    <div class="col-md-6 mb-4">

                        <label for="tanggal_sampai"
                               class="form-label fw-semibold">
                            Tanggal Kembali
                        </label>

                        <input type="date"
                               name="tanggal_sampai"
                               id="tanggal_sampai"
                               class="form-control"
                               required>

                    </div>

                </div>


                <!-- Tombol -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="<?= base_url('petugas/peminjaman'); ?>"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fa fa-save me-1"></i>
                        Simpan Peminjaman
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Javascript -->
<script>

document.getElementById('tambahBuku').addEventListener('click', function () {

    const daftarBuku = document.getElementById('daftarBuku');

    const item = document.querySelector('.buku-item').cloneNode(true);

    // Reset pilihan buku
    item.querySelector('select').value = '';

    // Reset jumlah
    item.querySelector('input').value = 1;

    // Aktifkan tombol hapus
    item.querySelector('.hapusBuku').disabled = false;

    daftarBuku.appendChild(item);

});


document.addEventListener('click', function (e) {

    if (e.target.closest('.hapusBuku')) {

        const item = e.target.closest('.buku-item');

        item.remove();

    }

});

</script>