<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 font-weight-bold text-primary">Input Peminjaman Baru</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/dashboard/simpan_transaksi') ?>" method="POST">
                        
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Buku yang Dipinjam</label>
                            <select name="id_buku" class="form-control custom-select" required>
                                <option value="">-- Pilih Judul Buku --</option>
                                <?php foreach($buku as $b): ?>
                                    <option value="<?= $b->id_buku ?>"><?= $b->judul ?> (Stok: <?= $b->stok ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Cari Siswa</label>
                            <div class="input-group">
                                <input type="text" id="search_siswa" class="form-control" placeholder="Ketik nama atau username siswa..." onkeyup="searchSiswa(this.value)" autocomplete="off">
                                <span class="input-group-text" id="search_loading" style="display:none;">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                </span>
                            </div>
                            <div id="siswa_results" class="list-group mt-2" style="max-height: 300px; overflow-y: auto;"></div>
                        </div>

                        <div class="form-group mb-4" id="selected_siswa_section" style="display:none;">
                            <div class="alert alert-success alert-dismissible fade show">
                                <strong><i class="fas fa-check-circle mr-2"></i>Siswa Terpilih:</strong> 
                                <span id="selected_siswa_name" class="font-weight-bold"></span> 
                                <span id="selected_siswa_kelas" class="badge badge-info ml-2"></span>
                                <button type="button" class="close" onclick="clearSiswaResults()" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <input type="hidden" name="id_user" id="id_user" value="">
                            </div>
                        </div>

                        <hr>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                                <i class="fas fa-save mr-2"></i>Simpan Transaksi
                            </button>
                            <a href="<?= base_url('admin/dashboard/laporan') ?>" class="btn btn-light px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6><i class="fas fa-info-circle mr-2"></i> Petunjuk</h6>
                    <p class="small mb-0">
                        Cukup ketikkan nama siswa atau username untuk mencarinya. Pastikan stok buku tersedia sebelum memproses peminjaman.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var searchTimeout;

function searchSiswa(query) {
    // Clear previous timeout
    clearTimeout(searchTimeout);
    
    if (query.trim().length < 1) {
        clearSiswaResults();
        return;
    }

    // Show loading indicator
    document.getElementById("search_loading").style.display = "inline-block";
    
    // Debounce search - wait 300ms before making request
    searchTimeout = setTimeout(function() {
        fetch("<?= base_url('admin/dashboard/search_siswa_all') ?>?query=" + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                // Hide loading
                document.getElementById("search_loading").style.display = "none";
                
                var resultsDiv = document.getElementById("siswa_results");
                resultsDiv.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(function(siswa, index) {
                        var button = document.createElement("button");
                        button.type = "button";
                        button.className = "list-group-item list-group-item-action";
                        button.setAttribute("data-siswa-id", siswa.id_user);
                        
                        var nameHtml = "<strong>" + highlightMatch(siswa.nama_lengkap, query) + "</strong>";
                        var otherHtml = " <small class=\"text-muted\">(" + siswa.username + ") - " + siswa.kelas + "</small>";
                        
                        button.innerHTML = nameHtml + otherHtml;
                        button.onclick = function(e) {
                            e.preventDefault();
                            selectSiswa(siswa.id_user, siswa.nama_lengkap, siswa.kelas);
                        };
                        resultsDiv.appendChild(button);
                    });
                } else {
                    var item = document.createElement("div");
                    item.className = "list-group-item text-muted";
                    item.innerHTML = "<em>Tidak ada siswa yang ditemukan dengan pencarian: \"" + escapeHtml(query) + "\"</em>";
                    resultsDiv.appendChild(item);
                }
            })
            .catch(error => {
                console.error("Search error:", error);
                document.getElementById("search_loading").style.display = "none";
                var resultsDiv = document.getElementById("siswa_results");
                resultsDiv.innerHTML = '<div class="list-group-item text-danger"><em>Error saat mencari siswa</em></div>';
            });
    }, 300);
}

function highlightMatch(text, query) {
    var regex = new RegExp("(" + escapeRegex(query) + ")", "gi");
    return text.replace(regex, "<mark>$1</mark>");
}

function escapeHtml(text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function escapeRegex(text) {
    return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function clearSiswaResults() {
    document.getElementById("siswa_results").innerHTML = '';
    document.getElementById("selected_siswa_section").style.display = "none";
    document.getElementById("search_siswa").value = "";
    document.getElementById("id_user").value = "";
    document.getElementById("search_loading").style.display = "none";
}

function selectSiswa(id_user, nama_lengkap, kelas) {
    document.getElementById("id_user").value = id_user;
    document.getElementById("selected_siswa_name").textContent = nama_lengkap;
    document.getElementById("selected_siswa_kelas").textContent = kelas;
    document.getElementById("selected_siswa_section").style.display = "block";
    document.getElementById("siswa_results").innerHTML = '';
    document.getElementById("search_siswa").value = nama_lengkap;
    document.getElementById("search_loading").style.display = "none";
}

// Clear siswa selection when book is changed
document.addEventListener('DOMContentLoaded', function() {
    var bukuSelect = document.querySelector('select[name="id_buku"]');
    if (bukuSelect) {
        bukuSelect.addEventListener('change', function() {
            // Clear siswa selection when buku changes
            clearSiswaResults();
        });
    }
});
</script>