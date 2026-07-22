<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="container mt-4">

<div class="container-fluid">
<div class="card shadow border-0">

    <div class="card-header text-white"
         style="background:linear-gradient(135deg,#800000,#5c0000);">

        <h4 class="mb-0">

            <?= isset($kategori)
                ? '<i class="bi bi-pencil-square"></i> Edit Kategori'
                : '<i class="bi bi-plus-circle"></i> Tambah Kategori'; ?>

        </h4>

    </div>

    <div class="card-body">

        <form method="post">

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    placeholder="Masukkan nama kategori"
                    value="<?= isset($kategori) ? $kategori->nama_kategori : '' ?>"
                    required>

            </div>

            <button type="submit"
                    class="btn text-white"
                    style="background:#800000;">

                <i class="bi bi-check-circle"></i>
                Simpan

            </button>

            <a href="<?= site_url('kategori') ?>"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali

            </a>

        </form>

    </div>

</div>
</div>

<?php $this->load->view('layout/footer'); ?>