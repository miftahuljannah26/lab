<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('auth');
        }

        // HANYA ADMIN
        if($this->session->userdata('role') != 'admin')
        {
            show_error('Akses Ditolak', 403);
        }

        $this->load->model('M_kategori');
    }

    public function index()
    {
        $data['kategori'] = $this->M_kategori->get_all();

        $this->load->view('kategori/index',$data);
    }

    public function tambah()
    {
        if($this->input->post())
        {
            $data = [
                'nama_kategori' => $this->input->post('nama_kategori')
            ];

            $this->M_kategori->insert($data);

            redirect('kategori');
        }

        $this->load->view('kategori/form');
    }

    public function edit($id)
    {
        if($this->input->post())
        {
            $data = [
                'nama_kategori' => $this->input->post('nama_kategori')
            ];

            $this->M_kategori->update($id,$data);

            redirect('kategori');
        }

        $data['kategori'] = $this->M_kategori->get_by_id($id);

        $this->load->view('kategori/form',$data);
    }

    public function hapus($id)
    {
        $this->M_kategori->delete($id);

        redirect('kategori');
    }
}