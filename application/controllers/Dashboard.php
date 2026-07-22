<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['total_barang'] = $this->db
            ->count_all('barang');

        $data['total_kategori'] = $this->db
            ->count_all('kategori');

        $data['total_lokasi'] = $this->db
            ->count_all('lokasi');

        $data['total_peminjaman'] = $this->db
            ->count_all('peminjaman');

        $data['total_user'] = $this->db
            ->count_all('users');

        $this->load->view('dashboard',$data);
    }
}