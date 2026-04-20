<div class="container-fluid px-0">
    <div class="mb-4 mt-2">
        <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">
            <i class="fas fa-user-shield mr-2 text-danger"></i>Profil Administrator
        </h3>
        <p class="text-muted mb-0">Informasi akun manajemen sistem Baca.in</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-lg text-center" style="background: rgba(255,255,255,0.95);">
                <div class="card-body py-5">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="<?= base_url('assets/img/profil/default_profil.jpg'); ?>" 
                             class="rounded-circle border border-danger shadow-sm bg-white" 
                             style="width: 150px; height: 150px; object-fit: cover;" alt="Foto Admin">
                        <div class="mt-3">
                            <span class="badge bg-secondary rounded-pill px-3 py-2">
                                <i class="fas fa-lock mr-1"></i> Foto Profil Terkunci
                            </span>
                        </div>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-1"><?= htmlspecialchars($user->nama_lengkap); ?></h5>
                    <p class="text-muted mb-0 font-weight-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.8rem;">
                        <i class="fas fa-user-tag mr-2 text-danger"></i><?= $user->role; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-lg" style="background: rgba(255,255,255,0.95);">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="font-weight-bold text-dark"><i class="fas fa-info-circle mr-2 text-primary"></i>Detail Akun</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4 border-bottom pb-2">
                        <div class="col-sm-4 text-muted font-weight-bold small text-uppercase">Username</div>
                        <div class="col-sm-8 font-weight-bold text-dark"><?= htmlspecialchars($user->username); ?></div>
                    </div>
                    <div class="row mb-4 border-bottom pb-2">
                        <div class="col-sm-4 text-muted font-weight-bold small text-uppercase">Nama Lengkap</div>
                        <div class="col-sm-8 text-dark"><?= htmlspecialchars($user->nama_lengkap); ?></div>
                    </div>
                    <div class="row mb-4 border-bottom pb-2">
                        <div class="col-sm-4 text-muted font-weight-bold small text-uppercase">Tingkat Akses</div>
                        <div class="col-sm-8">
                            <span class="badge bg-danger">Full System Access</span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted font-weight-bold small text-uppercase">Terakhir Login</div>
                        <div class="col-sm-8 text-muted italic">Sesi Aktif Sekarang</div>
                    </div>
                    
                    <div class="alert alert-warning border-0 shadow-none mb-0 mt-5" style="background-color: #fff9e6; border-left: 4px solid #ffc107 !important;">
                        <div class="d-flex">
                            <i class="fas fa-exclamation-triangle mt-1 mr-3 text-warning"></i>
                            <div>
                                <h6 class="font-weight-bold mb-1">Proteksi Keamanan Admin</h6>
                                <p class="small mb-0 text-dark">Data profil Administrator hanya dapat diubah melalui akses basis data langsung oleh Database Administrator (DBA) untuk mencegah perubahan identitas yang tidak sah.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 pb-4 text-end">
                    <a href="<?= base_url('index.php/admin/dashboard'); ?>" class="btn btn-light px-4 rounded-pill mr-2">Kembali</a>
                    <a href="<?= base_url('index.php/auth/logout'); ?>" class="btn btn-danger px-4 rounded-pill shadow-sm" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
                        <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>