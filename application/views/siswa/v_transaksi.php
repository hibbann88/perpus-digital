<div class="container-fluid">
    <div class="mb-4">
        <h3 class="font-weight-bold" style="color: #0f2b3d;">Katalog & Transaksi Baru</h3>
        <p class="text-muted">Pilih buku yang ingin dipinjam</p>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('siswa/dashboard/transaksi'); ?>" method="get" class="d-flex gap-3">
                <div class="input-group flex-grow-1">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul buku atau penulis..." value="<?= $this->input->get('search'); ?>">
                </div>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
            </form>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            <?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Books Grid -->
    <div class="row">
        <?php if(!empty($buku)): ?>
            <?php foreach($buku as $b): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card book-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="book-cover mb-3">
                                <?php
                                $path_gambar = 'assets/img/buku/' . $b->cover;
                                if (!empty($b->cover) && file_exists(FCPATH . $path_gambar)) {
                                    $img_src = base_url($path_gambar);
                                } else {
                                    $img_src = "https://via.placeholder.com/500x700?text=No+Cover";
                                }
                                ?>
                                <img src="<?= $img_src; ?>" alt="Cover" class="img-fluid rounded">
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge <?= $b->stok > 0 ? 'badge-success' : 'badge-danger' ?>">
                                        <i class="fas fa-<?= $b->stok > 0 ? 'check-circle' : 'times-circle' ?> mr-1"></i>
                                        Stok: <?= $b->stok; ?>
                                    </span>
                                </div>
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
                                <div class="info-box mb-3">
                                    <p class="small text-dark mb-1"><strong>Informasi Pengembalian:</strong></p>
                                    <p class="small text-muted mb-0">
                                        Batas pinjam: <strong class="text-primary">7 hari</strong><br>
                                        Harus kembali: <strong class="text-primary"><?= date('d M Y', strtotime('+7 days')); ?></strong>
                                    </p>
                                </div>
                                <form action="<?= base_url('siswa/dashboard/pinjam_buku/'.$b->id_buku); ?>" method="post">
                                    <input type="hidden" name="tanggal_kembali" value="<?= date('Y-m-d', strtotime('+7 days')); ?>">
                                    <button type="submit" class="btn btn-primary btn-block"
                                        <?= $b->stok <= 0 ? 'disabled' : '' ?>
                                        onclick="return confirm('Konfirmasi pinjam buku: <?= addslashes($b->judul); ?>?')">
                                        <i class="fas fa-plus mr-2"></i>Pinjam Buku
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted mb-2">Buku tidak ditemukan</h4>
                    <p class="text-muted">Coba gunakan kata kunci pencarian yang berbeda.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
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
        height: 250px;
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

    .info-box {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-left: 4px solid #2c7da0;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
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

    .btn-primary:disabled {
        background: #6c757d;
        opacity: 0.6;
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-weight: 500;
    }

    .badge-success {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.2);
    }

    .badge-danger {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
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

    .alert {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 0.5rem;
    }

    .alert-danger {
        border-left: 4px solid #dc3545;
    }

    .alert-success {
        border-left: 4px solid #28a745;
    }
</style>
</