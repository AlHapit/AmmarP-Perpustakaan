<div class="container mt-4">

    <div class="card">

        <div class="card-header text-center">
            <h4>Edit Anggota</h4>
        </div>

        <div class="card-body">

            <a href="<?= base_url('petugas/anggota'); ?>"
               class="btn btn-sm btn-outline-dark mb-3">

                <i class="fa fa-arrow-left"></i>
                Kembali

            </a>

            <?php foreach ($anggota as $a) { ?>

                <form method="post"
                      action="<?= base_url('petugas/anggota_update'); ?>">

                    <!-- ID -->
                    <input type="hidden"
                           name="id"
                           value="<?= $a->ID; ?>">

                    <!-- NIS -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            NIS
                        </label>

                        <input type="text"
                               class="form-control"
                               name="nis"
                               value="<?= $a->NIS; ?>"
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
                               value="<?= $a->NAMA; ?>"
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
                               placeholder="Masukkan kelas"
                               value="<?= $a->KELAS; ?>"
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

                            <option value="Laki-laki"
                                <?= ($a->JENIS_KELAMIN == 'Laki-laki') ? 'selected' : ''; ?>>
                                Laki-laki
                            </option>

                            <option value="Perempuan"
                                <?= ($a->JENIS_KELAMIN == 'Perempuan') ? 'selected' : ''; ?>>
                                Perempuan
                            </option>

                        </select>

                    </div>

                    <!-- Alamat -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  required><?= $a->ALAMAT; ?></textarea>

                    </div>

                    <!-- No HP -->
                    <div class="mb-3">

                        <label class="form-label fw-bold">
                            No HP
                        </label>

                        <input type="text"
                               class="form-control"
                               name="no_hp"
                               value="<?= $a->NO_HP; ?>"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fa fa-save"></i>
                        Simpan

                    </button>

                </form>

            <?php } ?>

        </div>

    </div>

</div>