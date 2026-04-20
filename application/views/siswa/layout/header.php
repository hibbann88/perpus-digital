<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Panel - Baca.in</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; min-height: 100vh; }
        .wrapper { display: flex; align-items: stretch; width: 100%; min-height: 100vh; }
        
        #sidebar {
            min-width: 280px; max-width: 280px;
            background: linear-gradient(135deg, #0a1a2f 0%, #1a3c5c 100%);
            color: #fff; position: relative; overflow: hidden;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }
        #sidebar::before {
            content: ""; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); z-index: 1;
        }
        #sidebar .sidebar-header {
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative; z-index: 2; text-align: center;
        }
        #sidebar .sidebar-header h4 { font-weight: 700; font-size: 1.4rem; margin-bottom: 0.3rem; color: #fff; }
        #sidebar .sidebar-header small { color: rgba(255, 255, 255, 0.8); font-size: 0.85rem; }
        
        .sidebar-user-profile {
            margin-top: 1.5rem; padding-top: 1.5rem;
            border-top: 1px dashed rgba(255, 255, 255, 0.2);
        }

        #sidebar ul.components { padding: 1.5rem 0; list-style: none; position: relative; z-index: 2; }
        #sidebar ul li a {
            padding: 1rem 1.5rem; display: block; color: rgba(255, 255, 255, 0.8);
            text-decoration: none; font-weight: 500; transition: all 0.3s ease;
            border-left: 3px solid transparent; position: relative;
        }
        #sidebar ul li a:hover {
            color: #fff; background: rgba(255, 255, 255, 0.1);
            border-left-color: #2c7da0; transform: translateX(5px);
        }
        #sidebar ul li.active > a {
            color: #fff; background: rgba(44, 125, 160, 0.2);
            border-left-color: #2c7da0; box-shadow: 0 2px 8px rgba(44, 125, 160, 0.3);
        }
        #sidebar ul li a i { margin-right: 0.8rem; width: 20px; text-align: center; }

        #content { width: 100%; min-height: 100vh; background: #f8f9fa; display: flex; flex-direction: column; }
        .main-content { padding: 2rem 3rem; flex-grow: 1; background: #f8f9fa; }

        @media (max-width: 768px) {
            .main-content { padding: 1rem 1.5rem; }
            #sidebar { min-width: 250px; max-width: 250px; }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-book-reader mr-2"></i>Baca.in</h4>
            <small>Panel Siswa</small>
            
            <div class="sidebar-user-profile">
                <img src="<?= base_url('assets/img/profil/' . ($this->session->userdata('foto_path') ? $this->session->userdata('foto_path') : 'default_profil.jpg')); ?>" 
                     alt="Foto Profil" class="rounded-circle border border-2 shadow-sm mb-2" 
                     style="width: 60px; height: 60px; object-fit: cover;">
                <h6 class="mb-0 font-weight-bold text-white"><?= htmlspecialchars($this->session->userdata('nama_lengkap')); ?></h6>
                <small class="text-light opacity-75">Kelas <?= htmlspecialchars($this->session->userdata('kelas')); ?></small>
            </div>
        </div>

        <ul class="list-unstyled components">
            <li class="<?= ($this->uri->segment(3) == '' && $this->uri->segment(3) != 'profil') ? 'active' : '' ?>">
                <a href="<?= base_url('siswa/dashboard'); ?>"><i class="fas fa-home"></i> Dashboard</a>
            </li>
            <li class="<?= ($this->uri->segment(3) == 'transaksi') ? 'active' : '' ?>">
                <a href="<?= base_url('siswa/dashboard/transaksi'); ?>"><i class="fas fa-plus-circle"></i> Transaksi Baru</a>
            </li>
            <li class="<?= ($this->uri->segment(3) == 'pinjaman_saya') ? 'active' : '' ?>">
                <a href="<?= base_url('siswa/dashboard/pinjaman_saya'); ?>"><i class="fas fa-history"></i> Riwayat Peminjaman</a>
            </li>
            
            <li class="<?= ($this->uri->segment(3) == 'profil') ? 'active' : '' ?>" style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 0.5rem;">
                <a href="<?= base_url('siswa/dashboard/profil'); ?>"><i class="fas fa-user-cog"></i> Profil & Pengaturan</a>
            </li>
        </ul>
    </nav>
    <div id="content">
        <div class="main-content">