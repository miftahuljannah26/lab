<?php

class M_peminjaman extends CI_Model
{

    public function get_all()
    {
        $this->db->select('
            peminjaman.*,
            barang.nama_barang,
            users.nama
        ');

        $this->db->from('peminjaman');

        $this->db->join(
            'barang',
            'barang.id = peminjaman.barang_id'
        );

        $this->db->join(
            'users',
            'users.id = peminjaman.user_id'
        );

        return $this->db->get()->result();
    }


    public function insert($data)
    {
        // tambah waktu dibuat otomatis
        $data['created_at'] = date('Y-m-d H:i:s');

        return $this->db->insert(
            'peminjaman',
            $data
        );
    }


    public function get_by_id($id)
    {
        return $this->db
                    ->get_where(
                        'peminjaman',
                        ['id'=>$id]
                    )
                    ->row();
    }


    public function update($id,$data)
    {
        return $this->db
                    ->where('id',$id)
                    ->update(
                        'peminjaman',
                        $data
                    );
    }
    public function grafik_peminjaman()
{
    return $this->db->query("
        SELECT
            MONTH(tgl_pinjam) as bulan,
            COUNT(*) as jumlah
        FROM peminjaman
        GROUP BY MONTH(tgl_pinjam)
        ORDER BY MONTH(tgl_pinjam)
    ")->result();
}

}