<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Siswa - <?= $siswa->nama_lengkap ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-+T8Jl1N0ceAGCn+P6J2s8BfCw2oXY1cnzxzH1M5V0v0Gu7w7WghL6Tl0Z0JQbONo68V3rZhcVTLu20giGdSvNQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @page {
            size: A7 landscape;
            margin: 5mm;
        }

        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
            .card { box-shadow: none; border: 1px solid #ddd; }
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #edf2f7;
            margin: 0;
            padding: 20px;
            color: #2d3748;
        }

        .print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin: 0 auto 16px;
            padding: 10px 18px;
            border: none;
            border-radius: 999px;
            background: #2b6cb0;
            color: #fff;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(43, 108, 176, 0.18);
        }

        .print-btn:hover {
            background: #1e4e8c;
        }

        .card {
            width: 88mm;
            min-height: 54mm;
            background: #fff;
            border-radius: 18px;
            padding: 16px;
            margin: 0 auto;
            border: 1px solid #cbd5e0;
            box-shadow: 0 20px 45px rgba(45, 55, 72, 0.08);
            position: relative;
            overflow: hidden;
        }

        .stripe {
            position: absolute;
            top: 0;
            left: 0;
            height: 8px;
            width: 100%;
            background: linear-gradient(90deg, #2b6cb0, #38b2ac);
        }

        .header {
            text-align: center;
            padding-top: 14px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 16px;
            margin: 0;
            letter-spacing: 0.02em;
            color: #1a365d;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 10.2px;
            color: #4a5568;
        }

        .body-card {
            display: grid;
            grid-template-columns: 38% 62%;
            gap: 12px;
            align-items: center;
            margin-top: 10px;
        }

        .photo-box {
            width: 100%;
            min-height: 86px;
            background: #e2e8f0;
            border-radius: 14px;
            border: 1px dashed #a0aec0;
            display: grid;
            place-items: center;
            color: #4a5568;
            font-size: 28px;
        }

        .info-box {
            display: grid;
            gap: 8px;
            font-size: 11px;
            line-height: 1.4;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }

        .label {
            color: #718096;
            width: 32%;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.04em;
        }

        .value {
            color: #1a202c;
            font-weight: 600;
            text-align: right;
        }

        .info-item.large .value {
            font-size: 13px;
            text-transform: capitalize;
        }

        .footer {
            margin-top: 13px;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9px;
            color: #718096;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            background: #bee3f8;
            color: #2c5282;
            font-size: 9px;
            font-weight: 700;
        }

        @media screen and (max-width: 700px) {
            body { padding: 12px; }
            .card { width: 100%; }
            .body-card { grid-template-columns: 1fr; }
            .info-item { justify-content: space-between; }
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        <i class="fas fa-print"></i>
        Cetak Kartu Siswa
    </button>

    <div class="card">
        <div class="stripe"></div>
        <div class="header">
            <h1>Baca.in</h1>
            <p>Kartu Anggota Perpustakaan</p>
        </div>

        <div class="body-card">
            <div class="photo-box">
                <?php if (!empty($siswa->foto_path) && file_exists(FCPATH . 'assets/img/siswa/' . $siswa->foto_path)): ?>
                    <img src="<?= base_url('assets/img/siswa/' . $siswa->foto_path) ?>" alt="Foto <?= $siswa->nama_lengkap ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                <?php else: ?>
                    <div>
                        <i class="fas fa-user-circle"></i>
                        <div style="font-size: 10px; margin-top: 6px;">Foto Siswa</div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="info-box">
                <div class="info-item large">
                    <span class="label">Nama</span>
                    <span class="value"><?= $siswa->nama_lengkap ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Username</span>
                    <span class="value"><?= $siswa->username ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Kelas</span>
                    <span class="value"><?= $siswa->kelas ?: 'Belum ditentukan' ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Telepon</span>
                    <span class="value"><?= (property_exists($siswa, 'no_telepon') ? $siswa->no_telepon : '') ?: '-' ?></span>
                </div>
                <div class="info-item">
                    <span class="label">ID</span>
                    <span class="value badge">#<?= $siswa->id_user ?></span>
                </div>
            </div>
        </div>

        <div class="footer">
            <span>Terbit: <?= date('d/m/Y') ?></span>
            <span>Valid sepanjang masa</span>
        </div>
    </div>
</body>
</html>