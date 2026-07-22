<?php
class M_user extends CI_Model
{
    public function cek_login($email)
    {
        return $this->db
            ->get_where('users', ['email' => $email])
            ->row();
    }
}