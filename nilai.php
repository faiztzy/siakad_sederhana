<?php
// --- BLOK PHP: PERSIAPAN DATA ---

// 1. Baca prodi.json
$prodi_json = file_get_contents('data/prodi.json');
$prodi_data = json_decode($prodi_json, true);

$pilihan_prodi_html = '<option value="">-- Pilih Program Studi --</option>';
if (is_array($prodi_data)) {
    foreach ($prodi_data as $nama_prodi) {
        $nama_prodi_aman = htmlspecialchars($nama_prodi);
        $pilihan_prodi_html .= "<option value=\"{$nama_prodi_aman}\">{$nama_prodi_aman}</option>";
    }
}

// 2. Baca Data Lain (dikirim ke JS)
$mahasiswa_json = file_get_contents('data/mahasiswa.json');
$mahasiswa_data_json = $mahasiswa_json ?: '{}'; 

$jadwal_json = file_get_contents('data/jadwal.json');
$jadwal_data_json = $jadwal_json ?: '{}';

// 3. Opsi Nilai Huruf
$nilai_list = ["A", "A-", "B+", "B", "B-", "C+", "C", "C-", "D", "E"];
$pilihan_nilai_html = '<option value="">-- Pilih --</option>';
foreach ($nilai_list as $nilai) {
    $pilihan_nilai_html .= "<option value=\"{$nilai}\">{$nilai}</option>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal SIAKAD - Kelola Nilai</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f4f6f9; }
        .card { border: none; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05); }
        .nav-tabs .nav-link { color: #495057; font-weight: 500; }
        .nav-tabs .nav-link.active { color: #0d6efd; border-bottom: 3px solid #0d6efd; font-weight: bold; }
        .tab-content { background: white; padding: 2rem; border: 1px solid #dee2e6; border-top: none; border-radius: 0 0 0.375rem 0.375rem; }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container py-5">
        
        <div class="text-center mb-4">
            <h1 class="fw-bold text-dark"><i class="fas fa-chart-bar text-primary"></i> Manajemen Nilai Mahasiswa</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <ul class="nav nav-tabs nav-fill" id="nilaiTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="create-tab" data-bs-toggle="tab" data-bs-target="#create-pane" type="button" role="tab">
                            <i class="fas fa-plus-circle me-2"></i>Input Nilai
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="update-tab" data-bs-toggle="tab" data-bs-target="#update-pane" type="button" role="tab">
                            <i class="fas fa-edit me-2"></i>Edit Nilai
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="delete-tab" data-bs-toggle="tab" data-bs-target="#delete-pane" type="button" role="tab">
                            <i class="fas fa-trash-alt me-2"></i>Hapus Nilai
                        </button>
                    </li>
                </ul>

                <div class="tab-content shadow-sm" id="nilaiTabContent">
                    
                    <div class="tab-pane fade show active" id="create-pane" role="tabpanel">
                        <h5 class="mb-3 text-success fw-bold">Form Input Nilai Baru</h5>
                        
                        <form id="form_create_nilai">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Program Studi</label>
                                <select id="prodi_nilai_create" class="form-select" required>
                                    <?php echo $pilihan_prodi_html; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Mahasiswa</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-graduate"></i></span>
                                        <input type="text" id="nim_nilai_create" class="form-control" list="nim_list_create" placeholder="Pilih Prodi Dulu..." disabled required autocomplete="off">
                                    </div>
                                    <datalist id="nim_list_create"></datalist>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Nilai Huruf</label>
                                    <select id="nilai_nilai_create" class="form-select" required>
                                        <?php echo $pilihan_nilai_html; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Mata Kuliah</label>
                                <select id="mk_nilai_create" class="form-select" disabled required>
                                    <option value="">-- Pilih Prodi Dulu --</option>
                                </select>
                            </div>

                            <button type="submit" id="btn_create" class="btn btn-success w-100">
                                <i class="fas fa-save me-2"></i>Simpan Nilai
                            </button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="update-pane" role="tabpanel">
                        <h5 class="mb-3 text-warning fw-bold">Update Nilai Mahasiswa</h5>

                        <form id="form_update_nilai">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Program Studi</label>
                                <select id="prodi_nilai_update" class="form-select" required>
                                    <?php echo $pilihan_prodi_html; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Mahasiswa</label>
                                    <input type="text" id="nim_nilai_update" class="form-control" list="nim_list_update" placeholder="Pilih Prodi Dulu..." disabled required autocomplete="off">
                                    <datalist id="nim_list_update"></datalist>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Nilai Baru</label>
                                    <select id="nilai_nilai_update" class="form-select" required>
                                        <?php echo $pilihan_nilai_html; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Mata Kuliah</label>
                                <select id="mk_nilai_update" class="form-select" disabled required>
                                    <option value="">-- Pilih Prodi Dulu --</option>
                                </select>
                            </div>

                            <button type="submit" id="btn_update" class="btn btn-warning w-100 text-dark fw-bold">
                                <i class="fas fa-edit me-2"></i>Perbarui Nilai
                            </button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="delete-pane" role="tabpanel">
                        <h5 class="mb-3 text-danger fw-bold">Hapus Nilai Mahasiswa</h5>

                        <form id="form_delete_nilai">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Program Studi</label>
                                <select id="prodi_nilai_delete" class="form-select" required>
                                    <?php echo $pilihan_prodi_html; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mahasiswa</label>
                                <input type="text" id="nim_nilai_delete" class="form-control" list="nim_list_delete" placeholder="Pilih Prodi Dulu..." disabled required autocomplete="off">
                                <datalist id="nim_list_delete"></datalist>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Mata Kuliah yang akan dihapus</label>
                                <select id="mk_nilai_delete" class="form-select" disabled required>
                                    <option value="">-- Pilih Prodi Dulu --</option>
                                </select>
                            </div>

                            <button type="submit" id="btn_delete" class="btn btn-danger w-100">
                                <i class="fas fa-trash-alt me-2"></i>Hapus Data Nilai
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
        
        // Data dari PHP
        const mahasiswaData = <?php echo $mahasiswa_data_json; ?>;
        const jadwalData = <?php echo $jadwal_data_json; ?>;

        // --- FUNGSI FILTER DINAMIS ---
        // Fungsi ini mengatur interaksi dropdown Prodi -> NIM -> MK
        function updateFormFilters(prodiSelectElement, nimInputElement, mkSelectElement) {
            const selectedProdi = prodiSelectElement.value;
            const datalistId = nimInputElement.getAttribute('list');
            const datalistElement = document.getElementById(datalistId);

            // Reset Fields
            nimInputElement.value = ''; 
            datalistElement.innerHTML = ''; 
            mkSelectElement.innerHTML = '<option value="">-- Pilih MK --</option>';
            
            nimInputElement.disabled = true;
            mkSelectElement.disabled = true;

            if (selectedProdi) {
                // 1. Isi Datalist NIM berdasarkan Prodi
                nimInputElement.disabled = false;
                let hasNims = false;
                for (const nim in mahasiswaData) {
                    if (mahasiswaData[nim].prodi === selectedProdi) {
                        const mhs = mahasiswaData[nim];
                        datalistElement.innerHTML += `<option value="${nim}">${mhs.nama}</option>`;
                        hasNims = true;
                    }
                }
                nimInputElement.placeholder = hasNims ? 'Ketik NIM atau Nama...' : 'Tidak ada data mahasiswa';

                // 2. Isi Dropdown MK berdasarkan Prodi
                mkSelectElement.disabled = false;
                const mksForProdi = jadwalData[selectedProdi];
                if (mksForProdi && mksForProdi.length > 0) {
                    mksForProdi.forEach(jadwal => {
                        mkSelectElement.innerHTML += `<option value="${jadwal.mk}">${jadwal.mk}</option>`;
                    });
                } else {
                    mkSelectElement.innerHTML = '<option value="">-- Tidak ada data MK --</option>';
                }
            } else {
                nimInputElement.placeholder = 'Pilih Prodi Dulu...';
                mkSelectElement.innerHTML = '<option value="">-- Pilih Prodi Dulu --</option>';
            }
        }

        // Pasang Event Listener untuk setiap tab (Create, Update, Delete)
        ['create', 'update', 'delete'].forEach(action => {
            const prodiEl = document.getElementById(`prodi_nilai_${action}`);
            const nimEl = document.getElementById(`nim_nilai_${action}`);
            const mkEl = document.getElementById(`mk_nilai_${action}`);
            
            prodiEl.addEventListener('change', () => updateFormFilters(prodiEl, nimEl, mkEl));
        });

        // --- 1. LOGIKA CREATE (POST) ---
        document.getElementById('form_create_nilai').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btn_create');
            
            const prodi = document.getElementById('prodi_nilai_create').value;
            const nim = document.getElementById('nim_nilai_create').value;
            const mk = document.getElementById('mk_nilai_create').value;
            const nilai = document.getElementById('nilai_nilai_create').value;

            // UI Loading Button
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
            btn.disabled = true;

            try {
                const response = await fetch(`${BASE_URL}?resource=nilai&nim=${nim}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ prodi, mk, nilai })
                });
                const result = await response.json();
                
                btn.innerHTML = originalText;
                btn.disabled = false;

                if (response.status === 201) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: result.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    document.getElementById('form_create_nilai').reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: result.error
                    });
                }
            } catch (err) {
                btn.innerHTML = originalText;
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Error Sistem',
                    text: err.message
                });
            }
        });

        // --- 2. LOGIKA UPDATE (PUT) ---
        document.getElementById('form_update_nilai').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btn_update');
            
            const prodi = document.getElementById('prodi_nilai_update').value;
            const nim = document.getElementById('nim_nilai_update').value;
            const mk = document.getElementById('mk_nilai_update').value;
            const nilai_baru = document.getElementById('nilai_nilai_update').value;

            // UI Loading
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Updating...';
            btn.disabled = true;
            const originalText = '<i class="fas fa-edit me-2"></i>Perbarui Nilai';

            try {
                const response = await fetch(`${BASE_URL}?resource=nilai&nim=${nim}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ prodi, mk, nilai_baru })
                });
                const result = await response.json();
                
                btn.innerHTML = originalText;
                btn.disabled = false;

                if (response.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Update Berhasil!',
                        text: result.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Update',
                        text: result.error
                    });
                }
            } catch (err) {
                btn.innerHTML = originalText;
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Error Sistem',
                    text: err.message
                });
            }
        });

        // --- 3. LOGIKA DELETE (DELETE) ---
        document.getElementById('form_delete_nilai').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const prodi = document.getElementById('prodi_nilai_delete').value;
            const nim = document.getElementById('nim_nilai_delete').value;
            const mk = document.getElementById('mk_nilai_delete').value;

            // Konfirmasi SweetAlert
            const confirmResult = await Swal.fire({
                title: 'Hapus Nilai?',
                html: `Anda akan menghapus nilai mata kuliah <b>${mk}</b> untuk NIM <b>${nim}</b>.<br>Tindakan ini permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            });

            if (confirmResult.isConfirmed) {
                
                // Tampilkan Loading Overlay
                Swal.fire({
                    title: 'Menghapus...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                try {
                    const response = await fetch(`${BASE_URL}?resource=nilai&nim=${nim}&mk=${mk}&prodi=${prodi}`, {
                        method: 'DELETE'
                    });
                    const result = await response.json();
                    
                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: result.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        // Opsional: Reset field MK agar user tidak klik hapus 2x
                        document.getElementById('mk_nilai_delete').value = '';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: result.error
                        });
                    }
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Sistem',
                        text: err.message
                    });
                }
            }
        });
    </script>
</body>
</html>