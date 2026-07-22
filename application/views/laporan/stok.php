<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="container mt-4">
<div class="container-fluid">

    <div class="card shadow border-0 mb-4">
        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background:linear-gradient(135deg,#800000,#5c0000);">
            <h4 class="mb-0">
                <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Stok Barang
            </h4>
        </div>

        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th width="100">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($barang as $b): ?>
                    <tr>
                        <td><?= $b->nama_barang ?></td>
                        <td><?= $b->nama_kategori ?></td>
                        <td><?= $b->nama_lokasi ?></td>
                        <td><span class="badge bg-secondary"><?= $b->stok ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        
        <div class="col-md-7 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#800000,#5c0000);">
                    <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> Jumlah Peminjaman per Bulan</h5>
                </div>
                <div class="card-body">
                    <canvas id="grafikPeminjaman"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#800000,#5c0000);">
                    <h5 class="mb-0"><i class="bi bi-pie-chart-fill"></i> Paling Sering Dipinjam</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="width: 100%; max-width: 300px;">
                        <canvas id="grafikBarang"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* =======================================
   GRAFIK PEMINJAMAN PER BULAN (BAR CHART)
   ======================================= */
fetch("<?= site_url('api/grafik') ?>")
.then(res => res.json())
.then(data => {
    let bulan = [];
    let jumlah = [];

    data.forEach(function(item){
        bulan.push("Bulan " + item.bulan);
        jumlah.push(item.jumlah);
    });

    new Chart(
        document.getElementById('grafikPeminjaman'),
        {
            type:'bar',
            data:{
                labels:bulan,
                datasets:[{
                    label:'Jumlah Peminjaman',
                    data:jumlah,
                    backgroundColor: 'rgba(128, 0, 0, 0.8)', // Warna Maroon isi Batang grafik
                    borderColor: '#5c0000',                  // Warna border Batang grafik
                    borderWidth: 1
                }]
            },
            options:{
                responsive:true,
                scales:{
                    y:{ beginAtZero:true }
                }
            }
        }
    );
});

/* =======================================
   GRAFIK BARANG TERLARIS (PIE CHART)
   ======================================= */
fetch("<?= site_url('api/barang_terlaris') ?>")
.then(res => res.json())
.then(data => {
    let nama_barang = [];
    let total = [];

    data.forEach(function(item){
        nama_barang.push(item.nama_barang);
        total.push(item.total);
    });

    new Chart(
        document.getElementById('grafikBarang'),
        {
            type:'pie',
            data:{
                labels:nama_barang,
                datasets:[{
                    label:'Barang Terlaris',
                    data:total,
                    // Variasi palet warna tema merah marun hingga burgundy gelap agar senada
                    backgroundColor: [
                        '#800000', 
                        '#a31a1a', 
                        '#c43333', 
                        '#5c0000', 
                        '#3d0000'
                    ]
                }]
            }
        }
    );
});
</script>

<?php $this->load->view('layout/footer'); ?>