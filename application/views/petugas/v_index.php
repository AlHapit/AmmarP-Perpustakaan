<div class="container mt-4">

    <!-- Welcome -->
    <div class="p-5 mb-4 bg-light rounded-3 text-center">

        <div class="col-sm-8 mx-auto">

            <h1 class="display-5 fw-bold">
                Selamat datang!
            </h1>

            <p class="lead">
                Ini merupakan contoh sistem informasi perpustakaan
                hasil dari tutorial
                <strong>
                    ebook tutorial CodeIgniter lengkap dengan studi kasus
                    membuat sistem informasi perpustakaan
                </strong>.
            </p>

            <p>
                Anda telah login sebagai
                <strong>
                    <?= $this->session->userdata('NAMA'); ?>
                </strong>
                [petugas].
            </p>

        </div>

    </div>


    <!-- Dashboard -->
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">
                Dashboard
            </h5>
        </div>

        <div class="card-body">

            <p class="mb-0">
                Halo
            </p>

        </div>

    </div>

</div>