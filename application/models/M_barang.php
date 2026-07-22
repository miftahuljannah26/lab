<?php

class M_barang extends CI_Model
{
    public function get_all()
    {
        $this->db->select('barang.*, kategori.nama_kategori, lokasi.nama_lokasi');
        $this->db->from('barang');
        $this->db->join('kategori','kategori.id=barang.kategori_id');
        $this->db->join('lokasi','lokasi.id=barang.lokasi_id');

        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('barang',['id'=>$id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('barang',$data);
    }

    public function update($id,$data)
    {
        return $this->db
                    ->where('id',$id)
                    ->update('barang',$data);
    }

    public function delete($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->delete('barang');
    }
}