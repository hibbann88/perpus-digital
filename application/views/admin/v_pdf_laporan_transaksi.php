<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi & Statistik</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0f2b3d;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #0f2b3d;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #0f2b3d;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-box {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
        }

        .stat-box h3 {
            color: #0f2b3d;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .stat-box .number {
            font-size: 24px;
            font-weight: bold;
            color: #2c7da0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 13px;
        }

        table thead {
            background-color: #0f2b3d;
            color: white;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }

        table tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            text-align: right;
            color: #666;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .container {
                padding: 10px;
            }
            table {
                page-break-inside: avoid;
            }
        }

        .section-title {
            background-color: #0f2b3d;
            color: white;
            padding: 10px 15px;
            margin: 20px 0 15px 0;
            border-radius: 3px;
            font-size: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>LAPORAN TRANSAKSI & STATISTIK PERPUSTAKAAN</h1>
            <p>Periode: <?php 
                if ($periode === 'hari_ini') {
                    echo 'Hari Ini (' . date('d M Y') . ')';
                } elseif ($periode === 'minggu') {
                    echo 'Minggu Ini (7 hari terakhir)';
                } elseif ($periode === 'bulan') {
                    echo 'Bulan Ini';
                } elseif ($periode === 'bulan_custom') {
                    echo 'Bulan ' . date('F Y', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih));
                } elseif ($periode === 'tahun') {
                    echo 'Tahun ' . date('Y');
                } else {
                    echo date('d M Y', strtotime($date_start)) . ' - ' . date('d M Y', strtotime($date_end));
                }
            ?></p>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <strong>Tanggal Cetak:</strong> <?= date('d M Y H:i:s'); ?> | 
            <strong>Periode:</strong> <?= date('d M Y', strtotime($date_start)); ?> sampai <?= date('d M Y', strtotime($date_end)); ?>
        </div>

        <!-- Statistics Section -->
        <div class="section-title">Statistik Umum</div>
        <div class="stats-grid">
            <div class="stat-box">
                <h3>Total Buku</h3>
                <div class="number"><?= number_format($total_buku); ?></div>
            </div>
            <div class="stat-box">
                <h3>Total Siswa</h3>
                <div class="number"><?= number_format($total_siswa); ?></div>
            </div>
            <div class="stat-box">
                <h3>Total Transaksi (Periode)</h3>
                <div class="number"><?= number_format($total_transaksi_periode); ?></div>
            </div>
            <div class="stat-box">
                <h3>Buku Dipinjam</h3>
                <div class="number"><?= number_format($buku_dipinjam_periode); ?></div>
            </div>
        </div>

        <!-- Transactions Table Section -->
        <div class="section-title">Daftar Transaksi Periode <?= strtoupper($periode); ?></div>
        
        <?php if (!empty($transaksi_list)): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Kelas</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($transaksi_list as $t): 
                        $tgl_pinjam = strtotime($t->tanggal_pinjam);
                        $tgl_kembali = !empty($t->tanggal_kembali) ? $t->tanggal_kembali : date('Y-m-d', strtotime('+7 days', $tgl_pinjam));
                        $tgl_jatuh_tempo = strtotime($tgl_kembali);
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $t->nama_siswa; ?></td>
                        <td><?= $t->kelas; ?></td>
                        <td><?= $t->judul; ?></td>
                        <td><?= date('d M Y', $tgl_pinjam); ?></td>
                        <td><?= date('d M Y', $tgl_jatuh_tempo); ?></td>
                        <td>
                            <?php if ($t->status === 'dipinjam'): ?>
                                <span class="badge badge-warning">DIPINJAM</span>
                            <?php else: ?>
                                <span class="badge badge-success">DIKEMBALIKAN</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="info-box" style="border-left-color: #ffc107; background-color: #fffbea;">
                <strong>Informasi:</strong> Tidak ada data transaksi untuk periode yang dipilih.
            </div>
        <?php endif; ?>

        <!-- Monthly Report Section -->
        <div class="section-title">
            <?php if ($periode === 'bulan_custom'): ?>
                Laporan Transaksi - Bulan <?= date('F Y', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih)); ?>
            <?php else: ?>
                Laporan Transaksi Bulanan Tahun <?= date('Y'); ?>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($laporan_bulanan)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($laporan_bulanan as $laporan): ?>
                    <tr>
                        <td><?= date('F Y', mktime(0, 0, 0, $laporan->bulan, 1)); ?></td>
                        <td><?= number_format($laporan->jumlah); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="info-box" style="border-left-color: #ffc107; background-color: #fffbea;">
                <strong>Informasi:</strong> 
                <?php if ($periode === 'bulan_custom'): ?>
                    Tidak ada data transaksi untuk bulan <?= date('F Y', mktime(0, 0, 0, $bulan_pilih, 1, $tahun_pilih)); ?>.
                <?php else: ?>
                    Tidak ada data transaksi bulanan untuk tahun ini.
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Footer -->
        <div class="footer">
            <p>Dokumen ini dicetak otomatis dari Sistem Informasi Manajemen Perpustakaan Sekolah</p>
            <p><?= date('d F Y H:i:s'); ?></p>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
