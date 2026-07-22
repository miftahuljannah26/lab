<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="container mt-4">
<div class="container-fluid">
<div class="card shadow border-0">

    <div class="card-header text-white"
         style="background:linear-gradient(135deg,#800000,#5c0000);">
        <h4 class="mb-0">
            <i class="bi bi-clock-history"></i> Riwayat Peminjaman Saya
        </h4>
    </div>

    <div class="card-body">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-dark">
                <tr>
                    <th width="60">No</th>
                    <th>Barang</th>
                    <th width="80">Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th width="150">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php $no = 1; ?>
            <?php foreach($peminjaman as $p): ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $p->nama_barang ?></td>
                    <td><span class="badge bg-secondary"><?= $p->jumlah ?></span></td>
                    <td><?= $p->tgl_pinjam ?></td>
                    <td><?= $p->tgl_kembali ? $p->tgl_kembali : '-' ?></td>
                    <td>
                        <?php 
                            $badge_class = 'bg-secondary';
                            if($p->status == 'menunggu') $badge_class = 'bg-warning text-dark';
                            if($p->status == 'disetujui') $badge_class = 'bg-info text-white';
                            if($p->status == 'ditolak') $badge_class = 'bg-danger';
                            if($p->status == 'dikembalikan') $badge_class = 'bg-success';
                        ?>
                        <span class="badge <?= $badge_class ?>">
                            <?= ucfirst($p->status) ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>
</div>
</div>

<?php $this->load->view('layout/footer'); ?>