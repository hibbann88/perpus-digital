<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">
                <i class="fas fa-chart-pie mr-2 text-primary"></i>Transaksi & Laporan
            </h3>
            <p class="text-muted mb-0">Kelola transaksi dan lihat laporan statistik perpustakaan</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('index.php/admin/dashboard/cetak_pdf_laporan_transaksi') . '?' . http_build_query(array_filter(['periode' => $periode ?? '', 'tgl_awal' => $tgl_awal ?? '', 'tgl_akhir' => $tgl_akhir ?? '', 'bulan_pilih' => $bulan_pilih ?? '', 'tahun_pilih' => $tahun_pilih ?? '', 'keyword' => $keyword ?? '', 'filter_status' => $filter_status ?? ''])); ?>" class="btn btn-danger shadow-sm rounded-pill px-3">
                <i class="fas fa-file-pdf mr-2"></i>Cetak PDF
            </a>
            <button class="btn btn-primary shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
                <i class="fas fa-plus mr-2"></i>Tambah Transaksi
            </button>
        </div>
    </div>

    <!-- Filter Periode -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('index.php/admin/dashboard/transaksi_laporan'); ?>" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Filter Periode</label>
                    <select name="periode" class="form-control" id="filterPeriode" onchange="toggleCustomDate()">
                        <option value="hari_ini" <?= (isset($periode) && $periode == 'hari_ini') ? 'selected' : 'selected' ?>>Hari Ini</option>
                        <option value="minggu" <?= (isset($periode) && $periode == 'minggu') ? 'selected' : '' ?>>Minggu Ini (7 hari)</option>
                        <option value="bulan" <?= (isset($periode) && $periode == 'bulan') ? 'selected' : '' ?>>Bulan Ini</option>
                        <option value="bulan_custom" <?= (isset($periode) && $periode == 'bulan_custom') ? 'selected' : '' ?>>Pilih Bulan</option>
                        <option value="tahun" <?= (isset($periode) && $periode == 'tahun') ? 'selected' : '' ?>>Tahun Ini</option>
                        <option value="custom" <?= (isset($periode) && $periode == 'custom') ? 'selected' : '' ?>>Rentang Custom</option>
                    </select>
                </div>

                <!-- Pilih Bulan -->
                <div class="col-md-2" id="bulangDiv" style="<?= (isset($periode) && $periode == 'bulan_custom') ? '' : 'display:none;' ?>">
                    <label class="form-label fw-semibold">Bulan</label>
                    <select name="bulan_pilih" class="form-control">
                        <?php for($m = 1; $m <= 12; $m++): ?>
                            <option value="<?= $m ?>" <?= (isset($bulan_pilih) && $bulan_pilih == $m) ? 'selected' : (date('n') == $m ? 'selected' : '') ?>>
                                <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-1" id="tahunDiv" style="<?= (isset($periode) && $periode == 'bulan_custom') ? '' : 'display:none;' ?>">
                    <label class="form-label fw-semibold">Tahun</label>
                    <select name="tahun_pilih" class="form-control">
                        <?php for($y = date('Y') - 2; $y <= date('Y'); $y++): ?>
                            <option value="<?= $y ?>" <?= (isset($tahun_pilih) && $tahun_pilih == $y) ? 'selected' : (date('Y') == $y ? 'selected' : '') ?>>
                                <?= $y ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Custom Date Range -->
                <div class="col-md-2" id="customDateDiv" style="<?= (isset($periode) && $periode == 'custom') ? '' : 'display:none;' ?>">
                    <label class="form-label fw-semibold">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= isset($tgl_awal) ? $tgl_awal : '' ?>">
                </div>

                <div class="col-md-2" id="customDateDiv2" style="<?= (isset($periode) && $periode == 'custom') ? '' : 'display:none;' ?>">
                    <label class="form-label fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= isset($tgl_akhir) ? $tgl_akhir : '' ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Cari Transaksi</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Nama peminjam atau judul buku..." value="<?= isset($keyword) ? $keyword : '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Filter Status</label>
                    <select name="filter_status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" <?= (isset($filter_status) && $filter_status == 'dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="kembali" <?= (isset($filter_status) && $filter_status == 'kembali') ? 'selected' : '' ?>>Dikembalikan</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-info flex-fill">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="<?= base_url('index.php/admin/dashboard/transaksi_laporan'); ?>" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Buku</div>
                        <div class="stat-number"><?= number_format($total_buku, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-primary-light"><i class="fas fa-book text-primary"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Siswa</div>
                        <div class="stat-number"><?= number_format($total_siswa, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-success-light"><i class="fas fa-users text-success"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Total Transaksi</div>
                        <div class="stat-number"><?= number_format($total_transaksi_periode, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-warning-light"><i class="fas fa-exchange-alt text-warning"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Buku Dipinjam</div>
                        <div class="stat-number"><?= number_format($buku_dipinjam_periode, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-info-light"><i class="fas fa-hand-holding text-info"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-chart-line mr-2"></i>Laporan Bulanan <?= date('Y'); ?></h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-pie-chart mr-2"></i>Status Peminjaman (Periode Ini)</h5>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height:40vh; width:100%">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-list mr-2"></i>Daftar Transaksi</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 fw-semibold px-4 py-3">No</th>
                            <th class="border-0 fw-semibold px-4 py-3">Peminjam</th>
                            <th class="border-0 fw-semibold px-4 py-3">Buku</th>
                            <th class="border-0 fw-semibold px-4 py-3">Tanggal Pinjam</th>
                            <th class="border-0 fw-semibold px-4 py-3">Status</th>
                            <th class="border-0 fw-semibold px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($transaksi_list)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Tidak ada data transaksi</h5>
                                    <p class="text-muted mb-0">Belum ada riwayat peminjaman atau sesuai filter</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; foreach($transaksi_list as $t):
                                $tgl_pinjam = strtotime($t->tanggal_pinjam);
                                $tgl_kembali = !empty($t->tanggal_kembali) ? $t->tanggal_kembali : date('Y-m-d', strtotime('+7 days', $tgl_pinjam));
                                $tgl_jatuh_tempo = strtotime($tgl_kembali);
                                $tgl_hitung = ($t->status == 'kembali') ? strtotime(date('Y-m-d', strtotime($t->tanggal_pengembalian_asli))) : strtotime(date('Y-m-d'));
                                $terlambat = ($tgl_hitung > $tgl_jatuh_tempo) ? floor(($tgl_hitung - $tgl_jatuh_tempo) / 86400) : 0;
                                $denda = $terlambat * 1000;
                            ?>
                            <tr>
                                <td class="px-4 py-3 align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle-sm mr-3">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark"><?= $t->nama_siswa; ?></div>
                                            <small class="text-muted">Kelas <?= $t->kelas; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div>
                                        <div class="fw-semibold text-dark mb-1"><?= $t->judul; ?></div>
                                        <small class="text-muted">ID: <?= $t->id_transaksi; ?></small>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div>
                                        <div class="text-dark"><?= date('d M Y', strtotime($t->tanggal_pinjam)); ?></div>
                                        <small class="text-muted">Jatuh tempo: <?= date('d M Y', $tgl_jatuh_tempo); ?></small>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <?php if($t->status == 'dipinjam'): ?>
                                        <?php if($terlambat > 0): ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Terlambat (<?= $terlambat ?> hari)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock mr-1"></i>Dipinjam
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle mr-1"></i>Dikembalikan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $t->id_transaksi ?>" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if($t->status == 'dipinjam'): ?>
                                            <a href="<?= base_url('index.php/admin/dashboard/proses_kembali/'.$t->id_transaksi) ?>" class="btn btn-sm btn-outline-success" onclick="return confirm('Konfirmasi pengembalian buku?')" title="Kembalikan">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('index.php/admin/dashboard/hapus_transaksi/'.$t->id_transaksi) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus transaksi ini?')" title="Hapus">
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

    <!-- Detail Modals -->
    <?php if(!empty($transaksi_list)): ?>
        <?php foreach($transaksi_list as $t): ?>
            <?php
                $tgl_pinjam = strtotime($t->tanggal_pinjam);
                $tgl_kembali = !empty($t->tanggal_kembali) ? $t->tanggal_kembali : date('Y-m-d', strtotime('+7 days', $tgl_pinjam));
                $tgl_jatuh_tempo = strtotime($tgl_kembali);
                $selisih_hari = max(0, ceil(($tgl_jatuh_tempo - $tgl_pinjam) / 86400));
                $terlambat = ($t->status == 'dipinjam' && strtotime(date('Y-m-d')) > $tgl_jatuh_tempo) ? ceil((strtotime(date('Y-m-d')) - $tgl_jatuh_tempo) / 86400) : 0;
                $denda = $terlambat * 5000;
            ?>
            <div class="modal fade" id="detailModal<?= $t->id_transaksi ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-info-circle mr-2"></i>Detail Transaksi
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-user fa-2x text-primary mb-2"></i>
                                            <h6 class="fw-bold mb-1">Peminjam</h6>
                                            <p class="mb-1"><?= $t->nama_siswa; ?></p>
                                            <small class="text-muted">Kelas <?= $t->kelas; ?></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-book fa-2x text-success mb-2"></i>
                                            <h6 class="fw-bold mb-1">Buku</h6>
                                            <p class="mb-1"><?= $t->judul; ?></p>
                                            <small class="text-muted">ID: <?= $t->id_transaksi; ?></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-calendar-plus fa-2x text-info mb-2"></i>
                                            <h6 class="fw-bold mb-1">Tanggal Pinjam</h6>
                                            <p class="mb-0"><?= date('d M Y', $tgl_pinjam); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-calendar-times fa-2x text-warning mb-2"></i>
                                            <h6 class="fw-bold mb-1">Jatuh Tempo</h6>
                                            <p class="mb-0"><?= date('d M Y', $tgl_jatuh_tempo); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card border-0 <?= ($denda > 0) ? 'bg-danger text-white' : 'bg-success text-white' ?>">
                                        <div class="card-body text-center">
                                            <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                                            <h6 class="fw-bold mb-1">Status Pembayaran</h6>
                                            <h4 class="mb-1">Rp <?= number_format($denda, 0, ',', '.'); ?></h4>
                                            <?php if($terlambat > 0): ?>
                                                <small>Terlambat: <?= $terlambat ?> hari</small>
                                            <?php else: ?>
                                                <small>Tepat waktu</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Add Transaction Modal -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-plus mr-2"></i>Tambah Transaksi Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('index.php/admin/dashboard/simpan_transaksi'); ?>" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Buku Selection -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Pilih Buku</label>
                            <select name="id_buku" class="form-control" required>
                                <option value="">-- Pilih Buku --</option>
                                <?php foreach($buku_ready as $b): ?>
                                    <option value="<?= $b->id_buku; ?>"><?= $b->judul; ?> (Stok: <?= $b->stok; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Cari Siswa -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Cari Siswa</label>
                            <div class="input-group">
                                <input type="text" id="search_siswa_modal_laporan" class="form-control" placeholder="Ketik nama atau username siswa..." onkeyup="searchSiswaModalLaporan(this.value)" autocomplete="off">
                                <span class="input-group-text" id="search_loading_modal_laporan" style="display:none;">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </span>
                            </div>
                            <div id="siswa_results_modal_laporan" class="list-group mt-2" style="max-height: 250px; overflow-y: auto;"></div>
                        </div>

                        <!-- Selected Siswa -->
                        <div class="col-md-12" id="selected_siswa_section_modal_laporan" style="display:none;">
                            <div class="alert alert-success alert-dismissible fade show">
                                <strong><i class="fas fa-check-circle mr-2"></i>Siswa Terpilih:</strong> 
                                <span id="selected_siswa_name_modal_laporan" class="font-weight-bold"></span> 
                                <span id="selected_siswa_kelas_modal_laporan" class="badge badge-info ml-2"></span>
                                <button type="button" class="close" onclick="clearSiswaResultsModalLaporan()" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <input type="hidden" name="id_user" id="id_user_modal_laporan" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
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
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
    }

    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: #0f2b3d;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .bg-primary-light {
        background-color: rgba(44, 125, 160, 0.1);
    }

    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1);
    }

    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
    }

    .bg-info-light {
        background-color: rgba(23, 162, 184, 0.1);
    }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 0.75rem;
    }

    .avatar-circle-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(44, 125, 160, 0.1);
    }

    .table thead {
        background-color: #f8f9fa;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }

    /* Select2 Custom Styling */
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        border-color: #dee2e6;
    }
    
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 1.5;
        color: #212529;
    }
    
    .select2-container--bootstrap-5 .select2-dropdown {
        border-radius: 0.5rem;
        border-color: #dee2e6;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #2c7da0;
    }
    
    .modal .select2-container {
        width: 100% !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    function toggleCustomDate() {
        const periode = document.getElementById('filterPeriode').value;
        const customDateDiv = document.getElementById('customDateDiv');
        const customDateDiv2 = document.getElementById('customDateDiv2');
        const bulangDiv = document.getElementById('bulangDiv');
        const tahunDiv = document.getElementById('tahunDiv');
        
        customDateDiv.style.display = 'none';
        customDateDiv2.style.display = 'none';
        bulangDiv.style.display = 'none';
        tahunDiv.style.display = 'none';
        
        if (periode === 'custom') {
            customDateDiv.style.display = 'block';
            customDateDiv2.style.display = 'block';
        } else if (periode === 'bulan_custom') {
            bulangDiv.style.display = 'block';
            tahunDiv.style.display = 'block';
        }
    }

    // Reset modal saat ditutup
    document.getElementById('modalAdd').addEventListener('hidden.bs.modal', function() {
        clearSiswaResultsModalLaporan();
        document.querySelector('select[name="id_buku"]').value = '';
    });

    // Chart Bulanan
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    const monthlyData = <?= json_encode(array_column($laporan_bulanan, 'jumlah')); ?>;
    const monthlyLabels = <?= json_encode(array_map(function($item) { return date('F', mktime(0, 0, 0, $item->bulan, 1)); }, $laporan_bulanan)); ?>;

    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Jumlah Transaksi',
                data: monthlyData,
                borderColor: '#2c7da0',
                backgroundColor: 'rgba(44, 125, 160, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // Chart Status
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Dipinjam', 'Dikembalikan'],
            datasets: [{
                data: [<?= $buku_dipinjam_periode; ?>, <?= $buku_dikembalikan_periode; ?>],
                backgroundColor: ['#ffc107', '#28a745'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Search Siswa Modal Laporan
    var searchTimeoutLaporan;

    function searchSiswaModalLaporan(query) {
        clearTimeout(searchTimeoutLaporan);
        
        if (query.trim().length < 1) {
            clearSiswaResultsModalLaporan();
            return;
        }

        document.getElementById("search_loading_modal_laporan").style.display = "inline-block";
        
        searchTimeoutLaporan = setTimeout(function() {
            fetch("<?= base_url('admin/dashboard/search_siswa_all') ?>?query=" + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    document.getElementById("search_loading_modal_laporan").style.display = "none";
                    
                    var resultsDiv = document.getElementById("siswa_results_modal_laporan");
                    resultsDiv.innerHTML = '';

                    if (data.length > 0) {
                        data.forEach(function(siswa) {
                            var button = document.createElement("button");
                            button.type = "button";
                            button.className = "list-group-item list-group-item-action";
                            
                            var nameHtml = "<strong>" + highlightMatchLaporan(siswa.nama_lengkap, query) + "</strong>";
                            var otherHtml = " <small class=\"text-muted\">(" + siswa.username + ") - " + siswa.kelas + "</small>";
                            
                            button.innerHTML = nameHtml + otherHtml;
                            button.onclick = function(e) {
                                e.preventDefault();
                                selectSiswaModalLaporan(siswa.id_user, siswa.nama_lengkap, siswa.kelas);
                            };
                            resultsDiv.appendChild(button);
                        });
                    } else {
                        var item = document.createElement("div");
                        item.className = "list-group-item text-muted";
                        item.innerHTML = "<em>Tidak ada siswa yang ditemukan dengan pencarian: \"" + escapeHtmlLaporan(query) + "\"</em>";
                        resultsDiv.appendChild(item);
                    }
                })
                .catch(error => {
                    console.error("Search error:", error);
                    document.getElementById("search_loading_modal_laporan").style.display = "none";
                    var resultsDiv = document.getElementById("siswa_results_modal_laporan");
                    resultsDiv.innerHTML = '<div class="list-group-item text-danger"><em>Error saat mencari siswa</em></div>';
                });
        }, 300);
    }

    function highlightMatchLaporan(text, query) {
        var regex = new RegExp("(" + escapeRegexLaporan(query) + ")", "gi");
        return text.replace(regex, "<mark>$1</mark>");
    }

    function escapeHtmlLaporan(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function escapeRegexLaporan(text) {
        return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function clearSiswaResultsModalLaporan() {
        document.getElementById("siswa_results_modal_laporan").innerHTML = '';
        document.getElementById("selected_siswa_section_modal_laporan").style.display = "none";
        document.getElementById("search_siswa_modal_laporan").value = "";
        document.getElementById("id_user_modal_laporan").value = "";
        document.getElementById("search_loading_modal_laporan").style.display = "none";
    }

    function selectSiswaModalLaporan(id_user, nama_lengkap, kelas) {
        document.getElementById("id_user_modal_laporan").value = id_user;
        document.getElementById("selected_siswa_name_modal_laporan").textContent = nama_lengkap;
        document.getElementById("selected_siswa_kelas_modal_laporan").textContent = kelas;
        document.getElementById("selected_siswa_section_modal_laporan").style.display = "block";
        document.getElementById("siswa_results_modal_laporan").innerHTML = '';
        document.getElementById("search_siswa_modal_laporan").value = nama_lengkap;
        document.getElementById("search_loading_modal_laporan").style.display = "none";
    }

    // Clear siswa selection when book is changed
    var bukuSelectLaporan = document.querySelector('div#modalAdd select[name="id_buku"]');
    if (bukuSelectLaporan) {
        bukuSelectLaporan.addEventListener('change', function() {
            clearSiswaResultsModalLaporan();
        });
    }
</script>