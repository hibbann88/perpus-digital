<div class="container-fluid px-0">
    <div class="mb-4 mt-2">
        <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">
            <i class="fas fa-user-circle mr-2 text-primary"></i>Profil Saya
        </h3>
        <p class="text-muted mb-0">Kelola informasi data diri dan keamanan akun Anda</p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-lg">
            <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-lg">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-lg text-center" style="background: rgba(255,255,255,0.95);">
                <div class="card-body py-5">
                    
                    <?php 
                        // SISTEM PENDETEKSI FOTO PINTAR
                        $foto_tampil = 'default_profil.jpg'; // Setelan awal
                        
                        // Cek apakah data foto ada di DB DAN file fisiknya benar-benar ada di folder
                        if (!empty($user->foto_path) && file_exists('./assets/img/profil/' . $user->foto_path)) {
                            $foto_tampil = $user->foto_path;
                        }
                    ?>

                    <div class="position-relative d-inline-block mb-3">
                        <img src="<?= base_url('assets/img/profil/' . $foto_tampil); ?>" 
                             class="rounded-circle border border-light shadow-sm bg-white" 
                             style="width: 150px; height: 150px; object-fit: cover;" alt="Foto Profil">
                        
                        <?php if ($foto_tampil != 'default_profil.jpg'): ?>
                            <div class="mt-3">
                                <a href="<?= base_url('siswa/dashboard/hapus_foto'); ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus foto dan kembali ke profil default?')">
                                   <i class="fas fa-trash-alt mr-1"></i> Hapus Foto
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h5 class="font-weight-bold text-dark mb-1"><?= htmlspecialchars($user->nama_lengkap); ?></h5>
                    <p class="text-muted mb-3"><i class="fas fa-id-badge mr-2"></i><?= htmlspecialchars($user->username); ?></p>
                    <span class="badge bg-info px-3 py-2 rounded-pill font-weight-normal" style="font-size: 0.9rem;">
                        Siswa Kelas <?= htmlspecialchars($user->kelas); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-lg" style="background: rgba(255,255,255,0.95);">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="font-weight-bold text-primary"><i class="fas fa-edit mr-2"></i>Edit Informasi Profil</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('siswa/dashboard/update_profil'); ?>" method="POST" enctype="multipart/form-data">
                        
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="text-muted font-weight-bold small">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user->nama_lengkap); ?>" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="text-muted font-weight-bold small">Nomor Telepon</label>
                                <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($user->no_telepon); ?>">
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="text-muted font-weight-bold small">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($user->alamat); ?></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-muted font-weight-bold small">Ganti Foto Profil <span class="text-info font-weight-normal">(Opsional)</span></label>
                            <input type="file" name="foto_path" class="form-control" accept="image/png, image/jpeg, image/jpg">
                            <small class="text-muted mt-1 d-block">Format: JPG/PNG/JPEG. Ukuran maksimal: 2MB.</small>
                        </div>

                        <hr class="mb-4">

                        <h6 class="font-weight-bold text-danger mb-3"><i class="fas fa-lock mr-2"></i>Keamanan Akun</h6>
                        <div class="form-group mb-4">
                            <label class="text-muted font-weight-bold small">Ganti Password <span class="text-info font-weight-normal">(Biarkan kosong jika tidak ingin mengganti)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Ketik password baru di sini...">
                        </div>

                        <div class="text-end mt-4">
                            <a href="<?= base_url('auth/logout'); ?>" class="btn btn-outline-danger px-4 me-2" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
                                <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm rounded-pill"><i class="fas fa-save mr-2"></i>Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>