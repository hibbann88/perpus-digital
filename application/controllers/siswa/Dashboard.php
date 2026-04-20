<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Pastikan hanya siswa yang bisa masuk
        if ($this->session->userdata('role') !== 'siswa') {
            redirect('auth');
        }
    }

    private function _layout($view, $data = []) {
        $id_user = $this->session->userdata('id_user');
        $data['buku_dipinjam_navbar'] = $this->db->where(['id_user' => $id_user, 'status' => 'dipinjam'])->from('transaksi')->count_all_results();
        $this->load->view('siswa/layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('siswa/layout/footer', $data);
    }

    public function index() {
        $id_user = $this->session->userdata('id_user');
        $data['buku_dipinjam'] = $this->db->where(['id_user' => $id_user, 'status' => 'dipinjam'])->from('transaksi')->count_all_results();
        $data['total_riwayat'] = $this->db->where(['id_user' => $id_user])->from('transaksi')->count_all_results();

        $this->db->select('transaksi.*, buku.judul');
        $this->db->from('transaksi')->join('buku', 'transaksi.id_buku = buku.id_buku');
        $this->db->where('transaksi.id_user', $id_user)->limit(3)->order_by('id_transaksi', 'DESC');
        $data['recent_loans'] = $this->db->get()->result();

        $this->_layout('siswa/v_dashboard', $data);
    }

    public function transaksi() {
        $keyword = $this->input->get('search');
        if($keyword) {
            $this->db->like('judul', $keyword)->or_like('penulis', $keyword);
        }
        $data['buku'] = $this->db->get('buku')->result();
        $this->_layout('siswa/v_transaksi', $data);
    }

    public function pinjam_buku($id_buku) {
        $id_user = $this->session->userdata('id_user');
        $tgl_kembali = $this->input->post('tanggal_kembali');

        if (strtotime($tgl_kembali) <= strtotime(date('Y-m-d'))) {
            $this->session->set_flashdata('error', 'Tanggal kembali harus setelah hari ini!');
            redirect('siswa/dashboard/transaksi');
        }

        $data = [
            'id_user'         => $id_user,
            'id_buku'         => $id_buku,
            'tanggal_pinjam'  => date('Y-m-d H:i:s'),
            'tanggal_kembali' => $tgl_kembali . ' 23:59:59',
            'status'          => 'dipinjam'
        ];

        $this->db->insert('transaksi', $data);
        $this->db->set('stok', 'stok-1', FALSE)->where('id_buku', $id_buku)->update('buku');
        
        $this->session->set_flashdata('success', 'Buku berhasil dipinjam!');
        redirect('siswa/dashboard/pinjaman_saya');
    }

    public function pinjaman_saya() {
        $id_user = $this->session->userdata('id_user');
        $this->db->select('transaksi.*, buku.judul, buku.penulis');
        $this->db->from('transaksi')->join('buku', 'transaksi.id_buku = buku.id_buku');
        $this->db->where('transaksi.id_user', $id_user)->order_by('tanggal_pinjam', 'DESC');
        $data['pinjaman'] = $this->db->get()->result();
        
        $this->_layout('siswa/v_pinjaman_siswa', $data);
    }

    public function profil() {
        $id_user = $this->session->userdata('id_user');
        $data['user'] = $this->db->get_where('users', ['id_user' => $id_user])->row();
        
        $this->_layout('siswa/v_profil', $data);
    }

    public function update_profil() {
        $id_user = $this->session->userdata('id_user');
        
        // Validasi nama kosong
        if (empty($this->input->post('nama_lengkap'))) {
            $this->session->set_flashdata('error', 'Nama lengkap tidak boleh kosong!');
            redirect('siswa/dashboard/profil');
            return;
        }
        
        $data = [
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'alamat'       => $this->input->post('alamat'),
            'no_telepon'   => $this->input->post('no_telepon')
        ];
        
        if (!empty($this->input->post('password'))) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }

        // Logika Upload Foto
        if (!empty($_FILES['foto_path']['name'])) {
            $config['upload_path']   = './assets/img/profil/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size']      = 2048; // Maksimal 2MB
            $config['file_name']     = 'profil_' . $id_user . '_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_path')) {
                $user_lama = $this->db->get_where('users', ['id_user' => $id_user])->row();
                
                // Mencegah default_profil.jpg terhapus dari folder
                if ($user_lama->foto_path && $user_lama->foto_path != 'default_profil.jpg' && file_exists('./assets/img/profil/' . $user_lama->foto_path)) {
                    unlink('./assets/img/profil/' . $user_lama->foto_path);
                }
                
                $data['foto_path'] = $this->upload->data('file_name');
                $this->session->set_userdata('foto_path', $data['foto_path']);
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('siswa/dashboard/profil');
                return;
            }
        }
        
        $this->db->where('id_user', $id_user)->update('users', $data);
        $this->session->set_userdata('nama_lengkap', $data['nama_lengkap']);
        $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
        redirect('siswa/dashboard/profil');
    }

    // FUNGSI INI SEKARANG BERDIRI SENDIRI DI LUAR UPDATE_PROFIL
    public function hapus_foto() {
        $id_user = $this->session->userdata('id_user');
        $user = $this->db->get_where('users', ['id_user' => $id_user])->row();

        // Jika foto sekarang bukan foto default, hapus filenya dari folder
        if ($user->foto_path != 'default_profil.jpg' && file_exists('./assets/img/profil/' . $user->foto_path)) {
            unlink('./assets/img/profil/' . $user->foto_path);
        }

        // Update database kembali ke default_profil.jpg
        $this->db->where('id_user', $id_user)->update('users', ['foto_path' => 'default_profil.jpg']);

        // Update session agar sidebar langsung berubah
        $this->session->set_userdata('foto_path', 'default_profil.jpg');

        $this->session->set_flashdata('success', 'Foto profil berhasil dihapus dan dikembalikan ke bawaan.');
        redirect('siswa/dashboard/profil');
    }
}