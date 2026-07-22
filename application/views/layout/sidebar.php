<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="text-center mt-3">

        <img
        src="<?= base_url('assets/img/logo.jpg') ?>"
        width="90"
        class="mb-2">

         <h5 class="text-white fw-bold">
        INVENTARIS LAB
         </h5>

         <small class="text-light">
        Universitas Abdurrab
        </small>

        </div>

            <hr class="text-white">

            <?php $role = $this->session->userdata('role'); ?>

            <ul class="nav flex-column">

                <!-- DASHBOARD (SEMUA ROLE) -->
                <li class="nav-item">
                    <a href="<?= site_url('dashboard') ?>" class="nav-link text-white">
                        Dashboard
                    </a>
                </li>

                <!-- ADMIN -->
                <?php if($role == 'admin'): ?>

                    <li class="nav-item">
                        <a href="<?= site_url('kategori') ?>" class="nav-link text-white">
                            Kategori
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('lokasi') ?>" class="nav-link text-white">
                            Lokasi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('barang') ?>" class="nav-link text-white">
                            Barang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('peminjaman') ?>" class="nav-link text-white">
                            Peminjaman
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('laporan') ?>" class="nav-link text-white">
                            Laporan
                        </a>
                    </li>

                

                <?php endif; ?>


                <!-- PETUGAS -->
                <?php if($role == 'petugas'): ?>

                    <li class="nav-item">
                        <a href="<?= site_url('barang') ?>" class="nav-link text-white">
                            Barang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('lokasi') ?>" class="nav-link text-white">
                            Lokasi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('peminjaman') ?>" class="nav-link text-white">
                            Peminjaman
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('laporan') ?>" class="nav-link text-white">
                            Laporan
                        </a>
                    </li>

                <?php endif; ?>


                <!-- DOSEN -->
                <?php if($role == 'dosen'): ?>

<li class="nav-item">
    <a href="<?= site_url('barang') ?>" class="nav-link text-white">
        Daftar Barang
    </a>
</li>

<li class="nav-item">
    <a href="<?= site_url('peminjaman/tambah') ?>" class="nav-link text-white">
        Ajukan Peminjaman
    </a>
</li>

<li class="nav-item">
    <a href="<?= site_url('peminjaman/riwayat') ?>" class="nav-link text-white">
        Riwayat Peminjaman
    </a>
</li>

<?php endif; ?>
                <!-- LOGOUT -->
                <li class="nav-item mt-3">
                    <a href="<?= site_url('auth/logout') ?>" class="nav-link text-danger">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

        <div class="col-md-10 p-4">