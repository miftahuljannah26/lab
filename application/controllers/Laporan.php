<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('auth');
        }

        // Hanya Admin & Petugas
        if(!in_array($this->session->userdata('role'), ['admin','petugas']))
        {
            show_error('Akses Ditolak', 403);
        }

        $this->load->model('M_laporan');
    }

    public function index()
    {
        redirect('laporan/stok');
    }

    public function stok()
    {
        $data['barang'] = $this->M_laporan->stok_barang();

        $this->load->view(
            'laporan/stok',
            $data
        );
    }

    public function peminjaman()
{
    $grafik = $this->M_laporan->grafik_peminjaman();
    $barang = $this->M_laporan->barang_terlaris();

    $bulan = [];
    $jumlah = [];

    foreach($grafik as $g)
    {
        $bulan[] = 'Bulan '.$g->bulan;
        $jumlah[] = (int)$g->jumlah;
    }

    $nama_barang = [];
    $total_pinjam = [];

    foreach($barang as $b)
    {
        $nama_barang[] = $b->nama_barang;
        $total_pinjam[] = (int)$b->total;
    }

    $data['bulan'] = json_encode($bulan);
    $data['jumlah'] = json_encode($jumlah);

    $data['nama_barang'] = json_encode($nama_barang);
    $data['total_pinjam'] = json_encode($total_pinjam);
    
    $this->load->view('laporan/peminjaman',$data);
    
}
}