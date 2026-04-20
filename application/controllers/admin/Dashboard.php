<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper('url');
        $this->load->model('M_Dashboard');

        if ($this->session->userdata('role') !== 'admin') { 
            redirect('auth'); 
        }
    }

    private function _layout($view, $data = []) {
        $this->load->view('admin/layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function index() {
        $data = $this->M_Dashboard->get_semua_statistik();
        
        $this->_layout('admin/v_dashboard', $data);
    }

    public function data_siswa() {
        $filter_tingkatan = $this->input->get('filter_tingkatan');
        $filter_jurusan = $this->input->get('filter_jurusan');
        $keyword = $this->input->get('keyword');

        $this->db->where('role', 'siswa');
        
        if (!empty($filter_tingkatan) && !empty($filter_jurusan)) {
            $kelas_filter = $filter_tingkatan . ' ' . $filter_jurusan;
            $this->db->where('kelas', $kelas_filter);
        } elseif (!empty($filter_tingkatan)) {
            $this->db->like('kelas', $filter_tingkatan . ' ', 'after');
        } elseif (!empty($filter_jurusan)) {
            $this->db->like('kelas', ' ' . $filter_jurusan, 'before');
        }
        
        if (!empty($keyword)) {
            $this->db->group_start()->like('nama_lengkap', $keyword)->or_like('username', $keyword)->group_end();
        }

        $data['siswa'] = $this->db->get('users')->result();
        $data['daftar_kelas'] = $this->db->select('kelas')->where('role', 'siswa')->where('kelas IS NOT NULL')->distinct()->get('users')->result();
        $data['keyword'] = $keyword;
        $data['filter_tingkatan'] = $filter_tingkatan;
        $data['filter_jurusan'] = $filter_jurusan;

        $this->_layout('admin/v_data_siswa', $data);
    }

    public function tambah_siswa() {
        $this->_layout('admin/v_tambah_siswa');
    }

    public function simpan_siswa() {
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[3]|is_unique[users.username]', array(
            'is_unique' => 'Username sudah digunakan! Gunakan username lain.',
            'min_length' => 'Username minimal 3 karakter.'
        ));

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/dashboard/tambah_siswa');
        } else {
            // Handle photo upload
            $foto_path = null;
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './assets/img/siswa/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['file_name']     = 'siswa_' . time();
                if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, true);
                
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('foto')) {
                    $foto_path = $this->upload->data('file_name');
                }
            }

            $kelas_lengkap = trim($this->input->post('tingkat')) . ' ' . trim($this->input->post('jurusan'));
            $data = [
                'username'     => trim($this->input->post('username')),
                'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'kelas'        => trim($kelas_lengkap),
                'alamat'       => $this->input->post('alamat'),
                'no_telepon'   => $this->input->post('no_telepon'),
                'role'         => 'siswa',
                'foto_path'    => $foto_path
            ];
            $this->db->insert('users', $data);
            $this->session->set_flashdata('success', 'Siswa berhasil ditambahkan');
            redirect('admin/dashboard/data_siswa');
        }
    }

    public function update_siswa() {
        $id = $this->input->post('id_user');
        $username_baru = trim($this->input->post('username'));
        
        $siswa_lama = $this->db->where('id_user', $id)->get('users')->row();
        $username_lama = $siswa_lama->username;
        
        if ($username_baru !== $username_lama) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[3]|is_unique[users.username]', array(
                'is_unique' => 'Username sudah digunakan! Gunakan username lain.',
                'min_length' => 'Username minimal 3 karakter.'
            ));
            
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect('admin/dashboard/data_siswa');
                return;
            }
        }

        // Handle photo upload
        $foto_path = $siswa_lama->foto_path; // Keep old photo by default
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path']   = './assets/img/siswa/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['file_name']     = 'siswa_' . time();
            if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, true);
            
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                // Delete old photo if it exists
                if (!empty($siswa_lama->foto_path) && file_exists('./assets/img/siswa/' . $siswa_lama->foto_path)) {
                    unlink('./assets/img/siswa/' . $siswa_lama->foto_path);
                }
                $foto_path = $this->upload->data('file_name');
            }
        }

        $kelas_lengkap = trim($this->input->post('tingkat')) . ' ' . trim($this->input->post('jurusan'));
        $data = [
            'username'     => $username_baru,
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'kelas'        => trim($kelas_lengkap),
            'alamat'       => $this->input->post('alamat'),
            'no_telepon'   => $this->input->post('no_telepon'),
            'foto_path'    => $foto_path
        ];
        if (!empty($this->input->post('password'))) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }
        $this->db->where('id_user', $id)->update('users', $data);
        $this->session->set_flashdata('success', 'Data siswa berhasil diupdate');
        redirect('admin/dashboard/data_siswa');
    }

    public function hapus_siswa($id) {
        $siswa = $this->db->get_where('users', ['id_user' => $id])->row();
        if ($siswa) {
            $data_sampah = [
                'id_user' => $siswa->id_user,
                'username' => $siswa->username,
                'password' => $siswa->password,
                'nama_lengkap' => $siswa->nama_lengkap,
                'kelas' => $siswa->kelas,
                'alamat' => $siswa->alamat,
                'no_telepon' => $siswa->no_telepon,
                'role' => $siswa->role,
                'dihapus_oleh' => $this->session->userdata('nama_lengkap')
            ];
            $this->db->insert('sampah_siswa', $data_sampah);
            $this->db->where('id_user', $id)->delete('users');
            $this->session->set_flashdata('success', 'Siswa berhasil dipindahkan ke sampah');
        }
        redirect('admin/dashboard/data_siswa');
    }

    public function sampah_siswa() {
        $data['sampah_siswa'] = $this->db->order_by('waktu_hapus', 'DESC')->get('sampah_siswa')->result();
        $this->_layout('admin/v_sampah_siswa', $data);
    }

    public function restore_siswa($id) {
        $sampah = $this->db->get_where('sampah_siswa', ['id_sampah' => $id])->row();
        if ($sampah) {
            $data_restore = [
                'id_user' => $sampah->id_user,
                'username' => $sampah->username,
                'password' => $sampah->password,
                'nama_lengkap' => $sampah->nama_lengkap,
                'kelas' => $sampah->kelas,
                'alamat' => $sampah->alamat,
                'no_telepon' => $sampah->no_telepon,
                'role' => $sampah->role
            ];
            $this->db->insert('users', $data_restore);
            $this->db->where('id_sampah', $id)->delete('sampah_siswa');
            $this->session->set_flashdata('success', 'Siswa berhasil direstore');
        }
        redirect('admin/dashboard/sampah_siswa');
    }

    public function hapus_siswa_permanen($id) {
        $this->db->where('id_sampah', $id)->delete('sampah_siswa');
        $this->session->set_flashdata('success', 'Siswa berhasil dihapus permanen');
        redirect('admin/dashboard/sampah_siswa');
    }

    public function cetak_kartu_siswa($id) {
        $data['siswa'] = $this->db->where('id_user', $id)->get('users')->row();
        if (!$data['siswa']) {
            show_404();
        }
        $this->load->view('admin/v_cetak_kartu_siswa', $data);
    }

    public function data_buku() {
        $data['buku'] = $this->db->get('buku')->result();
        $this->_layout('admin/v_kelola_buku', $data);
    }

    public function tambah_buku() {
        $this->_layout('admin/v_tambah_buku');
    }

    public function simpan_buku() {
        $config['upload_path']   = './assets/img/buku/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['file_name']     = 'book_' . time(); 
        if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, true);
        
        $this->load->library('upload', $config);
        $cover = $this->upload->do_upload('cover') ? $this->upload->data('file_name') : 'default.jpg';

        $data = [
            'judul' => $this->input->post('judul'), 'penulis' => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit'), 'tahun_terbit' => $this->input->post('tahun_terbit'), 'stok' => $this->input->post('stok'), 'cover' => $cover
        ];
        $this->db->insert('buku', $data);
        $this->session->set_flashdata('success', 'Buku berhasil ditambahkan');
        redirect('admin/dashboard/data_buku');
    }

    public function update_buku() {
        $data = [
            'judul' => $this->input->post('judul'), 'penulis' => $this->input->post('penulis'),
            'penerbit' => $this->input->post('penerbit'), 'tahun_terbit' => $this->input->post('tahun_terbit'), 'stok' => $this->input->post('stok')
        ];
        $this->db->where('id_buku', $this->input->post('id_buku'))->update('buku', $data);
        $this->session->set_flashdata('success', 'Buku berhasil diupdate');
        redirect('admin/dashboard/data_buku');
    }

    public function hapus_buku($id) {
        $buku = $this->db->get_where('buku', ['id_buku' => $id])->row();
        if ($buku) {
            $data_sampah = [
                'id_buku' => $buku->id_buku,
                'judul' => $buku->judul,
                'penulis' => $buku->penulis,
                'penerbit' => $buku->penerbit,
                'tahun_terbit' => $buku->tahun_terbit,
                'stok' => $buku->stok,
                'cover' => $buku->cover,
                'dihapus_oleh' => $this->session->userdata('nama_lengkap')
            ];
            $this->db->insert('sampah_buku', $data_sampah);
            $this->db->where('id_buku', $id)->delete('buku');
            $this->session->set_flashdata('success', 'Buku berhasil dipindahkan ke sampah');
        }
        redirect('admin/dashboard/data_buku');
    }

    public function sampah_buku() {
        $data['sampah_buku'] = $this->db->order_by('waktu_hapus', 'DESC')->get('sampah_buku')->result();
        $this->_layout('admin/v_sampah_buku', $data);
    }

    public function restore_buku($id) {
        $sampah = $this->db->get_where('sampah_buku', ['id_sampah' => $id])->row();
        if ($sampah) {
            $data_restore = [
                'id_buku' => $sampah->id_buku,
                'judul' => $sampah->judul,
                'penulis' => $sampah->penulis,
                'penerbit' => $sampah->penerbit,
                'tahun_terbit' => $sampah->tahun_terbit,
                'stok' => $sampah->stok,
                'cover' => $sampah->cover
            ];
            $this->db->insert('buku', $data_restore);
            $this->db->where('id_sampah', $id)->delete('sampah_buku');
            $this->session->set_flashdata('success', 'Buku berhasil direstore');
        }
        redirect('admin/dashboard/sampah_buku');
    }
    public function hapus_buku_permanen($id) {
        $sampah = $this->db->get_where('sampah_buku', ['id_sampah' => $id])->row();
        
        if ($sampah) {
            if ($sampah->cover != 'default.jpg' && file_exists('./assets/img/buku/' . $sampah->cover)) {
                unlink('./assets/img/buku/' . $sampah->cover);
            }
            $this->db->where('id_sampah', $id)->delete('sampah_buku');
            $this->session->set_flashdata('success', 'Buku beserta gambarnya berhasil dihapus permanen');
        }
        
        redirect('admin/dashboard/sampah_buku');
    }

    public function transaksi() {
        $filter_tingkatan = $this->input->get('filter_tingkatan');
        $filter_jurusan = $this->input->get('filter_jurusan');
        $filter_status = $this->input->get('filter_status');
        $keyword = $this->input->get('keyword');

        $this->db->select('transaksi.*, users.nama_lengkap as nama_siswa, users.kelas, users.username, users.alamat, buku.judul, buku.penulis, buku.penerbit, buku.cover');
        $this->db->from('transaksi')->join('users', 'transaksi.id_user = users.id_user', 'left')->join('buku', 'transaksi.id_buku = buku.id_buku', 'left');

        if (!empty($keyword)) $this->db->group_start()->like('users.nama_lengkap', $keyword)->or_like('buku.judul', $keyword)->group_end();
        if (!empty($filter_tingkatan) && !empty($filter_jurusan)) {
            $kelas_filter = $filter_tingkatan . ' ' . $filter_jurusan;
            $this->db->where('users.kelas', $kelas_filter);
        } elseif (!empty($filter_tingkatan)) {
            $this->db->like('users.kelas', $filter_tingkatan . ' ', 'after');
        } elseif (!empty($filter_jurusan)) {
            $this->db->like('users.kelas', ' ' . $filter_jurusan, 'before');
        }
        
        if (!empty($filter_status)) $this->db->where('transaksi.status', $filter_status);

        $data['transaksi_list'] = $this->db->order_by('id_transaksi', 'DESC')->get()->result();
        $data['kelas_list'] = $this->db->select('kelas')->where('role', 'siswa')->where('kelas IS NOT NULL')->distinct()->get('users')->result();
        $data['buku_ready'] = $this->db->get_where('buku', ['stok >' => 0])->result();
        $data['siswa_list'] = $this->db->get_where('users', ['role' => 'siswa'])->result();
        
        $data['keyword'] = $keyword; 
        $data['filter_tingkatan'] = $filter_tingkatan;
        $data['filter_jurusan'] = $filter_jurusan;
        $data['filter_status'] = $filter_status;
        $this->_layout('admin/v_transaksi', $data);
    }

    public function simpan_transaksi() {
        $id_buku = $this->input->post('id_buku');
        $id_user = $this->input->post('id_user');
        
        if (empty($id_buku) || empty($id_user)) {
            $this->session->set_flashdata('error', 'Pilih buku dan siswa terlebih dahulu!');
            redirect('admin/dashboard/transaksi_laporan');
            return;
        }

        $buku = $this->db->get_where('buku', ['id_buku' => $id_buku])->row();
        
        if ($buku->stok <= 0) {
            $this->session->set_flashdata('error', 'Stok buku habis!');
            redirect('admin/dashboard/transaksi_laporan');
        }
        
        $tgl_pinjam = date('Y-m-d H:i:s');
        $tgl_kembali = date('Y-m-d', strtotime('+7 days'));
        
        $this->db->insert('transaksi', [
            'id_buku' => $id_buku,
            'id_user' => $id_user,
            'tanggal_pinjam' => $tgl_pinjam,
            'tanggal_kembali' => $tgl_kembali,
            'status' => 'dipinjam'
        ]);
        $this->db->set('stok', 'stok-1', FALSE)->where('id_buku', $id_buku)->update('buku');
        $this->session->set_flashdata('success', 'Transaksi peminjaman berhasil');
        redirect('admin/dashboard/transaksi_laporan');
    }

    public function proses_kembali($id) {
        $t = $this->db->get_where('transaksi', ['id_transaksi' => $id])->row();
        if ($t && $t->status == 'dipinjam') {
            $this->db->where('id_transaksi', $id)->update('transaksi', ['status' => 'kembali', 'tanggal_pengembalian_asli' => date('Y-m-d H:i:s')]);
            $this->db->set('stok', 'stok+1', FALSE)->where('id_buku', $t->id_buku)->update('buku');
            $this->session->set_flashdata('success', 'Buku berhasil dikembalikan');
        }
        redirect('admin/dashboard/transaksi_laporan');
    }

    public function hapus_transaksi($id) {
        $this->db->where('id_transaksi', $id)->delete('transaksi');
        $this->session->set_flashdata('success', 'Transaksi berhasil dihapus');
        redirect('admin/dashboard/transaksi_laporan');
    }

    public function get_siswa_kelas() {
        header('Content-Type: application/json');
        $kelas = $this->input->get('kelas');
        
        if (empty($kelas)) {
            echo json_encode([]);
            return;
        }

        $siswa = $this->db->select('id_user, nama_lengkap, username, kelas')
                         ->where('role', 'siswa')
                         ->where('kelas', $kelas)
                         ->order_by('nama_lengkap', 'ASC')
                         ->get('users')
                         ->result_array();
        
        echo json_encode($siswa);
    }

    public function search_siswa() {
        header('Content-Type: application/json');
        $kelas = $this->input->get('kelas');
        $query = $this->input->get('query');
        
        if (empty($kelas) || empty($query)) {
            echo json_encode([]);
            return;
        }

        $siswa = $this->db->select('id_user, nama_lengkap, username, kelas')
                         ->where('role', 'siswa')
                         ->where('kelas', $kelas)
                         ->group_start()
                         ->like('nama_lengkap', $query)
                         ->or_like('username', $query)
                         ->group_end()
                         ->order_by('nama_lengkap', 'ASC')
                         ->get('users')
                         ->result_array();
        
        echo json_encode($siswa);
    }

    public function search_siswa_all() {
        header('Content-Type: application/json');
        $query = $this->input->get('query');
        
        if (empty($query)) {
            echo json_encode([]);
            return;
        }

        $siswa = $this->db->select('id_user, nama_lengkap, username, kelas')
                         ->where('role', 'siswa')
                         ->group_start()
                         ->like('nama_lengkap', $query)
                         ->or_like('username', $query)
                         ->group_end()
                         ->order_by('nama_lengkap', 'ASC')
                         ->get('users')
                         ->result_array();
        
        echo json_encode($siswa);
    }

    public function laporan() {
        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_siswa'] = $this->db->where('role', 'siswa')->count_all_results('users');
        $data['total_transaksi'] = $this->db->count_all('transaksi');
        $data['buku_dipinjam'] = $this->db->where('status', 'dipinjam')->count_all_results('transaksi');
        $data['buku_dikembalikan'] = $this->db->where('status', 'kembali')->count_all_results('transaksi');

        $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
        $this->db->from('transaksi');
        $this->db->where('YEAR(tanggal_pinjam)', date('Y'));
        $this->db->group_by('MONTH(tanggal_pinjam)');
        $data['laporan_bulanan'] = $this->db->get()->result();

        $this->_layout('admin/v_laporan_baru', $data);
    }

    public function transaksi_laporan() {
        $periode = $this->input->get('periode') ?? 'hari_ini';
        $tgl_awal = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $bulan_pilih = $this->input->get('bulan_pilih');
        $tahun_pilih = $this->input->get('tahun_pilih');
        $keyword = $this->input->get('keyword');
        $filter_status = $this->input->get('filter_status');

        $today = date('Y-m-d');
        if ($periode === 'hari_ini') {
            $date_start = $today;
            $date_end = $today;
        } elseif ($periode === 'minggu') {
            $date_start = date('Y-m-d', strtotime('-6 days'));
            $date_end = $today;
        } elseif ($periode === 'bulan') {
            $date_start = date('Y-m-01');
            $date_end = $today;
        } elseif ($periode === 'bulan_custom' && !empty($bulan_pilih) && !empty($tahun_pilih)) {
            $date_start = date('Y-m-01', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih));
            $date_end = date('Y-m-t', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih));
        } elseif ($periode === 'tahun') {
            $date_start = date('Y-01-01');
            $date_end = $today;
        } elseif ($periode === 'custom' && !empty($tgl_awal) && !empty($tgl_akhir)) {
            $date_start = $tgl_awal;
            $date_end = $tgl_akhir;
        } else {
            $periode = 'hari_ini';
            $date_start = $today;
            $date_end = $today;
        }

        $this->db->select('transaksi.*, users.nama_lengkap as nama_siswa, users.kelas, users.username, users.alamat, buku.judul, buku.penulis, buku.penerbit, buku.cover');
        $this->db->from('transaksi')
            ->join('users', 'transaksi.id_user = users.id_user', 'left')
            ->join('buku', 'transaksi.id_buku = buku.id_buku', 'left');
        $this->db->where('DATE(transaksi.tanggal_pinjam) >=', $date_start);
        $this->db->where('DATE(transaksi.tanggal_pinjam) <=', $date_end);

        if (!empty($keyword)) {
            $this->db->group_start()
                ->like('users.nama_lengkap', $keyword)
                ->or_like('buku.judul', $keyword)
                ->group_end();
        }

        if (!empty($filter_status)) {
            $this->db->where('transaksi.status', $filter_status);
        }

        $data['transaksi_list'] = $this->db->order_by('transaksi.id_transaksi', 'DESC')->get()->result();

        $this->db->select('COUNT(*) as total')
            ->from('transaksi')
            ->where('DATE(tanggal_pinjam) >=', $date_start)
            ->where('DATE(tanggal_pinjam) <=', $date_end);
        $total_transaksi_periode = $this->db->get()->row()->total;

        $this->db->select('COUNT(*) as total')
            ->from('transaksi')
            ->where('status', 'dipinjam')
            ->where('DATE(tanggal_pinjam) >=', $date_start)
            ->where('DATE(tanggal_pinjam) <=', $date_end);
        $buku_dipinjam_periode = $this->db->get()->row()->total;

        $this->db->select('COUNT(*) as total')
            ->from('transaksi')
            ->where('status', 'kembali')
            ->where('DATE(tanggal_pinjam) >=', $date_start)
            ->where('DATE(tanggal_pinjam) <=', $date_end);
        $buku_dikembalikan_periode = $this->db->get()->row()->total;

        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_siswa'] = $this->db->where('role', 'siswa')->count_all_results('users');
        
        $data['total_transaksi_periode'] = $total_transaksi_periode;
        $data['buku_dipinjam_periode'] = $buku_dipinjam_periode;
        $data['buku_dikembalikan_periode'] = $buku_dikembalikan_periode;

        $laporan_bulanan = [];
        if ($periode === 'bulan_custom' && !empty($bulan_pilih) && !empty($tahun_pilih)) {
            $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
            $this->db->from('transaksi');
            $this->db->where('MONTH(tanggal_pinjam)', $bulan_pilih);
            $this->db->where('YEAR(tanggal_pinjam)', $tahun_pilih);
            $this->db->group_by('MONTH(tanggal_pinjam)');
            $laporan_bulanan = $this->db->get()->result();
        } else {
            $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
            $this->db->from('transaksi');
            $this->db->where('YEAR(tanggal_pinjam)', date('Y'));
            $this->db->group_by('MONTH(tanggal_pinjam)');
            $laporan_bulanan = $this->db->get()->result();
        }
        $data['laporan_bulanan'] = $laporan_bulanan;

        $data['buku_ready'] = $this->db->get_where('buku', ['stok >' => 0])->result();
        $data['siswa_list'] = $this->db->get_where('users', ['role' => 'siswa'])->result();

        $data['periode'] = $periode;
        $data['tgl_awal'] = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['bulan_pilih'] = $bulan_pilih;
        $data['tahun_pilih'] = $tahun_pilih;
        $data['keyword'] = $keyword;
        $data['filter_status'] = $filter_status;
        $data['date_start'] = $date_start;
        $data['date_end'] = $date_end;

        $this->_layout('admin/v_transaksi_laporan', $data);
    }

    public function cetak_pdf_transaksi() {
        $filter_kelas = $this->input->get('filter_kelas');
        $filter_status = $this->input->get('filter_status');
        $keyword = $this->input->get('keyword');

        $this->db->select('transaksi.*, users.nama_lengkap as nama_siswa, users.kelas, buku.judul, buku.penulis, buku.penerbit');
        $this->db->from('transaksi')->join('users', 'transaksi.id_user = users.id_user', 'left')->join('buku', 'transaksi.id_buku = buku.id_buku', 'left');

        if (!empty($keyword)) {
            $this->db->group_start()->like('users.nama_lengkap', $keyword)->or_like('buku.judul', $keyword)->group_end();
        }
        if (!empty($filter_kelas)) {
            $this->db->where('users.kelas', $filter_kelas);
        }
        if (!empty($filter_status)) {
            $this->db->where('transaksi.status', $filter_status);
        }

        $data['transaksi_list'] = $this->db->order_by('id_transaksi', 'DESC')->get()->result();
        $this->load->view('admin/v_pdf_transaksi', $data);
    }

    public function cetak_pdf_laporan() {
        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_siswa'] = $this->db->where('role', 'siswa')->count_all_results('users');
        $data['total_transaksi'] = $this->db->count_all('transaksi');
        $data['buku_dipinjam'] = $this->db->where('status', 'dipinjam')->count_all_results('transaksi');
        $data['buku_dikembalikan'] = $this->db->where('status', 'kembali')->count_all_results('transaksi');

        $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
        $this->db->from('transaksi');
        $this->db->where('YEAR(tanggal_pinjam)', date('Y'));
        $this->db->group_by('MONTH(tanggal_pinjam)');
        $data['laporan_bulanan'] = $this->db->get()->result();

        $data['transaksi_list'] = $this->db->query("SELECT t.id_transaksi, u.nama_lengkap, u.kelas, b.judul, t.tanggal_pinjam, t.tanggal_kembali, t.status FROM transaksi t JOIN users u ON t.id_user = u.id_user JOIN buku b ON t.id_buku = b.id_buku ORDER BY t.id_transaksi DESC")->result();

        $this->load->view('admin/v_pdf_laporan', $data);
    }

    public function cetak_pdf_laporan_transaksi() {
        $periode = $this->input->get('periode') ?? 'hari_ini';
        $tgl_awal = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $bulan_pilih = $this->input->get('bulan_pilih');
        $tahun_pilih = $this->input->get('tahun_pilih');
        $keyword = $this->input->get('keyword');
        $filter_status = $this->input->get('filter_status');

        $today = date('Y-m-d');
        if ($periode === 'hari_ini') {
            $date_start = $today;
            $date_end = $today;
        } elseif ($periode === 'minggu') {
            $date_start = date('Y-m-d', strtotime('-6 days'));
            $date_end = $today;
        } elseif ($periode === 'bulan') {
            $date_start = date('Y-m-01');
            $date_end = $today;
        } elseif ($periode === 'bulan_custom' && !empty($bulan_pilih) && !empty($tahun_pilih)) {
            $date_start = date('Y-m-01', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih));
            $date_end = date('Y-m-t', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih));
        } elseif ($periode === 'tahun') {
            $date_start = date('Y-01-01');
            $date_end = $today;
        } elseif ($periode === 'custom' && !empty($tgl_awal) && !empty($tgl_akhir)) {
            $date_start = $tgl_awal;
            $date_end = $tgl_akhir;
        } else {
            $periode = 'hari_ini';
            $date_start = $today;
            $date_end = $today;
        }

        $this->db->select('transaksi.*, users.nama_lengkap as nama_siswa, users.kelas, buku.judul, buku.penulis, buku.penerbit');
        $this->db->from('transaksi')
            ->join('users', 'transaksi.id_user = users.id_user', 'left')
            ->join('buku', 'transaksi.id_buku = buku.id_buku', 'left');

        $this->db->where('DATE(transaksi.tanggal_pinjam) >=', $date_start);
        $this->db->where('DATE(transaksi.tanggal_pinjam) <=', $date_end);

        if (!empty($keyword)) {
            $this->db->group_start()
                ->like('users.nama_lengkap', $keyword)
                ->or_like('buku.judul', $keyword)
                ->group_end();
        }

        if (!empty($filter_status)) {
            $this->db->where('transaksi.status', $filter_status);
        }

        $data['transaksi_list'] = $this->db->order_by('transaksi.id_transaksi', 'DESC')->get()->result();

        $this->db->select('COUNT(*) as total')
            ->from('transaksi')
            ->where('DATE(tanggal_pinjam) >=', $date_start)
            ->where('DATE(tanggal_pinjam) <=', $date_end);
        $total_transaksi_periode = $this->db->get()->row()->total;

        $this->db->select('COUNT(*) as total')
            ->from('transaksi')
            ->where('status', 'dipinjam')
            ->where('DATE(tanggal_pinjam) >=', $date_start)
            ->where('DATE(tanggal_pinjam) <=', $date_end);
        $buku_dipinjam_periode = $this->db->get()->row()->total;

        $this->db->select('COUNT(*) as total')
            ->from('transaksi')
            ->where('status', 'kembali')
            ->where('DATE(tanggal_pinjam) >=', $date_start)
            ->where('DATE(tanggal_pinjam) <=', $date_end);
        $buku_dikembalikan_periode = $this->db->get()->row()->total;

        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_siswa'] = $this->db->where('role', 'siswa')->count_all_results('users');
        
        $data['total_transaksi_periode'] = $total_transaksi_periode;
        $data['buku_dipinjam_periode'] = $buku_dipinjam_periode;
        $data['buku_dikembalikan_periode'] = $buku_dikembalikan_periode;

        $laporan_bulanan = [];
        if ($periode === 'bulan_custom' && !empty($bulan_pilih) && !empty($tahun_pilih)) {
            $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
            $this->db->from('transaksi');
            $this->db->where('MONTH(tanggal_pinjam)', $bulan_pilih);
            $this->db->where('YEAR(tanggal_pinjam)', $tahun_pilih);
            $this->db->group_by('MONTH(tanggal_pinjam)');
            $laporan_bulanan = $this->db->get()->result();
        } else {
            $this->db->select('MONTH(tanggal_pinjam) as bulan, COUNT(*) as jumlah');
            $this->db->from('transaksi');
            $this->db->where('YEAR(tanggal_pinjam)', date('Y'));
            $this->db->group_by('MONTH(tanggal_pinjam)');
            $laporan_bulanan = $this->db->get()->result();
        }
        $data['laporan_bulanan'] = $laporan_bulanan;

        $data['periode'] = $periode;
        $data['date_start'] = $date_start;
        $data['date_end'] = $date_end;
        $data['bulan_pilih'] = $bulan_pilih;
        $data['tahun_pilih'] = $tahun_pilih;

        $this->load->view('admin/v_pdf_laporan_transaksi', $data);
    }

    public function export_laporan() {
        $this->load->dbutil(); $this->load->helper('file');
        $query = $this->db->query("SELECT t.id_transaksi, u.nama_lengkap, u.kelas, b.judul, t.tanggal_pinjam, t.tanggal_kembali, t.status FROM transaksi t JOIN users u ON t.id_user = u.id_user JOIN buku b ON t.id_buku = b.id_buku ORDER BY t.id_transaksi DESC");
        force_download('laporan_transaksi_' . date('Y-m-d') . '.csv', $this->dbutil->csv_from_result($query));
    }

    public function profil() {
    $id_user = $this->session->userdata('id_user');
    $data['user'] = $this->db->get_where('users', ['id_user' => $id_user])->row();
    
    // Memanggil folder admin, bukan siswa
    $this->_layout('admin/v_profil', $data);
}
}
?>