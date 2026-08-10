<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="fa fa-lock"></i> Ganti Password
                    </h4>
                </div>

                <div class="card-body">

                    <?php if (isset($_GET['alert']) && $_GET['alert'] == "sukses") { ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-check-circle"></i>
                            Password berhasil diganti.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>

                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <form method="post" action="<?php echo base_url('petugas/ganti_password_aksi'); ?>">

                        <div class="mb-3">
                            <label for="password_baru" class="form-label fw-bold">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password_baru"
                                name="password_baru"
                                placeholder="Masukkan password baru"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password_ulang" class="form-label fw-bold">
                                Ulangi Password Baru
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password_ulang"
                                name="password_ulang"
                                placeholder="Ulangi password baru"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Ubah Password
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>