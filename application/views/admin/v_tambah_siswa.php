<div class="container-fluid py-4">
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5><i class="fas fa-exclamation-circle"></i> Error!</h5>
            <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Siswa Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/dashboard/simpan_siswa') ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 border-right">
                        <h6 class="font-weight-bold text-primary">Akses Login</h6>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                        </div>
                        <div class="form-group">
                            <label>Foto Siswa</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="form-text text-muted">Format: JPG, PNG, GIF (Opsional)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-primary">Data Identitas</h6>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap siswa..." required>
                        </div>
                        <div class="form-group">
                            <label>Kelas & Jurusan</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <select name="tingkat" class="form-control" required>
                                        <option value="">- Pilih Tingkat -</option>
                                        <option value="X">X</option>
                                        <option value="XI">XI</option>
                                        <option value="XII">XII</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select name="jurusan" class="form-control" required>
                                        <option value="">- Pilih Jurusan -</option>
                                        <option value="TJKT">TJKT</option>
                                        <option value="PPLG">PPLG</option>
                                        <option value="AKL">AKL</option>
                                        <option value="MPLB">MPLB</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control" placeholder="Masukkan nomor telepon...">
                        </div>
                    </div>
                </div>
                <div class="form-group mt-3">
                    <label>Alamat Lengkap (Opsional)</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat tinggal siswa..."></textarea>
                </div>
                <hr>
                <div class="text-right">
                    <a href="<?= base_url('admin/dashboard/data_siswa') ?>" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>
</div>