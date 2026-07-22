<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="card">

    <div class="card-header">
        <h4>Form Peminjaman Barang</h4>
    </div>

    <div class="card-body">

        <form method="post">

            <div class="mb-3">

                <label>Barang</label>

                <select
                    name="barang_id"
                    class="form-control"
                    required>

                    <option value="">
                        -- Pilih Barang --
                    </option>

                    <?php foreach($barang as $b): ?>

                    <option value="<?= $b->id ?>">
                        <?= $b->nama_barang ?>
                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label>Jumlah Pinjam</label>

                <input
                    type="number"
                    name="jumlah"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label>Tanggal Pinjam</label>

                <input
                    type="date"
                    name="tgl_pinjam"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label>Tanggal Kembali</label>

                <input
                    type="date"
                    name="tgl_kembali"
                    class="form-control"
                    required>

            </div>

            <button
                type="submit"
                class="btn btn-success">

                Simpan

            </button>

            <a href="<?= site_url('peminjaman') ?>"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

<?php $this->load->view('layout/footer'); ?>