<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-dark">Data Transaksi & Laporan</h4>
        <button class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambahTransaksi">
            <i class="fas fa-plus mr-1"></i> Tambah Transaksi
        </button>
    </div>

    <div class="card shadow border-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Nama Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($laporan)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>
                    <?php else: ?>
                        <?php $no=1; foreach($laporan as $l): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><b><?= $l->judul ?></b></td>
                            <td>
                                <?php if($l->id_user): ?>
                                    <?= $l->nama_siswa ?> <span class="badge badge-info ml-1"><?= $l->kelas ?></span>
                                <?php else: ?>
                                    <?= $l->nama_peminjam_luar ?> <span class="badge badge-secondary ml-1">Umum</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($l->tanggal_pinjam)) ?></td>
                            <td>
                                <?php if($l->tanggal_pengembalian_asli): ?>
                                    <?= date('d M Y', strtotime($l->tanggal_pengembalian_asli)) ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($l->status == 'dipinjam'): ?>
                                    <span class="badge badge-warning text-white"><i class="fas fa-clock mr-1"></i> Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($l->status == 'dipinjam'): ?>
                                    <a href="<?= base_url('admin/dashboard/proses_kembali/'.$l->id_transaksi) ?>" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Proses pengembalian buku ini?')">
                                        Kembalikan
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahTransaksi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-handshake mr-2"></i>Tambah Transaksi Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/dashboard/simpan_transaksi') ?>" method="POST">
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Pilih Buku</label>
                        <select name="id_buku" class="form-control" required>
                            <option value="">-- Pilih Buku yang Tersedia --</option>
                            <?php foreach($buku as $b): ?>
                                <option value="<?= $b->id_buku ?>"><?= $b->judul ?> (Stok: <?= $b->stok ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Tipe Peminjam</label>
                        <select name="tipe_peminjam" id="tipePeminjam" class="form-control" onchange="toggleFormPeminjam()" required>
                            <option value="siswa">Siswa (Terdaftar)</option>
                            <option value="umum">Umum (Luar Sekolah)</option>
                        </select>
                    </div>

                    <div class="form-group" id="formSiswa">
                        <label class="font-weight-bold text-dark">Pilih Siswa</label>
                        <select name="id_user" class="form-control">
                            <option value="">-- Pilih Siswa --</option>
                            <?php foreach($siswa as $s): ?>
                                <option value="<?= $s->id_user ?>"><?= $s->nama_lengkap ?> - <?= $s->kelas ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="formUmum" style="display: none;">
                        <label class="font-weight-bold text-dark">Nama Peminjam Umum</label>
                        <input type="text" name="nama_umum" class="form-control" placeholder="Masukkan nama peminjam...">
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleFormPeminjam() {
    var tipe = document.getElementById("tipePeminjam").value;
    if (tipe === "siswa") {
        document.getElementById("formSiswa").style.display = "block";
        document.getElementById("formUmum").style.display = "none";
    } else {
        document.getElementById("formSiswa").style.display = "none";
        document.getElementById("formUmum").style.display = "block";
    }
}
</script>