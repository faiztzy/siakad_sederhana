<?php
// --- BLOK PHP: PERSIAPAN DATA ---

// 1. Baca prodi.json (untuk dropdown)
$prodi_json = file_get_contents('data/prodi.json');
$prodi_data = json_decode($prodi_json, true);

$pilihan_prodi_html = '<option value="">-- Pilih Program Studi --</option>';
if (is_array($prodi_data)) {
    foreach ($prodi_data as $nama_prodi) {
        $nama_prodi_aman = htmlspecialchars($nama_prodi);
        $pilihan_prodi_html .= "<option value=\"{$nama_prodi_aman}\">{$nama_prodi_aman}</option>";
    }
}

// 2. Array Hari
$hari_list = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
$pilihan_hari_html = '<option value="">-- Pilih Hari --</option>';
foreach ($hari_list as $hari) {
    $pilihan_hari_html .= "<option value=\"{$hari}\">{$hari}</option>";
}

// 3. Baca jadwal.json (PENTING: Untuk filter MK di JavaScript)
$jadwal_json_raw = file_get_contents('data/jadwal.json');
$jadwal_data_json = $jadwal_json_raw ?: '{}'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal SIAKAD - Kelola Jadwal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; }
        .card-header-add { background: linear-gradient(135deg, #0d6efd, #0dcaf0); color: white; }
        .card-header-del { background: linear-gradient(135deg, #dc3545, #fd7e14); color: white; }
        .form-label { font-weight: 600; font-size: 0.9rem; }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container py-5">
        
        <div class="text-center mb-5">
            <h1 class="fw-bold"><i class="far fa-calendar-alt text-primary"></i> Manajemen Jadwal Kuliah</h1>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-6">
                <div class="card shadow border-0 h-100">
                    <div class="card-header card-header-add">
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Jadwal Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="form_create_jadwal">
                            
                            <div class="mb-3">
                                <label class="form-label">Program Studi</label>
                                <select id="prodi_jadwal_create" class="form-select" required>
                                    <?php echo $pilihan_prodi_html; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Hari</label>
                                    <select id="hari_jadwal_create" class="form-select" required>
                                        <?php echo $pilihan_hari_html; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jam Mulai</label>
                                    <input type="time" id="jam_jadwal_create" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Mata Kuliah</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <input type="text" id="mk_jadwal_create" class="form-control" placeholder="Contoh : Pemrograman Web" required>
                                </div>
                            </div>

                            <button type="submit" id="btn_create" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i>Simpan Jadwal
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow border-0 h-100">
                    <div class="card-header card-header-del">
                        <h5 class="mb-0"><i class="fas fa-trash-alt me-2"></i>Hapus Jadwal</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-light border small text-muted">
                            <i class="fas fa-info-circle me-1"></i> Pilih Prodi terlebih dahulu untuk memuat daftar mata kuliah yang tersedia.
                        </div>

                        <form id="form_delete_jadwal">
                            <div class="mb-3">
                                <label class="form-label">Program Studi</label>
                                <select id="prodi_jadwal_delete" class="form-select">
                                    <?php echo $pilihan_prodi_html; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Pilih Mata Kuliah untuk Dihapus</label>
                                <select id="mk_jadwal_delete" class="form-select" disabled>
                                    <option value="">-- Pilih Prodi Dulu --</option>
                                </select>
                            </div>

                            <button type="submit" id="btn_delete" class="btn btn-danger w-100" disabled>
                                <i class="fas fa-times-circle me-2"></i>Hapus Jadwal Permanen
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
        
        // Data Jadwal (Parsed from PHP)
        const jadwalData = <?php echo $jadwal_data_json; ?>;

        // Elements
        const prodiDeleteSelect = document.getElementById('prodi_jadwal_delete');
        const mkDeleteSelect = document.getElementById('mk_jadwal_delete');
        const btnDelete = document.getElementById('btn_delete');

        // --- 1. LOGIKA POPULATE DROPDOWN DELETE ---
        prodiDeleteSelect.addEventListener('change', function() {
            const selectedProdi = this.value;
            
            // Reset Dropdown MK
            mkDeleteSelect.innerHTML = '<option value="">-- Pilih Mata Kuliah --</option>';
            mkDeleteSelect.disabled = true;
            btnDelete.disabled = true;

            if (selectedProdi && jadwalData[selectedProdi]) {
                const mks = jadwalData[selectedProdi];
                
                if (mks.length > 0) {
                    mkDeleteSelect.disabled = false;
                    mks.forEach(jadwal => {
                        // Format Tampilan: MK (Hari - Jam)
                        const optionText = `${jadwal.mk} (${jadwal.hari}, ${jadwal.jam})`;
                        const option = new Option(optionText, jadwal.mk);
                        mkDeleteSelect.add(option);
                    });
                } else {
                    mkDeleteSelect.innerHTML = '<option value="">-- Tidak ada jadwal aktif --</option>';
                }
            } else if (selectedProdi) {
                mkDeleteSelect.innerHTML = '<option value="">-- Data prodi tidak ditemukan --</option>';
            } else {
                mkDeleteSelect.innerHTML = '<option value="">-- Pilih Prodi Dulu --</option>';
            }
        });

        // Enable button delete only if MK is selected
        mkDeleteSelect.addEventListener('change', function() {
            btnDelete.disabled = this.value === "";
        });


        // --- 2. LOGIKA CREATE (POST) DENGAN SWEET ALERT ---
        document.getElementById('form_create_jadwal').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const btn = document.getElementById('btn_create');
            const prodi = document.getElementById('prodi_jadwal_create').value;
            const hari = document.getElementById('hari_jadwal_create').value;
            const jam = document.getElementById('jam_jadwal_create').value;
            const mk = document.getElementById('mk_jadwal_create').value;

            // Button Loading State
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
            btn.disabled = true;

            const dataPayload = { hari, jam, mk };

            try {
                const response = await fetch(`${BASE_URL}?resource=jadwal&prodi=${prodi}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(dataPayload)
                });
                const result = await response.json();

                if (response.ok) {
                    // SweetAlert Sukses
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Disimpan!',
                        text: `Jadwal ${mk} telah ditambahkan.`,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // Reload setelah alert
                    });
                } else {
                    // SweetAlert Gagal Logic
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: result.error || 'Terjadi kesalahan yang tidak diketahui.'
                    });
                }
            } catch (err) {
                btn.innerHTML = originalText;
                btn.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Koneksi',
                    text: err.message
                });
            }
        });

        // --- 3. LOGIKA DELETE (DELETE) DENGAN SWEET ALERT ---
        document.getElementById('form_delete_jadwal').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const prodi = prodiDeleteSelect.value;
            const mk = mkDeleteSelect.value;

            // Konfirmasi SwA2
            const confirmResult = await Swal.fire({
                title: 'Hapus Jadwal?',
                html: `Anda akan menghapus jadwal <b>${mk}</b> dari Prodi <b>${prodi}</b>.<br>Tindakan ini tidak dapat dibatalkan!`,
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
                    title: 'Sedang Menghapus...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                try {
                    const response = await fetch(`${BASE_URL}?resource=jadwal&prodi=${prodi}&mk=${mk}`, {
                        method: 'DELETE'
                    });
                    const result = await response.json();

                    if (response.ok) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data jadwal berhasil dihapus.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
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
                        title: 'Kesalahan Koneksi',
                        text: err.message
                    });
                }
            }
        });
    </script>
</body>
</html>