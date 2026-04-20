<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('M_auth');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            if ($this->session->userdata('role') === 'admin') {
                redirect('admin/dashboard');
            } elseif ($this->session->userdata('role') === 'siswa') {
                redirect('siswa/dashboard');
            } else if ($this->session->userdata('role') === 'guest') {
                redirect('');
            }
        }
        $this->load->view('auth/login');
    }

    public function login_process() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->M_auth->check_login($username, $password);

        if ($user) {
            $sess_data = [
                'id_user'      => $user->id_user,
                'username'     => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'kelas'        => $user->kelas, 
                'role'         => $user->role,
                'logged_in'    => TRUE
            ];
            $this->session->set_userdata($sess_data);

            if ($user->role == 'admin') {
                redirect('admin/dashboard');
            } else {
                redirect('siswa/dashboard');
            }
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('auth');
        }
    }

    public function register() {
        $this->load->view('auth/register');
    }

    public function register_process() {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]', array(
            'is_unique' => 'Username ini sudah terdaftar, silakan gunakan username lain.'
        ));

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/register');
        } else {
            $data = array(
                'username'     => $this->input->post('username'),
                'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'kelas'        => $this->input->post('kelas'),
                'alamat'       => $this->input->post('alamat'),
                'no_telepon'   => $this->input->post('no_telepon'),
                'role'         => 'siswa'
            );
            $this->db->insert('users', $data);
            $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
            redirect('auth');
        }
    }

    public function guest_login() {
        $sess_data = [
            'role'     => 'guest',
            'logged_in' => TRUE
        ];
        $this->session->set_userdata($sess_data);
        redirect('');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}