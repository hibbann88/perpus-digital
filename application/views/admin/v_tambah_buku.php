<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white text-primary">
            <h5 class="mb-0 font-weight-bold">Form Tambah Buku</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/dashboard/simpan_buku'); ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Judul Buku</label>
                            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul..." required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Penulis</label>
                            <input type="text" name="penulis" class="form-control" placeholder="Nama penulis..." required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit..." required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun" min="1900" max="<?= date('Y') ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" placeholder="0" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                <div class="form-group mt-2">
                    <label>Cover Buku <small class="text-muted">(Opsional. Format: JPG/PNG, Max 2MB)</small></label>
                    <input type="file" name="cover" class="form-control-file">
                </div>
                <hr>
                <div class="text-right">
                    <a href="<?= base_url('admin/dashboard/data_buku'); ?>" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>