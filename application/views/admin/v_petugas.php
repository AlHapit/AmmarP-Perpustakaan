<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fa fa-users"></i> Data Petugas
            </h4>

            <a href="<?= base_url('admin/petugas_tambah'); ?>" class="btn btn-success">
                <i class="fa fa-plus"></i> Petugas Baru
            </a>
        </div>

        <div class="card-body">

            <?php if(isset($_GET['alert'])){ ?>

                <?php if($_GET['alert']=="sukses"){ ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Data petugas berhasil disimpan.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <?php if($_GET['alert']=="hapus"){ ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        Data petugas berhasil dihapus.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <?php if($_GET['alert']=="update"){ ?>
                    <div class="alert alert-warning alert-dismissible fade show">
                        Data petugas berhasil diperbarui.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

            <?php } ?>

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-striped align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th width="18%">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php
                    $no = 1;
                    foreach($petugas as $p){
                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= $p->NAMA; ?></td>

                            <td><?= $p->USERNAME; ?></td>

                            <td>

                                <a href="<?= base_url('admin/petugas_edit/'.$p->ID); ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="fa fa-edit"></i> Edit

                                </a>

                                <a href="<?= base_url('admin/petugas_hapus/'.$p->ID); ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus petugas ini?')">

                                    <i class="fa fa-trash"></i> Hapus

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>