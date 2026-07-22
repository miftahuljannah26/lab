<?php $this->load->view('layout/header'); ?>

<?php $this->load->view('layout/sidebar'); ?>

<?php $role = $this->session->userdata('role'); ?>

<div class="container mt-4">
<div class="container-fluid">
<div class="card shadow border-0">

    <div class="card-header text-white d-flex justify-content-between align-items-center"
         style="background:linear-gradient(135deg,#800000,#5c0000);">

        <h4 class="mb-0">
            <i class="bi bi-box-seam-fill"></i>
            Data Barang
        </h4>

        <?php if(in_array($role,['admin','petugas'])): ?>

        <a href="<?= site_url('barang/tambah') ?>"
           class="btn btn-light">

            <i class="bi bi-plus-circle"></i>
            Tambah Barang

        </a>

        <?php endif; ?>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover table-bordered align-middle">

                <thead class="table-dark">

                    <tr>

                        <th width="60">No</th>
                        <th width="120">Foto</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th width="100">Stok</th>

                        <?php if(in_array($role,['admin','petugas'])): ?>
                        <th width="180">Aksi</th>
                        <?php endif; ?>

                    </tr>

                </thead>

                <tbody>

                    <?php $no=1; ?>

                    <?php foreach($barang as $b): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>

                            <?php if(!empty($b->foto)): ?>

                                <img
                                    src="<?= base_url('assets/uploads/barang/'.$b->foto) ?>"
                                    class="img-thumbnail shadow"
                                    width="80">

                            <?php else: ?>

                                <span class="badge bg-secondary">
                                    Tidak Ada Foto
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <strong><?= $b->nama_barang ?></strong>
                        </td>

                        <td><?= $b->nama_kategori ?></td>

                        <td><?= $b->nama_lokasi ?></td>

                        <td>

                            <?php if($b->stok <= 5): ?>

                                <span class="badge bg-danger">
                                    <?= $b->stok ?>
                                </span>

                            <?php elseif($b->stok <= 10): ?>

                                <span class="badge bg-warning text-dark">
                                    <?= $b->stok ?>
                                </span>

                            <?php else: ?>

                                <span class="badge bg-success">
                                    <?= $b->stok ?>
                                </span>

                            <?php endif; ?>

                        </td>

                        <?php if(in_array($role,['admin','petugas'])): ?>

                        <td>

                            <a href="<?= site_url('barang/edit/'.$b->id) ?>"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>
                                Edit

                            </a>

                            <a href="<?= site_url('barang/hapus/'.$b->id) ?>"
                               onclick="return confirm('Yakin hapus barang ini?')"
                               class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>
                                Hapus

                            </a>

                        </td>

                        <?php endif; ?>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
</div>
</div>

<?php $this->load->view('layout/footer'); ?>
