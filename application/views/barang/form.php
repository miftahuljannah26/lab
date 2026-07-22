<?php $this->load->view('layout/header'); ?>

<?php $this->load->view('layout/sidebar'); ?>

<div class="container mt-4">
<div class="container-fluid">
<div class="card shadow border-0">

    <div class="card-header text-white"
         style="background:linear-gradient(135deg,#800000,#5c0000);">

        <h4 class="mb-0">

            <?php if(isset($barang)): ?>

                <i class="bi bi-pencil-square"></i>
                Edit Barang

            <?php else: ?>

                <i class="bi bi-plus-circle"></i>
                Tambah Barang

            <?php endif; ?>

        </h4>

    </div>

    <div class="card-body">

        <form method="post" enctype="multipart/form-data">

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="nama_barang"
                    class="form-control"
                    placeholder="Masukkan nama barang"
                    value="<?= isset($barang) ? $barang->nama_barang : '' ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Kategori
                </label>

                <select
                    name="kategori_id"
                    class="form-select">

                    <?php foreach($kategori as $k): ?>

                    <option
                        value="<?= $k->id ?>"
                        <?= isset($barang) && $barang->kategori_id == $k->id ? 'selected' : '' ?>>

                        <?= $k->nama_kategori ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Lokasi
                </label>

                <select
                    name="lokasi_id"
                    class="form-select">

                    <?php foreach($lokasi as $l): ?>

                    <option
                        value="<?= $l->id ?>"
                        <?= isset($barang) && $barang->lokasi_id == $l->id ? 'selected' : '' ?>>

                        <?= $l->nama_lokasi ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Stok Barang
                </label>

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    placeholder="Masukkan jumlah stok"
                    value="<?= isset($barang) ? $barang->stok : '' ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Foto Barang
                </label>

                <input
                    type="file"
                    name="foto"
                    class="form-control">

            </div>

            <?php if(isset($barang) && !empty($barang->foto)): ?>

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Foto Saat Ini
                </label>

                <br>

                <img
                    src="<?= base_url('assets/uploads/barang/'.$barang->foto) ?>"
                    width="150"
                    class="img-thumbnail shadow">

            </div>

            <?php endif; ?>

            <button
                type="submit"
                class="btn text-white"
                style="background:#800000;">

                <i class="bi bi-check-circle"></i>
                Simpan

            </button>

            <a href="<?= site_url('barang') ?>"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali

            </a>

        </form>

    </div>

</div>
</div>
</div>

<?php $this->load->view('layout/footer'); ?>
