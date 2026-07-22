<?php
class M_lokasi extends CI_Model
{
    public function get_all()
    {
        return $this->db->get('lokasi')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('lokasi',['id'=>$id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('lokasi',$data);
    }

    public function update($id,$data)
    {
        return $this->db
            ->where('id',$id)
            ->update('lokasi',$data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('id',$id)
            ->delete('lokasi');
    }
}