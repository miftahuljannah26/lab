<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_user');
    }

    public function index()
    {
        $this->load->view('auth/login');
    }

    public function login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->M_user->cek_login($email);

        if($user)
        {
            if(password_verify($password, $user->password))
            {
                $data = [
                    'id_user' => $user->id,
                    'nama'    => $user->nama,
                    'role'    => $user->role,
                    'login'   => TRUE
                ];

                $this->session->set_userdata($data);

                redirect('dashboard');
            }
            else
            {
                $this->session->set_flashdata(
                    'error',
                    'Password salah'
                );

                redirect('auth');
            }
        }
        else
        {
            $this->session->set_flashdata(
                'error',
                'Email tidak ditemukan'
            );

            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}