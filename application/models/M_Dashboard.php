<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Dashboard extends CI_Model {

    public function getDashboardData() {
        $data['total_buku'] = $this->db->count_all('buku');
        $data['total_siswa'] = $this->db->where('role', 'siswa')->from('users')->count_all_results();
        $data['total_pinjam'] = $this->db->where('status', 'dipinjam')->from('transaksi')->count_all_results();
        
        $data['total_pengembalian_bulan_ini'] = $this->_getCurrentMonthReturns();
        $data['total_peminjaman_bulan_ini'] = $this->_getCurrentMonthBorrows();
        $data['persentase_ketercapaian'] = $this->_getAchievementPercentage();
        $data['buku_terpopuler'] = $this->_getMostPopularBooks(5);
        $data['siswa_teraktif'] = $this->_getMostActiveStudents(5);
        
        $data['chart_months'] = $this->_getLast12Months();
        $data['chart_borrow'] = $this->_getMonthlyBorrowData(12);
        
        $data['borrow_trend'] = $this->_getBorrowTrend();
        $data['return_trend'] = $this->_getReturnTrend();
        
        $categories_data = $this->_getBookCategories();
        $data['categories'] = $categories_data['labels'];
        $data['category_counts'] = $categories_data['data'];
        
        $data['kelas_labels'] = $this->_getClassLabels();
        $data['kelas_borrow_counts'] = $this->_getClassBorrowCounts();
        
        $data['weekly_days'] = $this->_getWeeklyDays();
        $data['weekly_borrows'] = $this->_getWeeklyBorrows();

        return $data;
    }

    private function _getLast12Months() {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $months[] = date('M Y', strtotime("-$i months"));
        }
        return $months;
    }

    private function _getMonthlyBorrowData($months = 12) {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $query = $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE YEAR(tanggal_pinjam) = ? AND MONTH(tanggal_pinjam) = ?", [date('Y', strtotime($date)), date('m', strtotime($date))]);
            $data[] = (int) $query->row()->total;
        }
        return $data;
    }

    private function _getBorrowTrend() {
        $data = []; $current_year = date('Y');
        for ($month = 1; $month <= 12; $month++) {
            $query = $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE YEAR(tanggal_pinjam) = ? AND MONTH(tanggal_pinjam) = ?", [$current_year, $month]);
            $data[] = (int) $query->row()->total;
        }
        return $data;
    }

    private function _getReturnTrend() {
        $data = []; $current_year = date('Y');
        for ($month = 1; $month <= 12; $month++) {
            $query = $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE YEAR(tanggal_kembali) = ? AND MONTH(tanggal_kembali) = ? AND tanggal_kembali IS NOT NULL AND status = 'kembali'", [$current_year, $month]);
            $data[] = (int) $query->row()->total;
        }
        return $data;
    }

    private function _getCurrentMonthBorrows() {
        return (int) $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE MONTH(tanggal_pinjam) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_pinjam) = YEAR(CURRENT_DATE())")->row()->total;
    }

    private function _getCurrentMonthReturns() {
        return (int) $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE MONTH(tanggal_kembali) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_kembali) = YEAR(CURRENT_DATE()) AND status = 'kembali'")->row()->total;
    }

    private function _getAchievementPercentage() {
        $target = 500;
        $total = (int) $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE YEAR(tanggal_pinjam) = YEAR(CURRENT_DATE())")->row()->total;
        return $target > 0 ? min(100, round(($total / $target) * 100)) : 0;
    }

    private function _getMostPopularBooks($limit = 5) {
        return $this->db->select('buku.judul, COUNT(transaksi.id_transaksi) as total')->from('transaksi')->join('buku', 'transaksi.id_buku = buku.id_buku')->group_by('transaksi.id_buku')->order_by('total', 'DESC')->limit($limit)->get()->result();
    }

    private function _getMostActiveStudents($limit = 5) {
        return $this->db->select('users.nama_lengkap, users.kelas, COUNT(transaksi.id_transaksi) as total')->from('transaksi')->join('users', 'transaksi.id_user = users.id_user')->where('users.role', 'siswa')->group_by('transaksi.id_user')->order_by('total', 'DESC')->limit($limit)->get()->result();
    }

    private function _getBookCategories() {
        $query = $this->db->query("SELECT CASE WHEN buku.judul LIKE '%pemrograman%' OR buku.judul LIKE '%coding%' THEN 'Teknologi' WHEN buku.judul LIKE '%novel%' OR buku.judul LIKE '%cerita%' THEN 'Fiksi' WHEN buku.judul LIKE '%sejarah%' THEN 'Sejarah' WHEN buku.judul LIKE '%sains%' OR buku.judul LIKE '%fisika%' THEN 'Sains' ELSE 'Lainnya' END as kategori, COUNT(transaksi.id_transaksi) as total FROM transaksi JOIN buku ON transaksi.id_buku = buku.id_buku GROUP BY kategori ORDER BY total DESC");
        $result = $query->result();
        if (count($result) > 0) {
            $categories = []; $counts = [];
            foreach ($result as $row) { $categories[] = $row->kategori; $counts[] = (int) $row->total; }
            return ['labels' => $categories, 'data' => $counts];
        }
        return ['labels' => ['Fiksi', 'Lainnya', 'Teknologi', 'Sains', 'Sejarah'], 'data' => [0, 0, 0, 0, 0]];
    }

    private function _getClassLabels() {
        $query = $this->db->select('kelas')->where('role', 'siswa')->distinct()->get('users');
        $labels = [];
        foreach ($query->result() as $row) { if (!empty($row->kelas)) $labels[] = $row->kelas; }
        return !empty($labels) ? $labels : ['X-RPL', 'XI-RPL', 'XII-RPL', 'X-TJKT', 'XI-TJKT'];
    }

    private function _getClassBorrowCounts() {
        $query = $this->db->query("SELECT users.kelas, COUNT(transaksi.id_transaksi) as total FROM transaksi JOIN users ON transaksi.id_user = users.id_user WHERE users.role = 'siswa' AND users.kelas IS NOT NULL AND users.kelas != '' GROUP BY users.kelas ORDER BY total DESC");
        $counts = [];
        foreach ($query->result() as $row) { $counts[] = (int) $row->total; }
        return !empty($counts) ? $counts : [12, 8, 15, 6, 10];
    }

    private function _getWeeklyDays() {
        return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    }

    private function _getWeeklyBorrows() {
        $data = [];
        for ($i = 0; $i < 7; $i++) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $data[] = (int) $this->db->query("SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal_pinjam) = ?", [$date])->row()->total;
        }
        return array_reverse($data);
    }

    public function get_semua_statistik() {
        return $this->getDashboardData();
    }
}
?>