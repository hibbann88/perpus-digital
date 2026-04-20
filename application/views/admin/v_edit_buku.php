<div class="card shadow-sm border-0">
    <div class="card-header bg-white text-warning">
        <h5 class="mb-0 font-weight-bold">Edit Data Buku</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/dashboard/update_buku'); ?>" method="post">
            <input type="hidden" name="id_buku" value="<?= $buku->id_buku; ?>">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" value="<?= $buku->judul; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $buku->penulis; ?>" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= $buku->penerbit; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="<?= $buku->tahun_terbit; ?>" min="1900" max="<?= date('Y') ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $buku->stok; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            <hr>
            <div class="text-right">
                <a href="<?= base_url('admin/dashboard/data_buku'); ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">Update Perubahan</button>
            </div>
        </form>
    </div>
</div>