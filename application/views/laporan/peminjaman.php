<?php $this->load->view('layout/header'); ?>
<?php $this->load->view('layout/sidebar'); ?>

<div class="container mt-4">
<div class="container-fluid">

    <div class="row">
        
        <div class="col-md-7 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#800000,#5c0000);">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up-arrow"></i> Grafik Peminjaman Per Bulan
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="grafikPeminjaman"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#800000,#5c0000);">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart-fill"></i> Barang Paling Sering Dipinjam
                    </h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="width: 100%; max-width: 280px;">
                        <canvas id="grafikBarang"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
</div>

<script>
// Pastikan library Chart.js sudah di-load di header/footer, jika belum kamu bisa un-comment baris di bawah:
// document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');

console.log(<?= $nama_barang ?>);
console.log(<?= $total_pinjam ?>);

const bulan = <?= $bulan ?>;
const jumlah = <?= $jumlah ?>;

/* =======================================
   GRAFIK PEMINJAMAN PER BULAN (BAR CHART)
   ======================================= */
new Chart(
    document.getElementById('grafikPeminjaman'),
    {
        type:'bar',
        data:{
            labels:bulan,
            datasets:[{
                label:'Jumlah Peminjaman',
                data:jumlah,
                backgroundColor: 'rgba(128, 0, 0, 0.8)', // Warna Maroon isi Batang
                borderColor: '#5c0000',                  // Warna border Batang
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

const nama_barang = <?= $nama_barang ?>;
const total_pinjam = <?= $total_pinjam ?>;

/* =======================================
   GRAFIK BARANG TERLARIS (PIE CHART)
   ======================================= */
new Chart(
    document.getElementById('grafikBarang'),
    {
        type:'pie',
        data:{
            labels:nama_barang,
            datasets:[{
                data:total_pinjam,
                // Palet warna tema Maroon hingga Burgundy Gelap agar mewah
                backgroundColor: [
                    '#800000', 
                    '#a31a1a', 
                    '#c43333', 
                    '#5c0000', 
                    '#3d0000'
                ]
            }]
        },
        options:{
            responsive:true
        }
    }
);
</script>

<?php $this->load->view('layout/footer'); ?>