<?php

class M_laporan extends CI_Model
{
    public function stok_barang()
    {
        return $this->db
            ->select('barang.*, kategori.nama_kategori, lokasi.nama_lokasi')
            ->from('barang')
            ->join('kategori','kategori.id=barang.kategori_id')
            ->join('lokasi','lokasi.id=barang.lokasi_id')
            ->get()
            ->result();
    }

    public function grafik_peminjaman()
{
    return $this->db
        ->select("
            MONTH(tgl_pinjam) as bulan,
            COUNT(*) as jumlah
        ")
        ->from('peminjaman')
        ->group_by('MONTH(tgl_pinjam)')
        ->order_by('MONTH(tgl_pinjam)','ASC')
        ->get()
        ->result();
}

public function barang_terlaris()
{
    return $this->db
        ->select('barang.nama_barang, SUM(peminjaman.jumlah) as total')
        ->from('peminjaman')
        ->join('barang','barang.id = peminjaman.barang_id')
        ->group_by('barang.id')
        ->order_by('total','DESC')
        ->get()
        ->result();
}
}