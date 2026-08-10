<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login - Sistem Informasi Perpustakaan</title>

    <link rel="stylesheet" href="<?php echo base_url('asset/css/bootstrap.css'); ?>">
    <script src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>
    <script src="<?php echo base_url('asset/js/bootstrap.js'); ?>"></script>
</head>

<body class="bg-dark">

<div class="container">
    <br><br><br><br>

    <h3 class="text-center text-white">SISTEM INFORMASI</h3>
    <h2 class="text-center text-white mb-5"><b>PERPUSTAKAAN</b></h2>

    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card">
                <div class="card-body">

                    <?php if ($this->input->get('alert') == 'gagal') { ?>
                        <div class="alert alert-danger text-center">
                            Username atau Password salah!
                        </div>
                    <?php } ?>

                    <?php if ($this->input->get('alert') == 'belum_login') { ?>
                        <div class="alert alert-warning text-center">
                            Silakan login terlebih dahulu.
                        </div>
                    <?php } ?>

                    <?php if ($this->input->get('alert') == 'logout') { ?>
                        <div class="alert alert-success text-center">
                            Berhasil logout.
                        </div>
                    <?php } ?>

                    <h4 class="text-center mb-4">LOGIN</h4>

                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <form method="post" action="<?php echo base_url('login/login_aksi'); ?>">

                        <div class="form-group mb-3">
                            <label>Username</label>
                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   placeholder="Masukkan Username"
                                   required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan Password"
                                   required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Login Sebagai</label>
                            <select name="sebagai" class="form-control">
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block w-100">
                            Login
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>