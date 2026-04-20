<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; color: #222; font-size: 12px; padding: 20px; }
        h1, h2 { margin: 0; }
        .header { text-align: center; margin-bottom: 20px; }
        .meta { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f2f2f2; }
        .text-center { text-align: center; }
        .small { font-size: 11px; color: #555; }
        .print-btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; margin-bottom: 15px; }
        .print-btn:hover { background: #0056b3; }
        @media print {
            .print-btn { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Cetak PDF</button>
    
    <div class="header">
        <h1>Laporan Transaksi</h1>
        <p class="small">Dicetak: <?= date('d-m-Y H:i:s'); ?></p>
    </div>
    <div class="meta">
        <strong>Jumlah Transaksi:</strong> <?= count($transaksi_list); ?>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>ID Transaksi</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($transaksi_list)): ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data transaksi.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach($transaksi_list as $t): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= $t->id_transaksi; ?></td>
                        <td><?= $t->nama_siswa; ?></td>
                        <td><?= $t->kelas; ?></td>
                        <td><?= $t->judul; ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($t->tanggal_pinjam)); ?></td>
                        <td><?= !empty($t->tanggal_kembali) ? date('d-m-Y H:i', strtotime($t->tanggal_kembali)) : '-'; ?></td>
                        <td><?= ucfirst($t->status); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
