<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h4 class="font-weight-bold text-dark mb-1">
                <i class="fas fa-trash-restore text-danger mr-2"></i>Sampah Siswa
            </h4>
            <p class="text-muted small mb-0">Data siswa yang telah dihapus sementara</p>
        </div>
        <a href="<?= base_url('admin/dashboard/data_siswa'); ?>" class="btn btn-outline-secondary btn-sm shadow-sm rounded-pill px-3">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Kelola Siswa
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
            <h6 class="m-0 font-weight-bold" style="color: #0f2b3d;">Daftar Siswa Terhapus</h6>
            <span class="badge badge-danger badge-pill px-3 py-2"><?= count($sampah_siswa); ?> Item</span>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th width="5%" class="text-center py-3">No</th>
                            <th width="20%" class="py-3">Username</th>
                            <th width="25%" class="py-3">Nama Lengkap</th>
                            <th width="15%" class="py-3">Kelas</th>
                            <th width="15%" class="py-3 text-center">No Telepon</th>
                            <th width="20%" class="text-center py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sampah_siswa)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-user-slash fa-3x text-light mb-3"></i>
                                        <h6 class="text-muted">Tidak ada data siswa di keranjang sampah</h6>
                                        <p class="small text-muted mb-0">Siswa yang kamu hapus akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($sampah_siswa as $siswa): ?>
                                <tr>
                                    <td class="text-center align-middle font-weight-bold text-muted"><?= $no++; ?></td>
                                    
                                    <td class="align-middle font-weight-bold text-dark" style="font-family: monospace; font-size: 1.1em;">
                                        <?= htmlspecialchars($siswa->username ?? '-'); ?>
                                    </td>
                                    
                                    <td class="align-middle">
                                        <?= htmlspecialchars($siswa->nama_lengkap ?? '-'); ?>
                                    </td>
                                    
                                    <td class="align-middle">
                                        <?= htmlspecialchars($siswa->kelas ?? '-'); ?>
                                    </td>
                                    
                                    <td class="align-middle text-center">
                                        <span class="badge badge-light px-2 py-1 border text-dark">
                                            <?= (property_exists($siswa, 'no_telepon') && !empty($siswa->no_telepon)) ? htmlspecialchars($siswa->no_telepon) : '-'; ?>
                                        </span>
                                    </td>
                                    
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('admin/dashboard/restore_siswa/'.$siswa->id_sampah); ?>" 
                                           class="btn btn-success btn-sm rounded-pill shadow-sm mr-1" 
                                           onclick="return confirm('Kembalikan siswa ini ke daftar aktif?');"
                                           title="Restore">
                                            <i class="fas fa-undo-alt"></i>
                                        </a>
                                        <a href="<?= base_url('admin/dashboard/hapus_siswa_permanen/'.$siswa->id_sampah); ?>" 
                                           class="btn btn-danger btn-sm rounded-pill shadow-sm" 
                                           onclick="return confirm('PERINGATAN! Data siswa akan dihapus permanen. Lanjutkan?');"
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
            <i class="fas fa-info-circle text-primary mr-1"></i> Akun siswa di keranjang sampah dinonaktifkan sementara dan tidak dapat melakukan login.
        </div>
    </div>
</div>