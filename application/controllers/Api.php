<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function grafik()
    {
        $data = $this->db
            ->select('MONTH(tgl_pinjam) as bulan, COUNT(*) as jumlah')
            ->from('peminjaman')
            ->group_by('MONTH(tgl_pinjam)')
            ->order_by('MONTH(tgl_pinjam)','ASC')
            ->get()
            ->result();

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function barang_terlaris()
    {
        $data = $this->db
            ->select('barang.nama_barang, SUM(peminjaman.jumlah) as total')
            ->from('peminjaman')
            ->join('barang','barang.id = peminjaman.barang_id')
            ->group_by('barang.id')
            ->order_by('total','DESC')
            ->get()
            ->result();

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function barang()
    {
        $data = $this->db
            ->get('barang')
            ->result();

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}