<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        <i class="fa fa-user-edit"></i> Edit Petugas
                    </h4>

                    <a href="<?= base_url('admin/petugas'); ?>"
                       class="btn btn-outline-secondary btn-sm">

                        <i class="fa fa-arrow-left"></i> Kembali

                    </a>

                </div>

                <div class="card-body">

                    <?php if(validation_errors()){ ?>

                        <div class="alert alert-danger alert-dismissible fade show">

                            <?= validation_errors(); ?>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"></button>

                        </div>

                    <?php } ?>

                    <?php foreach($petugas as $p){ ?>

                    <form method="post"
                          action="<?= base_url('admin/petugas_update'); ?>">

                        <input type="hidden"
                               name="id"
                               value="<?= $p->ID; ?>">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                value="<?= $p->NAMA; ?>"
                                placeholder="Masukkan nama lengkap"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Username
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="username"
                                value="<?= $p->USERNAME; ?>"
                                placeholder="Masukkan username"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                placeholder="Kosongkan jika tidak ingin mengubah password">

                            <div class="form-text">
                                Kosongkan jika tidak ingin mengubah password.
                            </div>

                        </div>

                        <div class="d-grid">

                            <button type="submit" class="btn btn-primary">

                                <i class="fa fa-save"></i> Simpan Perubahan

                            </button>

                        </div>

                    </form>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

</div>