<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login'))
        {
            redirect('auth');
        }

        $this->load->model('M_peminjaman');
        $this->load->model('M_barang');
    }

    // ADMIN & PETUGAS lihat semua
    // DOSEN lihat miliknya sendiri
    public function index()
{
    $role = $this->session->userdata('role');

    if($role == 'dosen')
    {
        $user_id = $this->session->userdata('id_user');

        $data['peminjaman'] = $this->db
            ->select('peminjaman.*, barang.nama_barang, users.nama')
            ->from('peminjaman')
            ->join('barang','barang.id = peminjaman.barang_id')
            ->join('users','users.id = peminjaman.user_id')
            ->where('peminjaman.user_id',$user_id)
            ->get()
            ->result();
    }
    else
    {
        $data['peminjaman'] = $this->db
            ->select('peminjaman.*, barang.nama_barang, users.nama')
            ->from('peminjaman')
            ->join('barang','barang.id = peminjaman.barang_id')
            ->join('users','users.id = peminjaman.user_id')
            ->get()
            ->result();
    }

    $this->load->view('peminjaman/index',$data);
}

    // DOSEN AJUKAN PINJAM
    public function tambah()
    {
        $data['barang'] = $this->M_barang->get_all();

        if($this->input->post())
        {
            $user_id = $this->session->userdata('id_user');

            $simpan = [

                'barang_id'   => $this->input->post('barang_id'),
                'user_id'     => $user_id,
                'jumlah'      => $this->input->post('jumlah'),
                'tgl_pinjam'  => $this->input->post('tgl_pinjam'),
                'tgl_kembali' => $this->input->post('tgl_kembali'),
                'status'      => 'menunggu',
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->M_peminjaman->insert($simpan);

            redirect('peminjaman');
        }

        $this->load->view('peminjaman/form',$data);
    }

    // HANYA ADMIN & PETUGAS
    public function update_status($id)
{
    if($this->session->userdata('role') != 'admin')
    {
        show_error('Akses Ditolak',403);
    }

    $status = $this->input->post('status');

    $pinjam = $this->db
        ->where('id',$id)
        ->get('peminjaman')
        ->row();

    if($status == 'disetujui')
    {
        $barang = $this->db
            ->where('id',$pinjam->barang_id)
            ->get('barang')
            ->row();

        $stok_baru = $barang->stok - $pinjam->jumlah;

        $this->db
            ->where('id',$barang->id)
            ->update('barang',[
                'stok' => $stok_baru
            ]);
    }

    $this->db
        ->where('id',$id)
        ->update('peminjaman',[
            'status' => $status
        ]);

    redirect('peminjaman');
}
    // KHUSUS ADMIN & Petugas
    public function approve($id)
{
    $pinjam = $this->db
        ->where('id',$id)
        ->get('peminjaman')
        ->row();

    $barang = $this->db
        ->where('id',$pinjam->barang_id)
        ->get('barang')
        ->row();

    $stok_baru = $barang->stok - $pinjam->jumlah;

    $this->db
        ->where('id',$pinjam->barang_id)
        ->update('barang',[
            'stok' => $stok_baru
        ]);

    $this->db
        ->where('id',$id)
        ->update('peminjaman',[
            'status' => 'disetujui'
        ]);

    redirect('peminjaman');
}

    // KHUSUS ADMIN
    public function reject($id)
    {
        if($this->session->userdata('role') != 'admin')
        {
            show_error('Akses Ditolak',403);
        }

        $this->M_peminjaman->update($id,[
            'status' => 'ditolak'
        ]);

        redirect('peminjaman');
    }

    // DOSEN LIHAT RIWAYAT SENDIRI
    public function riwayat()
{
    if($this->session->userdata('role') != 'dosen')
    {
        show_error('Akses Ditolak',403);
    }

    $id_user = $this->session->userdata('id_user');

    $data['peminjaman'] = $this->db
        ->select('peminjaman.*, barang.nama_barang')
        ->from('peminjaman')
        ->join('barang','barang.id = peminjaman.barang_id')
        ->where('user_id',$id_user)
        ->get()
        ->result();

    $this->load->view('peminjaman/riwayat',$data);
}
public function kembalikan($id)
{
    $role = $this->session->userdata('role');

    if(!in_array($role,['admin','petugas']))
    {
        show_error('Akses Ditolak',403);
    }

    $pinjam = $this->db
        ->where('id',$id)
        ->get('peminjaman')
        ->row();

    $barang = $this->db
        ->where('id',$pinjam->barang_id)
        ->get('barang')
        ->row();

    $stok_baru = $barang->stok + $pinjam->jumlah;

    $this->db
        ->where('id',$barang->id)
        ->update('barang',[
            'stok' => $stok_baru
        ]);

    $this->db
        ->where('id',$id)
        ->update('peminjaman',[
            'status' => 'dikembalikan'
        ]);

    redirect('peminjaman');
}
}