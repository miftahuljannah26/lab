<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="card border-0 shadow mb-4">

    <div class="card-header text-white"
         style="background:linear-gradient(135deg,#800000,#5c0000);">

        <h2 class="mb-0">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </h2>

    </div>

    <div class="card-body">

        <h4>
            Selamat Datang,
            <?= ucfirst($this->session->userdata('role')) ?>
        </h4>

        <p class="text-muted">
            Sistem Inventaris Laboratorium Universitas Abdurrab
        </p>

    </div>

</div>

<div class="row">

    <div class="col-md-3 mb-3">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="bi bi-box-seam-fill"
                   style="font-size:45px;color:#800000;"></i>

                <h2><?= $total_barang ?></h2>

                <p>Total Barang</p>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="bi bi-tags-fill"
                   style="font-size:45px;color:#800000;"></i>

                <h2><?= $total_kategori ?></h2>

                <p>Total Kategori</p>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="bi bi-geo-alt-fill"
                   style="font-size:45px;color:#800000;"></i>

                <h2><?= $total_lokasi ?></h2>

                <p>Total Lokasi</p>

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="bi bi-arrow-left-right"
                   style="font-size:45px;color:#800000;"></i>

                <h2><?= $total_peminjaman ?></h2>

                <p>Total Peminjaman</p>

            </div>

        </div>

    </div>

</div>

<?php if($this->session->userdata('role') == 'admin'): ?>

<div class="row mt-2">

    <div class="col-md-4">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                <i class="bi bi-people-fill"
                   style="font-size:45px;color:#800000;"></i>

                <h2><?= $total_user ?></h2>

                <p>Total User</p>

            </div>

        </div>

    </div>

</div>

<?php endif; ?>

<?php $this->load->view('layout/footer'); ?>