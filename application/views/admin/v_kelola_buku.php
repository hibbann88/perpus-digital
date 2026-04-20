<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">Kelola Buku</h3>
            <p class="text-muted mb-0">Koleksi dan manajemen buku perpustakaan</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/dashboard/sampah_buku'); ?>" class="btn btn-warning">
                <i class="fas fa-trash mr-2"></i>Sampah
            </a>
            <a href="<?= base_url('admin/dashboard/tambah_buku'); ?>" class="btn btn-success">
                <i class="fas fa-plus mr-2"></i>Tambah Buku
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Buku</div>
                        <div class="stat-number"><?= count($buku); ?></div>
                    </div>
                    <div class="stat-icon bg-primary-light">
                        <i class="fas fa-book text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Buku Tersedia</div>
                        <div class="stat-number">
                            <?php
                            $tersedia = 0;
                            foreach($buku as $b) {
                                if($b->stok > 0) $tersedia++;
                            }
                            echo $tersedia;
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-success-light">
                        <i class="fas fa-check-circle text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Stok Habis</div>
                        <div class="stat-number">
                            <?php
                            $habis = 0;
                            foreach($buku as $b) {
                                if($b->stok <= 0) $habis++;
                            }
                            echo $habis;
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-danger-light">
                        <i class="fas fa-exclamation-triangle text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Stok</div>
                        <div class="stat-number">
                            <?php
                            $total_stok = 0;
                            foreach($buku as $b) {
                                $total_stok += $b->stok;
                            }
                            echo $total_stok;
                            ?>
                        </div>
                    </div>
                    <div class="stat-icon bg-info-light">
                        <i class="fas fa-cubes text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 fw-semibold px-4 py-3">No</th>
                            <th class="border-0 fw-semibold px-4 py-3">Cover</th>
                            <th class="border-0 fw-semibold px-4 py-3">Judul Buku</th>
                            <th class="border-0 fw-semibold px-4 py-3">Penulis</th>
                            <th class="border-0 fw-semibold px-4 py-3">Penerbit</th>
                            <th class="border-0 fw-semibold px-4 py-3">Stok</th>
                            <th class="border-0 fw-semibold px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($buku)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Belum ada data buku</h5>
                                    <p class="text-muted mb-0">Tambah buku pertama untuk memulai koleksi</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; foreach($buku as $b): ?>
                            <tr>
                                <td class="px-4 py-3 align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="book-cover-table">
                                        <?php if($b->cover && file_exists('./assets/img/buku/' . $b->cover)): ?>
                                            <img src="<?= base_url('assets/img/buku/' . $b->cover); ?>" alt="Cover" class="img-fluid rounded">
                                        <?php else: ?>
                                            <div class="no-cover-table">
                                                <i class="fas fa-book text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div>
                                        <div class="fw-semibold text-dark mb-1"><?= $b->judul; ?></div>
                                        <small class="text-muted">ID: <?= $b->id_buku; ?></small>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <span class="text-dark"><?= $b->penulis; ?></span>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <span class="text-dark"><?= $b->penerbit; ?></span>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <?php if($b->stok > 10): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle mr-1"></i><?= $b->stok; ?> tersedia
                                        </span>
                                    <?php elseif($b->stok > 0): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-exclamation-triangle mr-1"></i><?= $b->stok; ?> tersedia
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle mr-1"></i>Habis
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editBuku<?= $b->id_buku ?>" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('admin/dashboard/hapus_buku/'.$b->id_buku) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus buku: <?= addslashes($b->judul); ?>?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if(!empty($buku)): ?>
        <?php foreach($buku as $b): ?>
            <!-- Edit Modal -->
            <div class="modal fade" id="editBuku<?= $b->id_buku ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-edit mr-2"></i>Edit Buku
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="<?= base_url('admin/dashboard/update_buku') ?>" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="id_buku" value="<?= $b->id_buku ?>">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Judul Buku</label>
                                        <input type="text" name="judul" class="form-control" value="<?= $b->judul ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Stok</label>
                                        <input type="number" name="stok" class="form-control" value="<?= $b->stok ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Penulis</label>
                                        <input type="text" name="penulis" class="form-control" value="<?= $b->penulis ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Penerbit</label>
                                        <input type="text" name="penerbit" class="form-control" value="<?= $b->penerbit ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Cover Buku (Opsional)</label>
                                        <input type="file" name="cover" class="form-control" accept="image/*">
                                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah cover</small>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-save mr-1"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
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
    .bg-success-light { background: rgba(40, 167, 69, 0.1); }
    .bg-danger-light { background: rgba(220, 53, 69, 0.1); }
    .bg-info-light { background: rgba(23, 162, 184, 0.1); }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .table th {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dee2e6;
    }

    .table td {
        vertical-align: middle;
        border: none;
        border-bottom: 1px solid #f8f9fa;
    }

    .book-cover-table {
        width: 60px;
        height: 80px;
        border-radius: 0.5rem;
        overflow: hidden;
        background: #f8f9fa;
    }

    .book-cover-table img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .no-cover-table {
        width: 100%;
        height: 100%;
        background: #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-weight: 500;
    }

    .btn {
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-info:hover, .btn-outline-danger:hover {
        transform: translateY(-1px);
    }

    .modal-content {
        border-radius: 1rem;
        border: none;
    }

    .modal-header {
        border-radius: 1rem 1rem 0 0;
        border-bottom: none;
        padding: 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
        padding: 1.5rem;
    }
</style>