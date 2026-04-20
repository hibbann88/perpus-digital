<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Baca.in - Katalog Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f1e35 0%, #1a3a52 100%);
            min-height: 100vh;
            color: #333;
        }

        .navbar-custom {
            background: rgba(20, 35, 55, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.2rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .navbar-brand i {
            color: #0d99ff;
            font-size: 1.8rem;
        }

        .nav-link {
            color: #ddd !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #0d99ff !important;
        }

        .btn-login {
            background: #0d99ff;
            color: white !important;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-login:hover {
            background: #0a7acc;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 153, 255, 0.3);
            text-decoration: none;
            color: white !important;
        }

        .btn-register {
            background: #28a745;
        }

        .btn-register:hover {
            background: #1e7e34;
        }

        .hero-section {
            padding: 4rem 2rem;
            text-align: center;
            color: white;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: #bbb;
            margin-bottom: 2rem;
        }

        .books-grid {
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }

        .book-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .book-cover {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            overflow: hidden;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .book-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #333;
            line-height: 1.4;
        }

        .book-author {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 0.5rem;
        }

        .book-publisher {
            font-size: 0.85rem;
            color: #999;
            margin-bottom: 1rem;
        }

        .book-year {
            font-size: 0.8rem;
            color: #aaa;
            margin-bottom: 0.5rem;
        }

        .book-status {
            margin-top: auto;
            padding: 0.8rem;
            background: #e8f5e9;
            border-radius: 0.5rem;
            text-align: center;
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 1rem;
        }

        .btn-pinjam {
            width: 100%;
            padding: 0.8rem;
            background: #0d99ff;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
        }

        .btn-pinjam:hover:not(:disabled) {
            background: #0a7acc;
            transform: translateY(-2px);
            text-decoration: none;
            color: white;
        }

        .btn-pinjam:disabled {
            background: #9e9e9e;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .btn-pinjam:disabled:hover {
            background: #9e9e9e;
            transform: none;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: white;
        }

        .empty-state i {
            font-size: 4rem;
            color: #0d99ff;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.8rem;
            }

            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 1rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-book"></i> Baca.in
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>">Katalog</a>
                    </li>
                    <?php if ($this->session->userdata('role') === 'guest'): ?>
                        <li class="nav-item">
                            <span class="nav-link text-warning" style="cursor: default;">
                                <i class="fas fa-eye me-1"></i> Akses Tamu
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-login ms-2" href="<?= base_url('auth/logout') ?>">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-login" href="<?= base_url('auth') ?>">
                                <i class="fas fa-sign-in-alt me-2"></i> Masuk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-login btn-register ms-2" href="<?= base_url('auth/register') ?>">
                                <i class="fas fa-user-plus me-2"></i> Daftar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <h1 class="hero-title">📚 Katalog Buku Perpustakaan</h1>
        <p class="hero-subtitle">Jelajahi koleksi buku kami dan pinjam buku favorit Anda</p>
    </div>

    <div class="container">
        <?php if ($this->session->userdata('role') === 'guest'): ?>
            <div class="alert alert-info d-flex align-items-center" role="alert" style="background: #e3f2fd; border: 1px solid #90caf9; border-radius: 0.5rem; padding: 1rem; margin-bottom: 2rem;">
                <i class="fas fa-info-circle me-3" style="font-size: 1.5rem; color: #1976d2;"></i>
                <div>
                    <strong style="color: #1976d2;">Anda mengakses sebagai Tamu</strong><br>
                    <small style="color: #0d47a1;">Anda hanya dapat melihat katalog buku. Untuk meminjam buku, silakan <a href="<?= base_url('auth') ?>" style="color: #0d47a1; font-weight: bold;">login terlebih dahulu</a> atau <a href="<?= base_url('auth/register') ?>" style="color: #0d47a1; font-weight: bold;">daftar</a> sebagai anggota.</small>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($buku)): ?>
            <div class="books-grid">
                <?php foreach ($buku as $b): ?>
                    <div class="book-card">
                        <div class="book-cover">
                            <?php if (!empty($b->cover) && file_exists('./assets/img/buku/' . $b->cover)): ?>
                                <img src="<?= base_url('assets/img/buku/' . $b->cover) ?>" alt="<?= htmlspecialchars($b->judul) ?>">
                            <?php else: ?>
                                <i class="fas fa-book"></i>
                            <?php endif; ?>
                        </div>
                        <div class="book-info">
                            <h5 class="book-title"><?= htmlspecialchars($b->judul) ?></h5>
                            <p class="book-author"><strong><?= htmlspecialchars($b->penulis) ?></strong></p>
                            <p class="book-publisher"><?= htmlspecialchars($b->penerbit) ?></p>
                            <p class="book-year">Tahun: <?= $b->tahun_terbit ?></p>
                            <div class="book-status">
                                <i class="fas fa-check-circle me-1"></i> Tersedia (<?= $b->stok ?> unit)
                            </div>
                        <?php if ($this->session->userdata('role') === 'guest'): ?>
                            <button class="btn btn-pinjam" disabled title="Silakan login untuk meminjam" onclick="alert('Untuk meminjam buku, silakan login terlebih dahulu atau daftar sebagai anggota.')">
                                <i class="fas fa-lock me-1"></i> Login untuk Meminjam
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('auth') ?>" class="btn btn-pinjam">
                                <i class="fas fa-bookmark me-1"></i> Pinjam Buku
                            </a>
                        <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Tidak Ada Buku Tersedia</h3>
                <p>Kembali lagi nanti untuk melihat koleksi terbaru kami</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
