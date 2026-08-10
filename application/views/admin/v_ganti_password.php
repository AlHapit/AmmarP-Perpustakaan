<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow-sm">

                <div class="card-header text-center">
                    <h4 class="mb-0">Ganti Password</h4>
                </div>

                <div class="card-body">

                    <?php
                    if(isset($_GET['alert'])){
                        if($_GET['alert']=="sukses"){
                            echo '
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                Password berhasil diganti.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>';
                        }
                    }
                    ?>

                    <?php if(validation_errors()){ ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= validation_errors(); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>

                    <form method="post" action="<?= base_url('admin/ganti_password_aksi'); ?>">

                        <div class="mb-3">
                            <label for="password_baru" class="form-label fw-semibold">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password_baru"
                                name="password_baru"
                                placeholder="Masukkan password baru"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="password_ulang" class="form-label fw-semibold">
                                Ulangi Password Baru
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password_ulang"
                                name="password_ulang"
                                placeholder="Ulangi password baru"
                                required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-key"></i> Ubah Password
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>