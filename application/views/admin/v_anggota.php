<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">

        <!-- Header -->
        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h4 class="mb-1 fw-bold">
                        <i class="fa fa-users me-2 text-primary"></i>
                        Data Anggota
                    </h4>

                    <small class="text-muted">
                        Daftar anggota perpustakaan
                    </small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    <i class="fa fa-users me-1"></i>
                    <?= count($anggota); ?> Anggota
                </span>

            </div>

        </div>


        <!-- Body -->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-dark">

                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama</th>
                            <th width="18%">NIS</th>
                            <th>Alamat</th>
                            <th width="15%" class="text-center">Opsi</th>
                        </tr>

                    </thead>


                    <tbody>

                        <?php if (!empty($anggota)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($anggota as $a) : ?>

                                <tr>

                                    <!-- No -->
                                    <td class="text-center">
                                        <?= $no++; ?>
                                    </td>


                                    <!-- Nama -->
                                    <td>

                                        <div class="d-flex align-items-center">

                                            <div class="bg-primary bg-opacity-10 rounded-circle
                                                        d-flex align-items-center justify-content-center
                                                        me-2"
                                                 style="width:40px;height:40px;">

                                                <i class="fa fa-user text-primary"></i>

                                            </div>

                                            <strong>
                                                <?= htmlspecialchars($a->NAMA); ?>
                                            </strong>

                                        </div>

                                    </td>


                                    <!-- NIS -->
                                    <td>

                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($a->NIS); ?>
                                        </span>

                                    </td>


                                    <!-- Alamat -->
                                    <td>
                                        <?= htmlspecialchars($a->ALAMAT); ?>
                                    </td>


                                    <!-- Opsi -->
                                    <td class="text-center">

                                        <a href="<?= base_url('admin/anggota_kartu/' . $a->ID); ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-primary">

                                            <i class="fa fa-address-card me-1"></i>
                                            Cetak Kartu

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>


                        <?php else : ?>

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <i class="fa fa-users fa-2x text-muted mb-3"></i>

                                    <p class="mb-0 text-muted">
                                        Belum ada data anggota.
                                    </p>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>