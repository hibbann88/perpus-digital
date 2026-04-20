<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Baca.in</title>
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
        
        /* Tambahan styling untuk profil Admin di Sidebar */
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
        .navbar {
            padding: 1rem 2rem; background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 0; border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .main-content { padding: 2rem; flex-grow: 1; }
    </style>
</head>
<body>

<div class="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0"><i class="fas fa-book-reader mr-2"></i>Baca.in</h4>
            <small>Panel Administrator</small>

            <div class="sidebar-user-profile">
                <img src="<?= base_url('assets/img/profil/default_profil.jpg'); ?>" 
                     alt="Foto Admin" class="rounded-circle border border-danger shadow-sm mb-2 bg-white" 
                     style="width: 60px; height: 60px; object-fit: cover;">
                <h6 class="mb-0 font-weight-bold text-white"><?= htmlspecialchars($this->session->userdata('nama_lengkap')); ?></h6>
                <small class="text-danger font-weight-bold">System Admin</small>
            </div>
        </div>

        <ul class="list-unstyled components">
            <li class="<?= ($this->uri->segment(3) == '' && $this->uri->segment(3) != 'profil') ? 'active' : '' ?>">
                <a href="<?= base_url('index.php/admin/dashboard'); ?>"><i class="fas fa-home"></i> Dashboard</a>
            </li>
            <li class="<?= ($this->uri->segment(3) == 'data_siswa') ? 'active' : '' ?>">
                <a href="<?= base_url('index.php/admin/dashboard/data_siswa'); ?>"><i class="fas fa-users"></i> Kelola Siswa</a>
            </li>
            <li class="<?= ($this->uri->segment(3) == 'data_buku') ? 'active' : '' ?>">
                <a href="<?= base_url('index.php/admin/dashboard/data_buku'); ?>"><i class="fas fa-book"></i> Kelola Buku</a>
            </li>
            <li class="<?= ($this->uri->segment(3) == 'transaksi_laporan' || $this->uri->segment(3) == 'transaksi' || $this->uri->segment(3) == 'laporan') ? 'active' : '' ?>">
                <a href="<?= base_url('index.php/admin/dashboard/transaksi_laporan'); ?>"><i class="fas fa-chart-line"></i> Transaksi & Laporan</a>
            </li>
            
            <li class="<?= ($this->uri->segment(3) == 'profil') ? 'active' : '' ?>" style="margin-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 0.5rem;">
                <a href="<?= base_url('index.php/admin/dashboard/profil'); ?>"><i class="fas fa-user-shield"></i> Profil Admin</a>
            </li>
        </ul>
    </nav>
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light">
            <span class="navbar-text ms-auto">
                <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-shield-alt mr-1"></i> Mode Administrator</span>
            </span>
        </nav>
        
        <div class="main-content">