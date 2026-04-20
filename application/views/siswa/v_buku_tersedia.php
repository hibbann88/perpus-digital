<div class="container-fluid">
    <div class="mb-4">
        <h3 class="font-weight-bold" style="color: #0f2b3d;">Buku Tersedia</h3>
        <p class="text-muted">Koleksi buku yang dapat dipinjam</p>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="d-flex gap-3">
                <div class="input-group flex-grow-1">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul, penulis, atau penerbit..." value="<?= $this->input->get('search'); ?>">
                </div>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Buku</div>
                        <div class="stat-number">
                            <?php
                            $this->db->where('stok >', 0);
                            echo $this->db->count_all_results('buku');
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-primary-light">
                        <i class="fas fa-book text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Buku Populer</div>
                        <div class="stat-number">
                            <?php
                            $this->db->select('buku.judul, COUNT(*) as total');
                            $this->db->from('transaksi');
                            $this->db->join('buku', 'transaksi.id_buku = buku.id_buku');
                            $this->db->group_by('transaksi.id_buku');
                            $this->db->order_by('total', 'DESC');
                            $this->db->limit(1);
                            $populer = $this->db->get()->row();
                            echo $populer ? htmlspecialchars(substr($populer->judul, 0, 15)) . '...' : '-';
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-warning-light">
                        <i class="fas fa-star text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Kategori</div>
                        <div class="stat-number">
                            <?php
                            $this->db->select('COUNT(DISTINCT penerbit) as total');
                            $this->db->from('buku');
                            $this->db->where('stok >', 0);
                            $kategori = $this->db->get()->row();
                            echo $kategori ? $kategori->total : 0;
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-info-light">
                        <i class="fas fa-tags text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    <div class="row">
        <?php if(empty($buku)): ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted mb-2">Tidak ada buku tersedia</h4>
                    <p class="text-muted">Semua buku sedang dipinjam atau belum ada data buku.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach($buku as $b): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card book-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="book-cover mb-3">
                                <?php if($b->cover && file_exists('./assets/img/buku/' . $b->cover)): ?>
                                    <img src="<?= base_url('assets/img/buku/' . $b->cover); ?>" alt="Cover" class="img-fluid rounded">
                                <?php else: ?>
                                    <div class="no-cover">
                                        <i class="fas fa-book fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="card-title font-weight-bold text-truncate mb-2" title="<?= $b->judul; ?>">
                                    <?= $b->judul; ?>
                                </h6>
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-user mr-1"></i> <?= $b->penulis; ?>
                                </p>
                                <p class="card-text text-muted small mb-3">
                                    <i class="fas fa-building mr-1"></i> <?= $b->penerbit; ?>
                                </p>
                            </div>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle mr-1"></i>Stok: <?= $b->stok; ?>
                                    </span>
                                    <small class="text-muted">
                                        ID: <?= $b->id_buku; ?>
                                    </small>
                                </div>
                                <a href="<?= base_url('siswa/dashboard/transaksi?id_buku=' . $b->id_buku); ?>" class="btn btn-primary btn-block">
                                    <i class="fas fa-plus mr-2"></i>Pinjam Buku
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .stat-title {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #0f2b3d;
        margin-bottom: 0;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .bg-primary-light { background: rgba(0, 123, 255, 0.1); }
    .bg-warning-light { background: rgba(255, 193, 7, 0.1); }
    .bg-info-light { background: rgba(23, 162, 184, 0.1); }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .book-card {
        overflow: hidden;
    }

    .book-cover {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .book-card:hover .book-cover img {
        transform: scale(1.05);
    }

    .no-cover {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #adb5bd;
    }

    .btn-primary {
        background: #0f2b3d;
        border: none;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: #1f4e6e;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(15, 43, 61, 0.3);
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-weight: 500;
    }

    .input-group-text {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-right: none;
    }

    .form-control {
        border-left: none;
        border: 1px solid #dee2e6;
    }

    .form-control:focus {
        border-color: #2c7da0;
        box-shadow: 0 0 0 0.2rem rgba(44, 125, 160, 0.25);
    }
</style>