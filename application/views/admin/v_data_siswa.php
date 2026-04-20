<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">Kelola Siswa</h3>
            <p class="text-muted mb-0">Daftar dan kelola data siswa perpustakaan</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/dashboard/sampah_siswa'); ?>" class="btn btn-warning">
                <i class="fas fa-trash mr-2"></i>Sampah 
            </a>
            <a href="<?= base_url('admin/dashboard/tambah_siswa'); ?>" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Tambah Siswa
            </a>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('admin/dashboard/data_siswa'); ?>" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Cari Siswa</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Nama atau username..." value="<?= isset($keyword) ? $keyword : '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tingkatan</label>
                    <select name="filter_tingkatan" class="form-control" id="filter_tingkatan">
                        <option value="">Semua Tingkatan</option>
                        <option value="X" <?= (isset($filter_tingkatan) && $filter_tingkatan == 'X') ? 'selected' : '' ?>>X</option>
                        <option value="XI" <?= (isset($filter_tingkatan) && $filter_tingkatan == 'XI') ? 'selected' : '' ?>>XI</option>
                        <option value="XII" <?= (isset($filter_tingkatan) && $filter_tingkatan == 'XII') ? 'selected' : '' ?>>XII</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jurusan</label>
                    <select name="filter_jurusan" class="form-control" id="filter_jurusan">
                        <option value="">Semua Jurusan</option>
                        <option value="TJKT" <?= (isset($filter_jurusan) && $filter_jurusan == 'TJKT') ? 'selected' : '' ?>>TJKT</option>
                        <option value="PPLG" <?= (isset($filter_jurusan) && $filter_jurusan == 'PPLG') ? 'selected' : '' ?>>PPLG</option>
                        <option value="AKL" <?= (isset($filter_jurusan) && $filter_jurusan == 'AKL') ? 'selected' : '' ?>>AKL</option>
                        <option value="MPLB" <?= (isset($filter_jurusan) && $filter_jurusan == 'MPLB') ? 'selected' : '' ?>>MPLB</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-info flex-fill">
                            <i class="fas fa-search mr-1"></i>Cari
                        </button>
                        <a href="<?= base_url('admin/dashboard/data_siswa'); ?>" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 fw-semibold px-4 py-3">No</th>
                            <th class="border-0 fw-semibold px-4 py-3">Nama Lengkap</th>
                            <th class="border-0 fw-semibold px-4 py-3">Username</th>
                            <th class="border-0 fw-semibold px-4 py-3">Kelas</th>
                            <th class="border-0 fw-semibold px-4 py-3">No. Telepon</th>
                            <th class="border-0 fw-semibold px-4 py-3">Alamat</th>
                            <th class="border-0 fw-semibold px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($siswa)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Tidak ada data siswa</h5>
                                    <p class="text-muted mb-0">Belum ada siswa yang terdaftar atau sesuai filter</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; foreach($siswa as $s): ?>
                            <tr>
                                <td class="px-4 py-3 align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle-sm mr-3">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark"><?= $s->nama_lengkap ?></div>
                                            <small class="text-muted">ID: <?= $s->id_user ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <span class="badge bg-light text-dark">@<?= $s->username ?></span>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <span class="badge bg-primary"><?= $s->kelas ?: 'Belum ditentukan' ?></span>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <?= (property_exists($s, 'no_telepon') ? $s->no_telepon : '') ?: '-' ?>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <span title="<?= $s->alamat ?>"><?= strlen($s->alamat) > 30 ? substr($s->alamat, 0, 30) . '...' : ($s->alamat ?: '-') ?></span>
                                </td>
                                <td class="px-4 py-3 align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editSiswa<?= $s->id_user ?>" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('admin/dashboard/cetak_kartu_siswa/'.$s->id_user) ?>" class="btn btn-sm btn-outline-primary" target="_blank" title="Cetak Kartu Siswa">
                                            <i class="fas fa-id-card"></i>
                                        </a>
                                        <a href="<?= base_url('admin/dashboard/hapus_siswa/'.$s->id_user) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus siswa <?= $s->nama_lengkap ?>?')" title="Hapus">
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

    <?php if(!empty($siswa)): ?>
        <?php foreach($siswa as $s): ?>
            <!-- Edit Modal -->
            <div class="modal fade" id="editSiswa<?= $s->id_user ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-edit mr-2"></i>Edit Siswa
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="<?= base_url('admin/dashboard/update_siswa') ?>" method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="id_user" value="<?= $s->id_user ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Username</label>
                                        <input type="text" name="username" class="form-control" value="<?= $s->username ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nama Lengkap</label>
                                        <input type="text" name="nama_lengkap" class="form-control" value="<?= $s->nama_lengkap ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Kelas</label>
                                        <div class="row">
                                            <div class="col-6">
                                                <select name="tingkat" class="form-control" required>
                                                    <option value="">Tingkat</option>
                                                    <?php
                                                    $tingkat_options = ['X', 'XI', 'XII'];
                                                    $current_kelas = explode(' ', $s->kelas);
                                                    $current_tingkat = $current_kelas[0] ?? '';
                                                    foreach($tingkat_options as $tingkat): ?>
                                                        <option value="<?= $tingkat ?>" <?= ($current_tingkat == $tingkat) ? 'selected' : '' ?>><?= $tingkat ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <select name="jurusan" class="form-control" required>
                                                    <option value="">Jurusan</option>
                                                    <?php
                                                    $jurusan_options = ['TJKT', 'PPLG', 'AKL', 'MPLB'];
                                                    $current_jurusan = $current_kelas[1] ?? '';
                                                    foreach($jurusan_options as $jurusan): ?>
                                                        <option value="<?= $jurusan ?>" <?= ($current_jurusan == $jurusan) ? 'selected' : '' ?>><?= $jurusan ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">No. Telepon</label>
                                        <input type="text" name="no_telepon" class="form-control" value="<?= property_exists($s, 'no_telepon') ? $s->no_telepon : '' ?>" placeholder="Masukkan nomor telepon">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Password Baru (Opsional)</label>
                                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Alamat (Opsional)</label>
                                        <textarea name="alamat" class="form-control" rows="3"><?= $s->alamat ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning">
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
    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .card-body {
        padding: 1.5rem;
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

    .avatar-circle-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(15, 43, 61, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.75rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #2c7da0;
        box-shadow: 0 0 0 3px rgba(44, 125, 160, 0.1);
    }

    .btn {
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-warning:hover, .btn-outline-danger:hover {
        transform: translateY(-1px);
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-weight: 500;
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tingkatanSelect = document.getElementById('filter_tingkatan');
    const jurusanSelect = document.getElementById('filter_jurusan');
    
    const jurusanData = {
        'X': ['TJKT', 'PPLG', 'AKL', 'MPLB'],
        'XI': ['TJKT', 'PPLG', 'AKL', 'MPLB'],
        'XII': ['TJKT', 'PPLG', 'AKL', 'MPLB']
    };
    
    function updateJurusanOptions() {
        const selectedTingkatan = tingkatanSelect.value;
        jurusanSelect.innerHTML = '<option value="">Semua Jurusan</option>';
        
        if (selectedTingkatan && jurusanData[selectedTingkatan]) {
            jurusanData[selectedTingkatan].forEach(function(jurusan) {
                const option = document.createElement('option');
                option.value = jurusan;
                option.textContent = jurusan;
                if ('<?= $filter_jurusan ?>' === jurusan) {
                    option.selected = true;
                }
                jurusanSelect.appendChild(option);
            });
        } else {
            const allJurusan = ['TJKT', 'PPLG', 'AKL', 'MPLB'];
            allJurusan.forEach(function(jurusan) {
                const option = document.createElement('option');
                option.value = jurusan;
                option.textContent = jurusan;
                if ('<?= $filter_jurusan ?>' === jurusan) {
                    option.selected = true;
                }
                jurusanSelect.appendChild(option);
            });
        }
    }
    
    tingkatanSelect.addEventListener('change', updateJurusanOptions);
    
    updateJurusanOptions();
});
</script>