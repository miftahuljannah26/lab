<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
       
        if(!$this->session->userdata('login'))
        {
            redirect('auth');
        }

        $this->load->model('M_barang');
        $this->load->model('M_kategori');
        $this->load->model('M_lokasi');
    }

    public function index()
    {
        $data['barang'] = $this->M_barang->get_all();

        $this->load->view('barang/index',$data);
    }

    public function tambah()
    {
        // Hanya admin & petugas
        if(!in_array($this->session->userdata('role'), ['admin','petugas']))
        {
            show_error('Akses ditolak',403);
        }

        $data['kategori'] = $this->M_kategori->get_all();
        $data['lokasi']   = $this->M_lokasi->get_all();

        if($this->input->post())
        {
            $foto = '';

            if(!empty($_FILES['foto']['name']))
            {
                $config['upload_path']   = './assets/uploads/barang/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);

                if($this->upload->do_upload('foto'))
                {
                    $foto = $this->upload->data('file_name');
                }
            }

            $simpan = [
                'nama_barang' => $this->input->post('nama_barang'),
                'kategori_id' => $this->input->post('kategori_id'),
                'lokasi_id'   => $this->input->post('lokasi_id'),
                'stok'        => $this->input->post('stok'),
                'foto'        => $foto
            ];

            $this->M_barang->insert($simpan);

            redirect('barang');
        }

        $this->load->view('barang/form',$data);
    }

    public function edit($id)
    {
        // Hanya admin & petugas
        if(!in_array($this->session->userdata('role'), ['admin','petugas']))
        {
            show_error('Akses ditolak',403);
        }

        $data['barang']   = $this->M_barang->get_by_id($id);
        $data['kategori'] = $this->M_kategori->get_all();
        $data['lokasi']   = $this->M_lokasi->get_all();

        if($this->input->post())
        {
            $update = [
                'nama_barang' => $this->input->post('nama_barang'),
                'kategori_id' => $this->input->post('kategori_id'),
                'lokasi_id'   => $this->input->post('lokasi_id'),
                'stok'        => $this->input->post('stok')
            ];

            $this->M_barang->update($id,$update);

            redirect('barang');
        }

        $this->load->view('barang/form',$data);
    }

    public function hapus($id)
    {
        // Hanya admin & petugas
        if(!in_array($this->session->userdata('role'), ['admin','petugas']))
        {
            show_error('Akses ditolak',403);
        }

        $this->M_barang->delete($id);

        redirect('barang');
    }
}