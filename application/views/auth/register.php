<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Daftar Akun · Baca.in</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #0a1a2f;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 2rem 1.5rem;
        }

        /* Background gradasi dinamis dengan tekstur halus (sama dengan login) */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 10% 20%, rgba(2, 36, 64, 0.9), rgba(0, 15, 30, 0.95)),
                        url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2070&auto=format') center/cover no-repeat;
            background-blend-mode: overlay;
            filter: brightness(0.85) saturate(1.2);
            z-index: -2;
        }

        /* efek vignette */
        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-radial-gradient(circle at 20% 30%, rgba(0,0,0,0.02) 0px, rgba(0,0,0,0.02) 2px, transparent 2px, transparent 4px);
            pointer-events: none;
            z-index: -1;
        }

        /* Kartu utama – glassmorphism elegan */
        .glass-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 2rem;
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 0.5px rgba(255,255,255,0.2) inset;
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .glass-card:hover {
            transform: translateY(-4px);
        }

        /* sisi kiri branding (sama seperti login) */
        .brand-side {
            background: linear-gradient(135deg, #1a3c5c 0%, #0e2a44 100%);
            padding: 2rem 1.8rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            z-index: 1;
        }

        .brand-side::before {
            content: "📚";
            font-size: 10rem;
            opacity: 0.08;
            position: absolute;
            bottom: 0;
            right: 0;
            font-family: monospace;
            pointer-events: none;
        }

        .badge-icon {
            background: rgba(255,255,255,0.2);
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 1.5rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(4px);
        }

        .brand-side h2 {
            font-weight: 700;
            letter-spacing: -0.3px;
            font-size: 1.9rem;
        }

        .brand-side p {
            font-size: 0.9rem;
            opacity: 0.85;
            line-height: 1.4;
        }

        /* form side */
        .form-side {
            padding: 2rem 2rem;
            background: #ffffff;
        }

        .form-title {
            font-weight: 700;
            font-size: 1.8rem;
            color: #0a2540;
            letter-spacing: -0.2px;
        }

        .input-group-custom {
            margin-bottom: 1.2rem;
        }

        .input-group-custom label {
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #4a5b6e;
            margin-bottom: 0.4rem;
            display: block;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #8d9aac;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .input-icon input, 
        .input-icon select,
        .input-icon textarea {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 1.2rem;
            font-size: 0.9rem;
            font-weight: 500;
            background: #fefefe;
            transition: all 0.25s;
            font-family: 'Inter', monospace;
        }

        .input-icon textarea {
            padding-top: 0.7rem;
            resize: vertical;
        }

        .input-icon select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%238d9aac" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }

        .input-icon input:focus, 
        .input-icon select:focus,
        .input-icon textarea:focus {
            outline: none;
            border-color: #2c7da0;
            box-shadow: 0 0 0 4px rgba(44,125,160,0.15);
            background: white;
        }

        .btn-modern {
            background: #0f2b3d;
            border: none;
            padding: 0.85rem 1rem;
            border-radius: 2rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            font-size: 0.95rem;
            transition: all 0.25s;
            color: white;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 5px 12px rgba(15,43,61,0.2);
        }

        .btn-modern:hover {
            background: #1f4e6e;
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -8px rgba(15,43,61,0.4);
        }

        .register-link-modern {
            color: #2c7da0;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 1.5px dotted transparent;
            transition: 0.2s;
        }

        .register-link-modern:hover {
            color: #0f2b3d;
            border-bottom-color: #0f2b3d;
        }

        .alert-modern {
            background: #fff0f0;
            border-left: 4px solid #e53e3e;
            border-radius: 1rem;
            padding: 0.7rem 1rem;
            font-size: 0.85rem;
            color: #c53030;
            font-weight: 500;
        }

        /* responsif */
        @media (max-width: 768px) {
            .glass-card {
                margin: 0;
            }
            .brand-side {
                text-align: center;
                align-items: center;
            }
            .badge-icon {
                margin-left: auto;
                margin-right: auto;
            }
            .form-side {
                padding: 1.5rem;
            }
            .form-title {
                font-size: 1.5rem;
            }
        }

        /* custom row untuk form 2 kolom */
        .row-custom {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .row-custom .col-half {
            flex: 1;
            min-width: 140px;
        }
        @media (max-width: 576px) {
            .row-custom {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>

<div class="container py-3">
    <div class="row justify-content-center align-items-center g-0">
        <div class="col-lg-10 col-xl-9">
            <div class="glass-card">
                <div class="row g-0">
                    <!-- kolom kiri: branding (sama persis dengan login) -->
                    <div class="col-md-5 brand-side">
                        <div class="badge-icon">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <h2>Baca.in</h2>
                        <p>Bergabunglah menjadi anggota aktif. Akses koleksi digital, e-book, dan sumber literasi terbaik.</p>
                        <div class="mt-3 d-flex gap-2 small" style="gap: 12px;">
                            <span><i class="fas fa-check-circle"></i> Akses 24/7</span>
                            <span><i class="fas fa-shield-alt"></i> Data Terjaga</span>
                        </div>
                    </div>

                    <!-- kolom kanan: form registrasi lebih rapi -->
                    <div class="col-md-7 form-side">
                        <div class="mb-3">
                            <h3 class="form-title">Daftar Akun</h3>
                            <p class="text-muted mt-1" style="font-size: 0.85rem;">Isi data diri dengan benar untuk registrasi siswa</p>
                        </div>

                        <!-- Flashdata error jika ada (sama seperti login) -->
                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-modern mb-4 d-flex align-items-center" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <span><?= $this->session->flashdata('error'); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success border-0 small mb-4" style="background: #e6f7e6; border-radius: 1rem; color: #2e6b2e;">
                                <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('auth/register_process'); ?>" method="POST">
                            <!-- baris 2 kolom: Username & Password -->
                            <div class="row-custom">
                                <div class="col-half">
                                    <div class="input-group-custom">
                                        <label><i class="far fa-user-circle me-1"></i> Username</label>
                                        <div class="input-icon">
                                            <i class="fas fa-user"></i>
                                            <input type="text" name="username" placeholder="contoh: hibban" required autocomplete="username">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-half">
                                    <div class="input-group-custom">
                                        <label><i class="fas fa-lock me-1"></i> Password</label>
                                        <div class="input-icon">
                                            <i class="fas fa-key"></i>
                                            <input type="password" name="password" placeholder="***" required autocomplete="new-password">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="input-group-custom">
                                <label><i class="fas fa-signature me-1"></i> Nama Lengkap</label>
                                <div class="input-icon">
                                    <i class="fas fa-user-edit"></i>
                                    <input type="text" name="nama_lengkap" placeholder="Nama sesuai KTP / Kartu Pelajar" required>
                                </div>
                            </div>

                            <!-- Kelas (select modern) -->
                            <div class="input-group-custom">
                                <label><i class="fas fa-graduation-cap me-1"></i> Kelas / Jurusan</label>
                                <div class="input-icon">
                                    <i class="fas fa-school"></i>
                                    <select name="kelas" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <optgroup label="PPLG (Pengembangan Perangkat Lunak & Gim)">
                                            <option value="X-PPLG">X - PPLG</option>
                                            <option value="XI-PPLG">XI - PPLG</option>
                                            <option value="XII-PPLG">XII - PPLG</option>
                                        </optgroup>
                                        <optgroup label="TJKT (Teknik Jaringan Komputer)">
                                            <option value="X-TJKT">X - TJKT</option>
                                            <option value="XI-TJKT">XI - TJKT</option>
                                            <option value="XII-TJKT">XII - TJKT</option>
                                        </optgroup>
                                        <optgroup label="AKL (Akuntansi & Keuangan)">
                                            <option value="X-AKL">X - AKL</option>
                                            <option value="XI-AKL">XI - AKL</option>
                                            <option value="XII-AKL">XII - AKL</option>
                                        </optgroup>
                                        <optgroup label="MPLB (Manajemen Perkantoran)">
                                            <option value="X-MPLB">X - MPLB</option>
                                            <option value="XI-MPLB">XI - MPLB</option>
                                            <option value="XII-MPLB">XII - MPLB</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <!-- Alamat (textarea) -->
                            <div class="input-group-custom">
                                <label><i class="fas fa-map-marker-alt me-1"></i> Alamat (Opsional)</label>
                                <div class="input-icon">
                                    <i class="fas fa-home"></i>
                                    <textarea name="alamat" rows="2" placeholder="Alamat lengkap (jalan, rt/rw, kelurahan, kecamatan)"></textarea>
                                </div>
                            </div>

                            <!-- No. Telepon -->
                            <div class="input-group-custom">
                                <label><i class="fas fa-phone me-1"></i> No. Telepon</label>
                                <div class="input-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                    <input type="text" name="no_telepon" placeholder="contoh: 081234567890">
                                </div>
                            </div>

                            <button type="submit" class="btn-modern mt-2">
                                <span>DAFTAR SEKARANG</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted mb-2" style="font-size: 0.85rem;">📖 Sudah punya akun?</p>
                            <a href="<?= base_url('auth'); ?>" class="register-link-modern">
                                <i class="fas fa-sign-in-alt me-1"></i> Login ke Perpustakaan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS bundle (tidak perlu jQuery) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>