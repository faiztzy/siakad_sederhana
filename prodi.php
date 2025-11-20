<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal SIAKAD - Manajemen Prodi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f4f6f9; }
        .card-header-list { background: linear-gradient(45deg, #6610f2, #6f42c1); color: white; }
        .card-header-add { background: linear-gradient(45deg, #198754, #20c997); color: white; }
        .list-group-item { transition: 0.2s; }
        .list-group-item:hover { background-color: #f8f9fa; }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container py-5">
        
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark"><i class="fas fa-university text-purple"></i> Manajemen Program Studi</h1>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="card shadow border-0 h-100">
                    <div class="card-header card-header-list d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Daftar Prodi Tersedia</h5>
                        <button id="btn_refresh" class="btn btn-sm btn-light text-primary">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                    <div class="card-body">
                        
                        <div id="prodi_list_container">
                            <div class="text-center py-4 text-muted">
                                <div class="spinner-border text-primary mb-2" role="status"></div>
                                <p>Memuat data...</p>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer bg-white small text-muted">
                        Total Data: <span id="total_count" class="fw-bold">0</span> Prodi
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow border-0 mb-4">
                    <div class="card-header card-header-add">
                        <h5 class="mb-0"><i class="fas fa-plus-square me-2"></i>Tambah Prodi Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="form_create_prodi">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Program Studi</label>
                                <input type="text" id="nama_prodi_create" class="form-control" placeholder="Contoh : Teknik Informatika" required>
                                <div class="form-text">Pastikan nama prodi belum terdaftar.</div>
                            </div>
                            <button type="submit" id="btn_submit" class="btn btn-success w-100">
                                <i class="fas fa-save me-2"></i>Simpan Prodi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const BASE_URL = 'middleware.php';
        
        // Element References
        const listContainer = document.getElementById('prodi_list_container');
        const totalCountSpan = document.getElementById('total_count');
        const btnRefresh = document.getElementById('btn_refresh');

        // --- 1. FUNGSI READ (LOAD DATA) ---
        const loadProdiList = async () => {
            // Tampilkan spinner kecil saat refresh manual
            if(listContainer.innerHTML === '') {
                listContainer.innerHTML = `
                    <div class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                        <p class="mt-2">Mengambil data terbaru...</p>
                    </div>
                `;
            }
            
            try {
                const response = await fetch(`${BASE_URL}?resource=prodi`, { method: 'GET' });
                const result = await response.json();

                if (Array.isArray(result)) {
                    renderList(result);
                } else {
                    listContainer.innerHTML = `<div class="alert alert-warning">Format data tidak valid.</div>`;
                }
            } catch (err) {
                listContainer.innerHTML = `<div class="alert alert-danger">Gagal memuat data: ${err.message}</div>`;
            }
        };

        // Helper: Render HTML List
        function renderList(data) {
            totalCountSpan.textContent = data.length;
            
            if (data.length === 0) {
                listContainer.innerHTML = `<div class="text-center text-muted fst-italic py-4">Belum ada data Program Studi.</div>`;
                return;
            }

            let html = `<ul class="list-group list-group-flush">`;
            data.forEach(namaProdi => {
                const safeName = namaProdi.replace(/</g, "&lt;").replace(/>/g, "&gt;");
                
                html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="fw-bold text-dark"><i class="fas fa-graduation-cap text-secondary me-2"></i>${safeName}</span>
                        
                        <button class="btn btn-outline-danger btn-sm" onclick="hapusProdi('${safeName}')" title="Hapus Prodi">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </li>
                `;
            });
            html += `</ul>`;
            listContainer.innerHTML = html;
        }

        // --- 2. FUNGSI CREATE (TAMBAH) DENGAN SWEET ALERT ---
        document.getElementById('form_create_prodi').addEventListener('submit', async (e) => {
            e.preventDefault();
            const inputEl = document.getElementById('nama_prodi_create');
            const btnEl = document.getElementById('btn_submit');

            const namaProdi = inputEl.value.trim();
            if(!namaProdi) return;

            // Loading Button State
            const originalBtn = btnEl.innerHTML;
            btnEl.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
            btnEl.disabled = true;

            try {
                const response = await fetch(`${BASE_URL}?resource=prodi`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nama_prodi: namaProdi })
                });
                const result = await response.json();

                btnEl.innerHTML = originalBtn;
                btnEl.disabled = false;

                if (response.ok && !result.error) {
                    // Sukses: Reset form & Reload list
                    inputEl.value = '';
                    loadProdiList(); 
                    
                    // SweetAlert Sukses
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Program Studi baru berhasil ditambahkan.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    throw new Error(result.error || 'Gagal menyimpan data');
                }

            } catch (err) {
                btnEl.innerHTML = originalBtn;
                btnEl.disabled = false;
                
                // SweetAlert Error
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menyimpan',
                    text: err.message
                });
            }
        });

        // --- 3. FUNGSI DELETE (HAPUS) DENGAN SWEET ALERT ---
        window.hapusProdi = async (namaProdi) => {
            // 1. Konfirmasi dengan SweetAlert
            const confirmResult = await Swal.fire({
                title: 'Apakah Anda yakin?',
                text: `Prodi "${namaProdi}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545', // Warna Merah Bootstrap
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            });

            // Jika user klik tombol konfirmasi (Ya, Hapus!)
            if (confirmResult.isConfirmed) {
                
                // Tampilkan Loading
                Swal.fire({
                    title: 'Menghapus...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                try {
                    const response = await fetch(`${BASE_URL}?resource=prodi`, {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ nama_prodi: namaProdi })
                    });
                    const result = await response.json();

                    if (response.ok && !result.error) {
                        loadProdiList(); // Refresh list
                        
                        // SweetAlert Sukses
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: `Prodi "${namaProdi}" telah dihapus.`,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        throw new Error(result.error || 'Gagal menghapus data server');
                    }
                } catch (err) {
                    // SweetAlert Error
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menghapus',
                        text: err.message
                    });
                }
            }
        };

        // --- INITIALIZATION ---
        btnRefresh.addEventListener('click', loadProdiList);
        document.addEventListener('DOMContentLoaded', loadProdiList);

    </script>
</body>
</html>