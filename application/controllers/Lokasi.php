<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lokasi extends CI_Controller {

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

        $this->load->model('M_lokasi');
    }

    public function index()
    {
        $data['lokasi'] = $this->M_lokasi->get_all();

        $this->load->view('lokasi/index',$data);
    }

    public function tambah()
    {
        if($this->input->post())
        {
            $data = [
                'nama_lokasi' => $this->input->post('nama_lokasi')
            ];

            $this->M_lokasi->insert($data);

            redirect('lokasi');
        }

        $this->load->view('lokasi/form');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'nama_lokasi' => $this->input->post('nama_lokasi')
            ];

            $this->M_lokasi->update($id,$data);

            redirect('lokasi');
        }

        $data['lokasi'] = $this->M_lokasi->get_by_id($id);

        $this->load->view('lokasi/form',$data);
    }

    public function hapus($id)
    {
        $this->M_lokasi->delete($id);

        redirect('lokasi');
    }
}