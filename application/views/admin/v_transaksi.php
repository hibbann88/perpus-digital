<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">Kelola Transaksi</h3>
            <p class="text-muted mb-0">Riwayat peminjaman dan pengembalian buku</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('index.php/admin/dashboard/cetak_pdf_transaksi') . '?' . http_build_query(array_filter(['keyword' => $keyword ?? '', 'filter_kelas' => $filter_kelas ?? '', 'filter_status' => $filter_status ?? ''])); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-file-pdf mr-2"></i>Cetak PDF
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
                <i class="fas fa-plus mr-2"></i>Tambah Transaksi
            </button>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('index.php/admin/dashboard/transaksi'); ?>" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cari Transaksi</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Nama peminjam atau judul buku..." value="<?= isset($keyword) ? $keyword : '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Tingkatan</label>
                    <select name="filter_tingkatan" class="form-control">
                        <option value="">Semua</option>
                        <option value="X" <?= (isset($filter_tingkatan) && $filter_tingkatan == 'X') ? 'selected' : '' ?>>X</option>
                        <option value="XI" <?= (isset($filter_tingkatan) && $filter_tingkatan == 'XI') ? 'selected' : '' ?>>XI</option>
                        <option value="XII" <?= (isset($filter_tingkatan) && $filter_tingkatan == 'XII') ? 'selected' : '' ?>>XII</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Jurusan</label>
                    <select name="filter_jurusan" class="form-control">
                        <option value="">Semua</option>
                        <option value="TJKT" <?= (isset($filter_jurusan) && $filter_jurusan == 'TJKT') ? 'selected' : '' ?>>TJKT</option>
                        <option value="PPLG" <?= (isset($filter_jurusan) && $filter_jurusan == 'PPLG') ? 'selected' : '' ?>>PPLG</option>
                        <option value="AKL" <?= (isset($filter_jurusan) && $filter_jurusan == 'AKL') ? 'selected' : '' ?>>AKL</option>
                        <option value="MPLB" <?= (isset($filter_jurusan) && $filter_jurusan == 'MPLB') ? 'selected' : '' ?>>MPLB</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Filter Status</label>
                    <select name="filter_status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" <?= (isset($filter_status) && $filter_status == 'dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="kembali" <?= (isset($filter_status) && $filter_status == 'kembali') ? 'selected' : '' ?>>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-info flex-fill">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="<?= base_url('index.php/admin/dashboard/transaksi'); ?>" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card">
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
                                <input type="text" id="search_siswa_modal" class="form-control" placeholder="Ketik nama atau username siswa..." onkeyup="searchSiswaModal(this.value)" autocomplete="off">
                                <span class="input-group-text" id="search_loading_modal" style="display:none;">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </span>
                            </div>
                            <div id="siswa_results_modal" class="list-group mt-2" style="max-height: 250px; overflow-y: auto;"></div>
                        </div>

                        <!-- Selected Siswa -->
                        <div class="col-md-12" id="selected_siswa_section_modal" style="display:none;">
                            <div class="alert alert-success alert-dismissible fade show">
                                <strong><i class="fas fa-check-circle mr-2"></i>Siswa Terpilih:</strong> 
                                <span id="selected_siswa_name_modal" class="font-weight-bold"></span> 
                                <span id="selected_siswa_kelas_modal" class="badge badge-info ml-2"></span>
                                <button type="button" class="close" onclick="clearSiswaResultsModal()" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <input type="hidden" name="id_user" id="id_user_modal" value="">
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

<script>
function loadKelasModal() {
    clearSiswaResultsModal();
}

var searchTimeout;

function searchSiswaModal(query) {
    // Clear previous timeout
    clearTimeout(searchTimeout);
    
    if (query.trim().length < 1) {
        clearSiswaResultsModal();
        return;
    }

    // Show loading indicator
    document.getElementById("search_loading_modal").style.display = "inline-block";
    
    // Debounce search - wait 300ms before making request
    searchTimeout = setTimeout(function() {
        fetch("<?= base_url('admin/dashboard/search_siswa_all') ?>?query=" + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                // Hide loading
                document.getElementById("search_loading_modal").style.display = "none";
                
                var resultsDiv = document.getElementById("siswa_results_modal");
                resultsDiv.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(function(siswa, index) {
                        var button = document.createElement("button");
                        button.type = "button";
                        button.className = "list-group-item list-group-item-action";
                        button.setAttribute("data-siswa-id", siswa.id_user);
                        
                        var nameHtml = "<strong>" + highlightMatch(siswa.nama_lengkap, query) + "</strong>";
                        var otherHtml = " <small class=\"text-muted\">(" + siswa.username + ") - " + siswa.kelas + "</small>";
                        
                        button.innerHTML = nameHtml + otherHtml;
                        button.onclick = function(e) {
                            e.preventDefault();
                            selectSiswaModal(siswa.id_user, siswa.nama_lengkap, siswa.kelas);
                        };
                        resultsDiv.appendChild(button);
                    });
                } else {
                    var item = document.createElement("div");
                    item.className = "list-group-item text-muted";
                    item.innerHTML = "<em>Tidak ada siswa yang ditemukan dengan pencarian: \"" + escapeHtml(query) + "\"</em>";
                    resultsDiv.appendChild(item);
                }
            })
            .catch(error => {
                console.error("Search error:", error);
                document.getElementById("search_loading_modal").style.display = "none";
                var resultsDiv = document.getElementById("siswa_results_modal");
                resultsDiv.innerHTML = '<div class="list-group-item text-danger"><em>Error saat mencari siswa</em></div>';
            });
    }, 300);
}

function highlightMatch(text, query) {
    var regex = new RegExp("(" + escapeRegex(query) + ")", "gi");
    return text.replace(regex, "<mark>$1</mark>");
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function escapeRegex(text) {
    return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function clearSiswaResultsModal() {
    document.getElementById("siswa_results_modal").innerHTML = '';
    document.getElementById("selected_siswa_section_modal").style.display = "none";
    document.getElementById("search_siswa_modal").value = "";
    document.getElementById("id_user_modal").value = "";
    document.getElementById("search_loading_modal").style.display = "none";
}

function selectSiswaModal(id_user, nama_lengkap, kelas) {
    document.getElementById("id_user_modal").value = id_user;
    document.getElementById("selected_siswa_name_modal").textContent = nama_lengkap;
    document.getElementById("selected_siswa_kelas_modal").textContent = kelas;
    document.getElementById("selected_siswa_section_modal").style.display = "block";
    document.getElementById("siswa_results_modal").innerHTML = '';
    document.getElementById("search_siswa_modal").value = nama_lengkap;
    document.getElementById("search_loading_modal").style.display = "none";
}

// Clear siswa selection when book is changed
document.addEventListener('DOMContentLoaded', function() {
    var bukuSelect = document.querySelector('select[name="id_buku"]');
    if (bukuSelect) {
        bukuSelect.addEventListener('change', function() {
            // Clear siswa selection when buku changes
            clearSiswaResultsModal();
        });
    }
});
</script>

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

    .btn-outline-info:hover, .btn-outline-success:hover, .btn-outline-danger:hover {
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
    const tingkatanSelect = document.querySelector('select[name="filter_tingkatan"]');
    const jurusanSelect = document.querySelector('select[name="filter_jurusan"]');
    
    const jurusanData = {
        'X': ['TJKT', 'PPLG', 'AKL', 'MPLB'],
        'XI': ['TJKT', 'PPLG', 'AKL', 'MPLB'],
        'XII': ['TJKT', 'PPLG', 'AKL', 'MPLB']
    };
    
    function updateJurusanOptions() {
        const selectedTingkatan = tingkatanSelect.value;
        jurusanSelect.innerHTML = '<option value="">Semua</option>';
        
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