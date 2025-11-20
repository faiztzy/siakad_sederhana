<?php
// --- BLOK PHP: PERSIAPAN DATA ---
// (Tidak ada perubahan pada logika backend, hanya tampilan)
$prodi_json = file_get_contents('data/prodi.json');
$prodi_data = json_decode($prodi_json, true);

$pilihan_prodi_html = '<option value="">-- Pilih Program Studi --</option>';
if (is_array($prodi_data)) {
    foreach ($prodi_data as $nama_prodi) {
        $nama_prodi_aman = htmlspecialchars($nama_prodi);
        $pilihan_prodi_html .= "<option value=\"{$nama_prodi_aman}\">{$nama_prodi_aman}</option>";
    }
}

// 2. Baca mahasiswa.json
$mahasiswa_json = file_get_contents('data/mahasiswa.json');
$mahasiswa_data_json = $mahasiswa_json ?: '{}'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik Sederhana</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f6f9;
        }
        .card-header-custom {
            background: linear-gradient(45deg, #0d6efd, #0a58ca);
            color: white;
        }
        .info-text {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container py-5">
        
        <div class="text-center mb-5">
            <h1 class="fw-bold text-primary"><i class="fas fa-university"></i> Portal Akademik Terdistribusi</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header card-header-custom">
                        <h5 class="mb-0"><i class="fas fa-search me-2"></i>Cari Mahasiswa</h5>
                    </div>
                    <div class="card-body">
                        <p class="info-text mb-3">Pilih Prodi terlebih dahulu untuk memuat daftar mahasiswa.</p>
                        
                        <form id="form_read" onsubmit="return false;"> 
                            <div class="mb-3">
                                <label class="form-label fw-bold">Program Studi</label>
                                <select id="filter_prodi" class="form-select">
                                    <?php echo $pilihan_prodi_html; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="nim_read" class="form-label fw-bold">Mahasiswa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-graduate"></i></span>
                                    <input type="text" id="nim_read" class="form-control" list="nim_list" placeholder="Pilih Prodi Dulu..." disabled autocomplete="off">
                                </div>
                                <datalist id="nim_list">
                                    </datalist>
                            </div>

                            <div class="d-grid gap-2">
                                <button id="btn_read" class="btn btn-primary">
                                    <i class="fas fa-eye me-2"></i>Tampilkan Transkrip
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow border-0" style="min-height: 400px;">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 text-secondary"><i class="fas fa-file-alt me-2"></i>Hasil Data Transkrip</h5>
                    </div>
                    <div class="card-body" id="result_container">
                        <div class="text-center text-muted py-5" id="placeholder_text">
                            <i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i>
                            <p>Silakan lakukan pencarian untuk melihat<br>Profil, Nilai, dan Jadwal Mahasiswa.</p>
                        </div>

                        <div id="content_area" class="d-none">
                            <div class="alert alert-light border border-primary-subtle d-flex align-items-center mb-4" role="alert">
                                <i class="fas fa-id-card fa-2x text-primary me-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-0 fw-bold" id="out_nama">-</h5>
                                    <span class="badge bg-primary" id="out_prodi">-</span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold text-decoration-underline mb-3">Transkrip Nilai</h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped table-sm table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Mata Kuliah</th>
                                                    <th class="text-center" style="width: 50px;">Nilai</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_nilai">
                                                </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h6 class="fw-bold text-decoration-underline mb-3">Jadwal Kuliah</h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm border">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>Hari / Jam</th>
                                                    <th>Mata Kuliah</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_jadwal">
                                                </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div> </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const BASE_URL = 'middleware.php';
        
        // 1. Ambil data mahasiswa dari PHP
        const mahasiswaData = <?php echo $mahasiswa_data_json; ?>;

        const prodiSelect = document.getElementById('filter_prodi');
        const nimInput = document.getElementById('nim_read');
        const nimList = document.getElementById('nim_list');
        
        // Elemen Output UI
        const placeholderText = document.getElementById('placeholder_text');
        const contentArea = document.getElementById('content_area');
        const resultContainer = document.getElementById('result_container');
        
        const outNama = document.getElementById('out_nama');
        const outProdi = document.getElementById('out_prodi');
        const tbodyNilai = document.getElementById('tbody_nilai');
        const tbodyJadwal = document.getElementById('tbody_jadwal');

        // 2. Logika Filter Prodi -> NIM
        prodiSelect.addEventListener('change', function() {
            const selectedProdi = this.value;
            
            // Reset Form
            nimInput.value = '';
            nimList.innerHTML = '';
            nimInput.disabled = true;
            resetView(); // Sembunyikan hasil lama

            if (selectedProdi) {
                nimInput.disabled = false;
                let found = false;

                for (const nim in mahasiswaData) {
                    if (mahasiswaData[nim].prodi === selectedProdi) {
                        const mhs = mahasiswaData[nim];
                        const option = document.createElement('option');
                        option.value = nim; 
                        option.label = mhs.nama; 
                        nimList.appendChild(option);
                        found = true;
                    }
                }

                if (found) {
                    nimInput.placeholder = "Ketik NIM atau Nama...";
                    nimInput.focus();
                } else {
                    nimInput.placeholder = "Tidak ada data di prodi ini";
                    nimInput.disabled = true;
                }
            } else {
                nimInput.placeholder = "Pilih Prodi Dulu...";
            }
        });

        function resetView() {
            contentArea.classList.add('d-none');
            placeholderText.classList.remove('d-none');
            placeholderText.innerHTML = `<i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i><p>Silakan lakukan pencarian...</p>`;
        }

        function showError(msg) {
            contentArea.classList.add('d-none');
            placeholderText.classList.remove('d-none');
            placeholderText.innerHTML = `<div class="text-danger"><i class="fas fa-exclamation-circle fa-3x mb-2"></i><p class="fw-bold">${msg}</p></div>`;
        }

        // 3. Logika Tombol "Tampilkan Transkrip"
        document.getElementById('btn_read').addEventListener('click', async function() {
            const btn = this;
            const nim = nimInput.value.trim();
            const selectedProdi = prodiSelect.value;
            
            if (!selectedProdi || !nim) { 
                alert("Harap lengkapi form filter dan pencarian!"); 
                return; 
            }

            // Validasi Lokal
            const mhs = mahasiswaData[nim];
            if (!mhs) {
                showError(`NIM ${nim} tidak ditemukan di database lokal.`);
                return;
            }
            if (mhs.prodi !== selectedProdi) {
                showError(`Mahasiswa ini terdaftar di ${mhs.prodi}, bukan ${selectedProdi}.`);
                return;
            }

            // Loading UI
            const originalBtnText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
            btn.disabled = true;
            placeholderText.innerHTML = '<div class="text-primary"><span class="spinner-border" role="status"></span><p class="mt-2">Menghubungi Server Terdistribusi...</p></div>';

            try {
                const response = await fetch(`${BASE_URL}?nim=${nim}`); 
                const data = await response.json();
                
                btn.innerHTML = originalBtnText;
                btn.disabled = false;

                if(data.error) {
                    showError(`Server Error: ${data.error}`);
                } else {
                    // --- SUKSES: TAMPILKAN DATA ---
                    placeholderText.classList.add('d-none');
                    contentArea.classList.remove('d-none');

                    // 1. Isi Profil
                    outNama.textContent = data.profil_mahasiswa.nama;
                    outProdi.textContent = data.profil_mahasiswa.prodi;

                    // 2. Isi Transkrip
                    tbodyNilai.innerHTML = '';
                    if (Array.isArray(data.transkrip_nilai) && data.transkrip_nilai.length > 0) {
                        data.transkrip_nilai.forEach(n => {
                            // Warna badge nilai
                            let badgeColor = 'bg-secondary';
                            if (['A', 'A-', 'B+'].includes(n.nilai)) badgeColor = 'bg-success';
                            else if (['B', 'B-', 'C+'].includes(n.nilai)) badgeColor = 'bg-primary';
                            else if (['C', 'D'].includes(n.nilai)) badgeColor = 'bg-warning text-dark';
                            else if (['E'].includes(n.nilai)) badgeColor = 'bg-danger';

                            const row = `
                                <tr>
                                    <td>${n.mk}</td>
                                    <td class="text-center"><span class="badge ${badgeColor} rounded-pill">${n.nilai}</span></td>
                                </tr>
                            `;
                            tbodyNilai.innerHTML += row;
                        });
                    } else {
                        tbodyNilai.innerHTML = '<tr><td colspan="2" class="text-center text-muted">Belum ada nilai.</td></tr>';
                    }

                    // 3. Isi Jadwal
                    tbodyJadwal.innerHTML = '';
                    if (Array.isArray(data.jadwal_prodi) && data.jadwal_prodi.length > 0) {
                        data.jadwal_prodi.forEach(j => {
                            const row = `
                                <tr>
                                    <td><span class="fw-bold">${j.hari}</span> <br> <small class="text-muted">${j.jam}</small></td>
                                    <td class="align-middle">${j.mk}</td>
                                </tr>
                            `;
                            tbodyJadwal.innerHTML += row;
                        });
                    } else {
                        tbodyJadwal.innerHTML = '<tr><td colspan="2" class="text-center text-muted fst-italic">Tidak ada jadwal kuliah.</td></tr>';
                    }
                }
            } catch (err) {
                btn.innerHTML = originalBtnText;
                btn.disabled = false;
                showError(`Gagal terkoneksi ke Middleware: ${err.message}`);
            }
        });
    </script>
</body>
</html>