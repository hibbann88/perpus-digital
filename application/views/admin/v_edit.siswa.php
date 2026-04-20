<div class="container-fluid py-4">
    <div class="card shadow border-0">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Edit Data Siswa: <?= $siswa->nama_lengkap ?></h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/dashboard/update_siswa') ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_user" value="<?= $siswa->id_user ?>">
                
                <div class="row">
                    <div class="col-md-6 border-right">
                        <h6 class="font-weight-bold text-info">Akses Login</h6>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= $siswa->username ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
                        </div>
                        <div class="form-group">
                            <label>Foto Siswa</label>
                            <?php if (!empty($siswa->foto_path)): ?>
                                <div class="mb-2">
                                    <img src="<?= base_url('assets/img/siswa/' . $siswa->foto_path) ?>" alt="Foto <?= $siswa->nama_lengkap ?>" class="img-thumbnail" style="max-width: 150px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="form-text text-muted">Format: JPG, PNG, GIF (Opsional)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-info">Data Identitas</h6>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= $siswa->nama_lengkap ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input type="text" name="no_telepon" class="form-control" value="<?= $siswa->no_telepon ?? '' ?>" placeholder="Nomor Telepon">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tingkat</label>
                            <select name="tingkat" class="form-control" required>
                                <option value="">-- Pilih Tingkat --</option>
                                <?php 
                                    $tingkatan = ['X', 'XI', 'XII'];
                                    $selected_tingkat = explode(' ', $siswa->kelas)[0] ?? '';
                                    foreach($tingkatan as $t): 
                                ?>
                                    <option value="<?= $t ?>" <?= ($selected_tingkat == $t) ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jurusan</label>
                            <select name="jurusan" class="form-control" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <?php 
                                    $jurusan = ['RPL', 'TJKT', 'AKL', 'PPLG', 'MPLB'];
                                    $selected_jurusan = explode(' ', $siswa->kelas)[1] ?? '';
                                    foreach($jurusan as $j): 
                                ?>
                                    <option value="<?= $j ?>" <?= ($selected_jurusan == $j) ? 'selected' : '' ?>><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= $siswa->alamat ?></textarea>
                </div>
                <hr>
                <div class="text-right">
                    <a href="<?= base_url('admin/dashboard/data_siswa') ?>" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-info text-white px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>