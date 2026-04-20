<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="font-weight-bold" style="color: #0f2b3d;">Dashboard</h3>
        <p class="text-muted">Selamat datang kembali! Berikut ringkasan data perpustakaan Anda.</p>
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
                        <div class="stat-title">Siswa Terdaftar</div>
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
                        <div class="stat-title">Pinjaman Aktif</div>
                        <div class="stat-number"><?= number_format($total_pinjam, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-warning-light"><i class="fas fa-hand-holding-heart text-warning"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-title">Bulan Ini</div>
                        <div class="stat-number"><?= number_format($total_peminjaman_bulan_ini, 0, ',', '.'); ?></div>
                    </div>
                    <div class="stat-icon bg-info-light"><i class="fas fa-calendar-alt text-info"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Grafik: Aktivitas 7 Hari + Peminjaman vs Pengembalian -->
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="chart-card">
                <div class="chart-header">
                    <h6 class="chart-title mb-0"><i class="fas fa-calendar-week me-2"></i> Aktivitas 7 Hari Terakhir</h6>
                </div>
                <div class="chart-body p-3" style="position: relative; height: 300px;">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="chart-card">
                <div class="chart-header">
                    <h6 class="chart-title mb-0"><i class="fas fa-exchange-alt me-2"></i> Peminjaman vs Pengembalian (<?= date('Y'); ?>)</h6>
                </div>
                <div class="chart-body p-3" style="position: relative; height: 300px;">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: white; 
        border-radius: 1rem; 
        padding: 1.2rem;
        border: 1px solid #edf2f7; 
        transition: all 0.3s ease; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .stat-card:hover { 
        transform: translateY(-3px); 
        box-shadow: 0 8px 15px rgba(0,0,0,0.08); 
    }
    .stat-title { 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        font-weight: 700; 
        color: #8ba0bc; 
        margin-bottom: 0.3rem; 
    }
    .stat-number { 
        font-size: 1.6rem; 
        font-weight: 800; 
        color: #1e2a3e; 
        line-height: 1; 
    }
    .stat-icon { 
        width: 45px; 
        height: 45px; 
        border-radius: 0.8rem; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 1.3rem; 
    }
    
    .bg-primary-light { background: rgba(44, 125, 160, 0.1); }
    .bg-success-light { background: rgba(46, 125, 50, 0.1); }
    .bg-warning-light { background: rgba(245, 124, 0, 0.1); }
    .bg-info-light { background: rgba(0, 188, 212, 0.1); }
    .text-primary { color: #2c7da0 !important; }
    .text-success { color: #2e7d32 !important; }
    .text-warning { color: #f57c00 !important; }
    .text-info { color: #00bcd4 !important; }
    
    .chart-card { 
        background: white; 
        border-radius: 1rem; 
        border: 1px solid #edf2f7; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.02); 
        height: 100%; 
    }
    .chart-header { 
        padding: 1rem 1.25rem; 
        border-bottom: 1px solid #f8f9fa; 
    }
    .chart-title { 
        font-weight: 700; 
        font-size: 0.9rem; 
        color: #344767; 
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    Chart.defaults.font.family = "'Segoe UI', Roboto, sans-serif";
    Chart.defaults.color = '#a0aec0';
    Chart.defaults.scale.grid.color = '#f0f2f5';
    
    const commonOptions = { 
        responsive: true, 
        maintainAspectRatio: false, 
        plugins: { 
            legend: { 
                position: 'top', 
                labels: { boxWidth: 12, font: {size: 11} } 
            } 
        } 
    };

    new Chart(document.getElementById('weeklyChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($weekly_days) ?>,
            datasets: [{ 
                label: 'Peminjaman', 
                data: <?= json_encode($weekly_borrows) ?>, 
                borderColor: '#e91e63', 
                backgroundColor: 'rgba(233, 30, 99, 0.05)', 
                tension: 0.4, 
                fill: true, 
                pointRadius: 4,
                pointBackgroundColor: '#e91e63',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { 
                legend: { display: false },
                tooltip: { backgroundColor: '#1e2a3e' }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: '#f0f2f5' }, 
                    ticks: { stepSize: 1, font: {size: 10} },
                    title: { display: true, text: 'Jumlah Peminjaman', font: {size: 10}, color: '#8ba0bc' }
                },
                x: { 
                    ticks: { font: {size: 11, weight: '500'} },
                    title: { display: true, text: 'Hari', font: {size: 10}, color: '#8ba0bc' }
                }
            }
        }
    });

    new Chart(document.getElementById('activityChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                { 
                    label: 'Peminjaman', 
                    data: <?= json_encode($borrow_trend) ?>, 
                    borderColor: '#f57c00', 
                    backgroundColor: 'transparent', 
                    tension: 0.4, 
                    borderWidth: 2.5,
                    pointRadius: 3,
                    pointBackgroundColor: '#f57c00',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                },
                { 
                    label: 'Pengembalian', 
                    data: <?= json_encode($return_trend) ?>, 
                    borderColor: '#2e7d32', 
                    backgroundColor: 'transparent', 
                    tension: 0.4, 
                    borderWidth: 2.5,
                    pointRadius: 3,
                    pointBackgroundColor: '#2e7d32',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }
            ]
        },
        options: commonOptions
    });
</script>