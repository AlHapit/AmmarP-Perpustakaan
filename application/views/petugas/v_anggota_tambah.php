<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header text-center">
            <h4 class="mb-0">Tambah Anggota Baru</h4>
        </div>

        <div class="card-body">

            <a href="<?= base_url('petugas/anggota'); ?>"
               class="btn btn-sm btn-outline-dark mb-3">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <form method="post"
                  action="<?= base_url('petugas/anggota_tambah_aksi'); ?>">

                <!-- NIS -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        NIS
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nis"
                           placeholder="Masukkan NIS"
                           required>
                </div>

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nama"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                <!-- Kelas -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Kelas
                    </label>

                    <input type="text"
                           class="form-control"
                           name="kelas"
                           placeholder="Contoh: XII PPLG 1"
                           required>
                </div>

                <!-- Jenis Kelamin -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Jenis Kelamin
                    </label>

                    <select name="jenis_kelamin"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>

                    </select>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Alamat
                    </label>

                    <textarea class="form-control"
                              name="alamat"
                              rows="3"
                              placeholder="Masukkan alamat"
                              required></textarea>
                </div>

                <!-- No HP -->
                <div class="mb-3">
                    <label class="form-label fw-bold">
                        No HP
                    </label>

                    <input type="text"
                           class="form-control"
                           name="no_hp"
                           placeholder="Contoh: 081234567890"
                           required>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="<?= base_url('petugas/anggota'); ?>"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fa fa-save"></i>
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>