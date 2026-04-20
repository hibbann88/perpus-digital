<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h3 class="font-weight-bold mb-1" style="color: #0f2b3d;">
                <i class="fas fa-chart-pie mr-2 text-primary"></i>Laporan Sistem
            </h3>
            <p class="text-muted mb-0">Ringkasan data dan statistik perpustakaan</p>
        </div>
        <a href="<?= base_url('index.php/admin/dashboard/cetak_pdf_laporan'); ?>" class="btn btn-danger shadow-sm rounded-pill px-4">
            <i class="fas fa-file-pdf mr-2"></i>Cetak PDF
        </a>
    </div>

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
                        <div class="stat-number"><?= number_format($total_transaksi, 0, ',', '.'); ?></div>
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
                        <div class="stat-number"><?= number_format($buku_dipinjam, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-info-light"><i class="fas fa-hand-holding text-info"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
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
                    <h5 class="card-title mb-0"><i class="fas fa-pie-chart mr-2"></i>Status Peminjaman</h5>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height:40vh; width:100%">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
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
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });

    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Dipinjam', 'Dikembalikan'],
            datasets: [{
                data: [<?= $buku_dipinjam; ?>, <?= $buku_dikembalikan; ?>],
                backgroundColor: ['#ffc107', '#28a745']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>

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
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #0f2b3d;
        margin-bottom: 0;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .bg-primary-light { background: rgba(0, 123, 255, 0.1); }
    .bg-success-light { background: rgba(40, 167, 69, 0.1); }
    .bg-warning-light { background: rgba(255, 193, 7, 0.1); }
    .bg-info-light { background: rgba(23, 162, 184, 0.1); }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .card-header {
        background: rgba(255, 255, 255, 0.8);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 1rem 1rem 0 0 !important;
    }
</style>