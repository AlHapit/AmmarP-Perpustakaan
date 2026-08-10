<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header text-center">
            <h4 class="mb-0">Data Anggota</h4>
        </div>

        <div class="card-body">

            <!-- Tombol Tambah -->
            <div class="d-flex justify-content-end mb-3">
                <a href="<?= base_url('petugas/anggota_tambah'); ?>"
                   class="btn btn-sm btn-success">
                    <i class="fa fa-plus"></i> Anggota Baru
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover tabledatatable">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th width="20%">Opsi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        foreach ($anggota as $a) {
                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= $a->NIS; ?></td>

                            <td><?= $a->NAMA; ?></td>

                            <td><?= $a->KELAS; ?></td>

                            <td><?= $a->JENIS_KELAMIN; ?></td>

                            <td><?= $a->ALAMAT; ?></td>

                            <td><?= $a->NO_HP; ?></td>

                            <td>

    <a target="_blank"
       href="<?= base_url('petugas/anggota_kartu/' . $a->ID); ?>"
       class="btn btn-sm btn-primary">
        <i class="fa fa-address-card"></i> Cetak Kartu
    </a>

    <a href="<?= base_url('petugas/anggota_edit/' . $a->ID); ?>"
       class="btn btn-sm btn-warning">
        <i class="fa fa-wrench"></i> Edit
    </a>

    <a href="<?= base_url('petugas/anggota_hapus/' . $a->ID); ?>"
       class="btn btn-sm btn-danger"
       onclick="return confirm('Yakin ingin menghapus anggota ini?');">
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