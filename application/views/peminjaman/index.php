<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="container mt-4">
<div class="container-fluid">
<div class="card shadow border-0">

    <div class="card-header text-white d-flex justify-content-between align-items-center"
         style="background:linear-gradient(135deg,#800000,#5c0000);">

        <h4 class="mb-0">
            <i class="bi bi-journal-bookmark-fill"></i> 
            Data Peminjaman
        </h4>

        <?php if($this->session->userdata('role') == 'dosen'): ?>
        <a href="<?= site_url('peminjaman/tambah') ?>"
           class="btn btn-light">
            <i class="bi bi-plus-circle"></i> 
            Ajukan Peminjaman
        </a>
        <?php endif; ?>

    </div>

    <div class="card-body">

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-dark">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Barang</th>
                    <th>Peminjam</th>
                    <th width="80">Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th width="220">Status</th>
                </tr>
            </thead>

            <tbody>

            <?php $no = 1; ?>
            <?php foreach($peminjaman as $p): ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p->nama_barang ?></td>
                <td><?= $p->nama ?></td>
                <td><span class="badge bg-secondary"><?= $p->jumlah ?></span></td>
                <td><?= $p->tgl_pinjam ?></td>
                <td><?= $p->tgl_kembali ? $p->tgl_kembali : '-' ?></td>

                <td>
                    <?php if($this->session->userdata('role') == 'admin'): ?>
                    <form method="post" action="<?= site_url('peminjaman/update_status/'.$p->id) ?>">
                        
                        <div class="input-group input-group-sm">
                            <select name="status" class="form-select form-select-sm">
                                <option value="menunggu" <?= $p->status=='menunggu'?'selected':'' ?>>Menunggu</option>
                                <option value="disetujui" <?= $p->status=='disetujui'?'selected':'' ?>>Disetujui</option>
                                <option value="ditolak" <?= $p->status=='ditolak'?'selected':'' ?>>Ditolak</option>
                                <option value="dikembalikan" <?= $p->status=='dikembalikan'?'selected':'' ?>>Dikembalikan</option>
                            </select>
                            <button type="submit" class="btn text-white" style="background:#800000;">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>

                    </form>

                    <?php elseif($this->session->userdata('role') == 'petugas'): ?>
                        
                        <?php 
                            $badge_class = 'bg-secondary';
                            if($p->status == 'menunggu') $badge_class = 'bg-warning text-dark';
                            if($p->status == 'disetujui') $badge_class = 'bg-info text-white';
                            if($p->status == 'ditolak') $badge_class = 'bg-danger';
                            if($p->status == 'dikembalikan') $badge_class = 'bg-success';
                        ?>
                        <span class="badge <?= $badge_class ?>"><?= ucfirst($p->status) ?></span>

                        <?php if($p->status == 'disetujui'): ?>
                        <div class="mt-2">
                            <a href="<?= site_url('peminjaman/kembalikan/'.$p->id) ?>"
                               class="btn btn-success btn-sm w-100"
                               onclick="return confirm('Barang sudah dikembalikan?')">
                               <i class="bi bi-box-arrow-in-left"></i> Pengembalian
                            </a>
                        </div>
                        <?php endif; ?>

                    <?php else: ?>
                        
                        <?php 
                            $badge_class = 'bg-secondary';
                            if($p->status == 'menunggu') $badge_class = 'bg-warning text-dark';
                            if($p->status == 'disetujui') $badge_class = 'bg-info text-white';
                            if($p->status == 'ditolak') $badge_class = 'bg-danger';
                            if($p->status == 'dikembalikan') $badge_class = 'bg-success';
                        ?>
                        <span class="badge <?= $badge_class ?>"><?= ucfirst($p->status) ?></span>

                    <?php endif; ?>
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