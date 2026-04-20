<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h4 class="font-weight-bold text-dark mb-1">
                <i class="fas fa-trash-restore text-danger mr-2"></i>Sampah Buku
            </h4>
            <p class="text-muted small mb-0">Data buku yang telah dihapus sementara</p>
        </div>
        <a href="<?= base_url('admin/dashboard/data_buku'); ?>" class="btn btn-outline-secondary btn-sm shadow-sm rounded-pill px-3">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Kelola Buku
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle mr-2"></i> <?= $this->session->flashdata('success'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
            <h6 class="m-0 font-weight-bold" style="color: #0f2b3d;">Daftar Buku Terhapus</h6>
            <span class="badge badge-danger badge-pill px-3 py-2"><?= count($sampah_buku); ?> Item</span>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th width="5%" class="text-center py-3">No</th>
                            <th width="10%" class="py-3">Cover</th>
                            <th width="30%" class="py-3">Judul Buku</th>
                            <th width="20%" class="py-3">Penulis</th>
                            <th width="15%" class="py-3 text-center">Stok Sisa</th>
                            <th width="20%" class="text-center py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sampah_buku)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                                        <h6 class="text-muted">Tidak ada buku di keranjang sampah</h6>
                                        <p class="small text-muted mb-0">Buku yang kamu hapus akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($sampah_buku as $buku): ?>
                                <tr>
                                    <td class="text-center align-middle font-weight-bold text-muted"><?= $no++; ?></td>
                                    <td class="align-middle">
                                        <img src="<?= base_url('assets/img/buku/' . $buku->cover); ?>" alt="Cover" class="img-thumbnail" style="width: 45px; height: 60px; object-fit: cover; border-radius: 8px;">
                                    </td>
                                    <td class="align-middle">
                                        <span class="font-weight-bold text-dark"><?= htmlspecialchars($buku->judul); ?></span><br>
                                        <small class="text-muted">Penerbit: <?= htmlspecialchars($buku->penerbit); ?></small>
                                    </td>
                                    <td class="align-middle text-muted"><?= htmlspecialchars($buku->penulis); ?></td>
                                    <td class="align-middle text-center">
                                        <span class="badge badge-info px-2 py-1"><?= htmlspecialchars($buku->stok); ?> Tersedia</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('admin/dashboard/restore_buku/'.$buku->id_sampah); ?>" 
                                           class="btn btn-success btn-sm rounded-pill shadow-sm mr-1" 
                                           onclick="return confirm('Kembalikan buku ini ke perpustakaan?');"
                                           title="Restore">
                                            <i class="fas fa-undo-alt"></i>
                                        </a>
                                        <a href="<?= base_url('admin/dashboard/hapus_buku_permanen/'.$buku->id_sampah); ?>" 
                                           class="btn btn-danger btn-sm rounded-pill shadow-sm" 
                                           onclick="return confirm('PERINGATAN! Buku akan dihapus permanen. Lanjutkan?');"
                                           title="Hapus Permanen">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-muted small py-3" style="border-top: 1px solid #f0f2f5;">
            <i class="fas fa-info-circle text-primary mr-1"></i> Data di keranjang sampah tidak akan tampil di halaman utama siswa.
        </div>
    </div>
</div>