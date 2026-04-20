-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Apr 2026 pada 09.03
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `peminjaman_buku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `cover` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `stok`, `cover`) VALUES
(11, 'Zero to One', 'Peter Thiel', 'Crown Business', NULL, 13, 'default.jpg'),
(12, 'The Innovators', 'Walter Isaacson', 'Simon & Schuster', NULL, 15, 'default.jpg'),
(13, 'The Clean Coder', 'Robert C. Martin', 'Prentice Hall', NULL, 15, 'default.jpg'),
(14, 'Laskar Pelangi ', 'Andrea Hirata', 'Bentang Pustaka', NULL, 15, 'book_1776394086.jpg'),
(16, 'Filosofi Teras', 'Henry Manampiring', 'Penerbit Buku Kompas', 0000, 16, 'default.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sampah_buku`
--

CREATE TABLE `sampah_buku` (
  `id_sampah` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `cover` varchar(255) DEFAULT NULL,
  `dihapus_oleh` varchar(100) DEFAULT NULL,
  `waktu_hapus` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sampah_siswa`
--

CREATE TABLE `sampah_siswa` (
  `id_sampah` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  `role` enum('admin','siswa') NOT NULL,
  `dihapus_oleh` varchar(100) DEFAULT NULL,
  `waktu_hapus` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_pengembalian_asli` datetime DEFAULT NULL,
  `status` enum('dipinjam','kembali') DEFAULT 'dipinjam',
  `nama_peminjam_luar` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `id_buku`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_pengembalian_asli`, `status`, `nama_peminjam_luar`) VALUES
(14, 21, 11, '2026-04-17', '2026-04-24', NULL, 'dipinjam', NULL),
(15, 19, 13, '2026-04-17', '2026-04-24', NULL, 'dipinjam', NULL),
(16, 22, 14, '2026-04-17', '2026-04-24', NULL, 'dipinjam', NULL),
(18, 24, 14, '2026-04-17', '2026-04-24', '2026-04-17 09:01:50', 'kembali', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  `role` enum('admin','siswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `kelas`, `alamat`, `no_telepon`, `role`) VALUES
(1, 'admin1', 'admin123', 'Administrator Utama', NULL, NULL, NULL, 'admin'),
(19, 'daffaa', '$2y$10$VRQmZ0srhgafLqkT4hSCLupedcQCqQttP0E2/d5mSDAfoKlTyvOTq', 'hibban daffa miqdad', 'XII MPLB', '', '08956471235', 'siswa'),
(20, 'hady', '$2y$10$jaFmN9jnGao54B7JsrXw9O0ossUU5m6DxPIoaHNPPvboA1VBqmAEq', 'hady', 'XII AKL', '', '0895479862', 'siswa'),
(21, 'arief', '$2y$10$.h74OIqVFt08F6Ct393VTuL4bbvwqtUj7koxKVBKOqLmjtwmSdZ2G', 'arief fadilah', 'XII AKL', '', '08965632545', 'siswa'),
(22, 'hibban daffaa', '$2y$10$hiIizjchJS0FvOCiqsKT9eV6mskDWAQ3BghPcxcvjnp244JvExbbm', 'hibban ', 'XII-PPLG', '', '0899456333', 'siswa'),
(23, 'hibbannn', '$2y$10$GCMa78QWFDKwjewVvDPuMeafoJWvaHd1Xap4csmT6JTkeTsjG1JTW', 'hibban daffaa', 'XII-PPLG', '', '0895674256', 'siswa'),
(24, 'hady saja', '$2y$10$phhHFvhaIam3O2GWE1OK6Of09WETQXNVTM0D88XTmMXdc7ixCEgz6', 'hadyyy', 'XII-PPLG', '', '0896521156', 'siswa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
