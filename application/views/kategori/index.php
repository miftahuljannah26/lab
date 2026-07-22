<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>
<div class="container mt-4">

<div class="container-fluid">
<div class="card shadow border-0">

    <div class="card-header text-white d-flex justify-content-between align-items-center"
         style="background:linear-gradient(135deg,#800000,#5c0000);">

        <h4 class="mb-0">
            <i class="bi bi-tags-fill"></i>
            Data Kategori
        </h4>

        <a href="<?= site_url('kategori/tambah') ?>"
           class="btn btn-light">

            <i class="bi bi-plus-circle"></i>
            Tambah Kategori

        </a>

    </div>

    <div class="card-body">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-dark">

                <tr>
                    <th width="70">No</th>
                    <th>Nama Kategori</th>
                    <th width="200">Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php $no=1; ?>

                <?php foreach($kategori as $k): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $k->nama_kategori ?></td>

                    <td>

                        <a href="<?= site_url('kategori/edit/'.$k->id) ?>"
                           class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil-square"></i>
                            Edit

                        </a>

                        <a href="<?= site_url('kategori/hapus/'.$k->id) ?>"
                           onclick="return confirm('Yakin hapus kategori ini?')"
                           class="btn btn-danger btn-sm">

                            <i class="bi bi-trash"></i>
                            Hapus

                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>
</div>

</div>
<?php $this->load->view('layout/footer'); ?>