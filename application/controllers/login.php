<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        $this->load->model('m_data');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('v_login');
    }

public function login_aksi()
{
    $username = $this->input->post('username');
    $password = $this->input->post('password');
    $role     = $this->input->post('sebagai');

    $this->form_validation->set_rules('username', 'Username', 'required');
    $this->form_validation->set_rules('password', 'Password', 'required');

    if ($this->form_validation->run() == FALSE) {

        $this->load->view('v_login');

    } else {

        $where = array(
            'USERNAME' => $username,
            'PASSWORD' => md5($password),
            'ROLE'     => $role
        );

        $cek = $this->m_data->cek_login('users', $where);

        if ($cek->num_rows() > 0) {

            $data = $cek->row();

            $data_session = array(
                'ID'       => $data->ID,
                'NAMA'     => $data->NAMA,
                'USERNAME' => $data->USERNAME,
                'ROLE'     => $data->ROLE,
                'status'   => 'login'
            );

            $this->session->set_userdata($data_session);

            // Arahkan sesuai role
            if ($data->ROLE == 'admin') {

                redirect(base_url('admin'));

            } elseif ($data->ROLE == 'petugas') {

                redirect(base_url('petugas'));

            }

        } else {

            redirect(base_url('login?alert=gagal'));

        }
    }
}

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url('login'));
    }
}