<div class="container-fluid">
    <div class="mb-4">
        <h3 class="font-weight-bold" style="color: #0f2b3d;">Riwayat Peminjaman Buku</h3>
        <p class="text-muted">Daftar semua peminjaman buku Anda</p>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">No</th>
                            <th class="border-0">Buku</th>
                            <th class="border-0">Tanggal Pinjam</th>
                            <th class="border-0">Batas Kembali</th>
                            <th class="border-0">Denda</th>
                            <th class="border-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($pinjaman)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-book-open fa-3x mb-3"></i>
                                    <p class="mb-0">Belum ada riwayat peminjaman</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no=1; foreach($pinjaman as $p): 
                                $tgl_skrg = new DateTime(date('Y-m-d'));
                                $tgl_akhir = new DateTime($p->tanggal_kembali);
                                $denda = 0;
                                if ($tgl_skrg > $tgl_akhir && $p->status == 'dipinjam') {
                                    $diff = $tgl_skrg->diff($tgl_akhir);
                                    $denda = $diff->days * 2000; // Rp 2.000 per hari
                                }
                            ?>
                            <tr>
                                <td class="align-middle"><?= $no++; ?></td>
                                <td class="align-middle">
                                    <strong class="text-primary"><?= $p->judul; ?></strong>
                                    <br><small class="text-muted">Penulis: <?= $p->penulis; ?></small>
                                </td>
                                <td class="align-middle"><?= date('d M Y', strtotime($p->tanggal_pinjam)); ?></td>
                                <td class="align-middle">
                                    <?= date('d M Y', strtotime($p->tanggal_kembali)); ?>
                                    <?php if ($p->status == 'dipinjam' && $tgl_skrg > $tgl_akhir): ?>
                                        <br><small class="text-danger">Terlambat!</small>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <?php if($denda > 0): ?>
                                        <span class="badge badge-danger">Rp <?= number_format($denda, 0,',','.'); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <?php if($p->status == 'dipinjam'): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-clock mr-1"></i>Dipinjam
                                        </span>
                                    <?php elseif($p->status == 'kembali'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle mr-1"></i>Dikembalikan
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-question-circle mr-1"></i>Unknown
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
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
        padding: 2rem;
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

    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-weight: 500;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .bg-success {
        background-color: #28a745 !important;
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .bg-secondary {
        background-color: #6c757d !important;
    }
</style>