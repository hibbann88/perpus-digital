<div class="container-fluid">
    <div class="mb-4">
        <h3 class="font-weight-bold" style="color: #0f2b3d;">Dashboard Siswa</h3>
        <p class="text-muted">Selamat datang! Berikut ringkasan aktivitas perpustakaan Anda.</p>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Buku Tersedia</div>
                        <div class="stat-number">
                            <?php
                            $this->db->where('stok >', 0);
                            echo $this->db->count_all_results('buku');
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-success-light">
                        <i class="fas fa-book text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Riwayat</div>
                        <div class="stat-number"><?= number_format($total_riwayat, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-info-light">
                        <i class="fas fa-history text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Buku Favorit</div>
                        <?php
                        $this->db->select('buku.judul, COUNT(*) as total');
                        $this->db->from('transaksi');
                        $this->db->join('buku', 'transaksi.id_buku = buku.id_buku');
                        $this->db->where('transaksi.id_user', $this->session->userdata('id_user'));
                        $this->db->group_by('transaksi.id_buku');
                        $this->db->order_by('total', 'DESC');
                        $this->db->limit(1);
                        $fav = $this->db->get()->row();
                        ?>
                        <div class="stat-number" title="<?= $fav ? $fav->judul : '-'; ?>">
                            <?php
                            echo $fav ? htmlspecialchars(substr($fav->judul, 0, 18)) . (strlen($fav->judul) > 18 ? '...' : '') : '-';
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-warning-light">
                        <i class="fas fa-heart text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Buku Populer dan Pengumuman -->
    <div class="row g-4">
        <!-- Buku Populer -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star mr-2 text-warning"></i> Buku Populer
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php
                        $this->db->select('buku.*, COUNT(transaksi.id_buku) as total_pinjam');
                        $this->db->from('buku');
                        $this->db->join('transaksi', 'buku.id_buku = transaksi.id_buku', 'left');
                        $this->db->where('buku.stok >', 0);
                        $this->db->group_by('buku.id_buku');
                        $this->db->order_by('total_pinjam', 'DESC');
                        $this->db->limit(6);
                        $buku_populer = $this->db->get()->result();
                        ?>

                        <?php if(empty($buku_populer)): ?>
                            <div class="col-12 text-center py-5">
                                <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data buku</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($buku_populer as $buku): ?>
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="book-card-small">
                                        <div class="d-flex">
                                            <div class="book-cover-small flex-shrink-0">
                                                <?php if($buku->cover && file_exists('./assets/img/buku/' . $buku->cover)): ?>
                                                    <img src="<?= base_url('assets/img/buku/' . $buku->cover); ?>" alt="Cover" class="img-fluid rounded">
                                                <?php else: ?>
                                                    <div class="no-cover-small">
                                                        <i class="fas fa-book"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="ml-3 flex-grow-1">
                                                <h6 class="mb-1 font-weight-bold" style="font-size: 0.85rem;"><?= htmlspecialchars(substr($buku->judul, 0, 25)) . (strlen($buku->judul) > 25 ? '...' : ''); ?></h6>
                                                <p class="text-muted small mb-1"><?= htmlspecialchars(substr($buku->penulis, 0, 20)); ?></p>
                                                <div class="d-flex justify-content-between align-items-center mt-2">
                                                    <span class="badge badge-success" style="font-size: 0.7rem; padding: 0.25rem 0.6rem;">Stok: <?= $buku->stok; ?></span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-chart-line mr-1"></i><?= $buku->total_pinjam; ?>x
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengumuman (Tetap / Tidak Hilang) -->
        <div class="col-lg-4">
            <div class="card sticky-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bullhorn mr-2 text-danger"></i> Pengumuman
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Peraturan Peminjaman (Tetap) -->
                    <div class="announcement-box mb-3">
                        <div class="d-flex align-items-start">
                            <div class="announcement-icon mr-3">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <div>
                                <h6 class="font-weight-bold mb-2">Peraturan Peminjaman</h6>
                                <ul class="mb-0 pl-3" style="font-size: 0.8rem;">
                                    <li>Maksimal pinjam <strong>7 hari</strong></li>
                                    <li>Denda <strong>Rp 2.000</strong> per hari keterlambatan</li>
                                    <li>Kembalikan buku tepat waktu</li>
                                    <li>Jaga kebersihan dan kerapihan buku</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Info Penting (Tetap) -->
                    <div class="announcement-box mb-0">
                        <div class="d-flex align-items-start">
                            <div class="announcement-icon mr-3">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <h6 class="font-weight-bold mb-2">Info Penting</h6>
                                <ul class="mb-0 pl-3" style="font-size: 0.8rem;">
                                    <li>Pinjam buku melalui menu <strong>Pinjam Buku</strong></li>
                                    <li>Cek riwayat peminjaman secara berkala</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Stat Card Styles */
    .stat-card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .stat-title {
        font-size: 0.75rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a2a3a;
        margin-bottom: 0;
        line-height: 1.2;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .bg-success-light { background: rgba(40, 167, 69, 0.1); }
    .bg-info-light { background: rgba(23, 162, 184, 0.1); }
    .bg-warning-light { background: rgba(255, 193, 7, 0.1); }

    /* Card Styles */
    .card {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .card-header {
        background: #ffffff;
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 1.25rem;
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a2a3a;
    }

    .card-body {
        padding: 1.25rem;
    }

    /* Book Card Styles */
    .book-card-small {
        background: #f8f9fa;
        border-radius: 0.75rem;
        padding: 0.85rem;
        transition: all 0.3s ease;
        height: 100%;
    }

    .book-card-small:hover {
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .book-cover-small {
        width: 55px;
        height: 75px;
        border-radius: 0.5rem;
        overflow: hidden;
        background: #e9ecef;
    }

    .book-cover-small img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .no-cover-small {
        width: 100%;
        height: 100%;
        background: #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #adb5bd;
        font-size: 1.2rem;
    }

    /* Announcement Box Styles (Tetap/Tidak Hilang) */
    .announcement-box {
        background: #f8f9fa;
        border-radius: 0.75rem;
        padding: 1rem;
        transition: all 0.3s ease;
    }

    .announcement-box:hover {
        background: #f1f3f5;
    }

    .announcement-icon {
        width: 40px;
        height: 40px;
        background: #e9ecef;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc3545;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .announcement-box ul li {
        color: #495057;
        margin-bottom: 0.35rem;
        line-height: 1.4;
    }

    .announcement-box ul li strong {
        color: #1a2a3a;
    }

    /* Badge Styles */
    .badge-success {
        background: #28a745;
        color: white;
        font-weight: 500;
    }

    /* Sticky untuk pengumuman (tetap terlihat saat scroll) */
    .sticky-card {
        position: sticky;
        top: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-number {
            font-size: 1.4rem;
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        
        .sticky-card {
            position: relative;
            top: 0;
        }
        
        .book-cover-small {
            width: 50px;
            height: 70px;
        }
    }
</style>