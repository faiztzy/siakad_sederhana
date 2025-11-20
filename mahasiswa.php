<?php
// --- BLOK PHP: DATA PRODI ---
$prodi_json = file_get_contents('data/prodi.json');
$prodi_data = json_decode($prodi_json, true);

$pilihan_prodi_html = '<option value="">-- Pilih Program Studi --</option>';
if (is_array($prodi_data)) {
    foreach ($prodi_data as $nama_prodi) {
        $nama_prodi_aman = htmlspecialchars($nama_prodi);
        $pilihan_prodi_html .= "<option value=\"{$nama_prodi_aman}\">{$nama_prodi_aman}</option>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal SIAKAD - Kelola Mahasiswa</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; }
        
        /* Styling Accordion Custom */
        .accordion-item { border: none; margin-bottom: 10px; border-radius: 8px !important; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .accordion-button { font-weight: 600; }
        .accordion-button:focus { box-shadow: none; }
        
        /* Warna Header Accordion Saat Aktif */
        .acc-create:not(.collapsed) { background-color: #d1e7dd; color: #0f5132; }
        .acc-edit:not(.collapsed) { background-color: #fff3cd; color: #664d03; }
        .acc-delete:not(.collapsed) { background-color: #f8d7da; color: #842029; }

        /* Ikon di Header */
        .accordion-button i { width: 25px; }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container py-5">
        
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark"><i class="fas fa-users-cog text-primary"></i> Kelola Mahasiswa</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="accordion" id="accordionMahasiswa">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button acc-create" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCreate" aria-expanded="true">
                                <i class="fas fa-user-plus me-2"></i> Tambah Mahasiswa Baru
                            </button>
                        </h2>
                        <div id="collapseCreate" class="accordion-collapse collapse show" data-bs-parent="#accordionMahasiswa">
                            <div class="accordion-body p-4">
                                <form id="form_create">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label fw-bold">NIM</label>
                                            <input type="text" id="nim_create" class="form-control" placeholder="Cth: 2477" required>
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label class="form-label fw-bold">Nama Lengkap</label>
                                            <input type="text" id="nama_create" class="form-control" placeholder="Cth: Sugeng Tumbler" required>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Program Studi</label>
                                        <select id="prodi_create" class="form-select" required>
                                            <?php echo $pilihan_prodi_html; ?>
                                        </select>
                                    </div>
                                    <button type="submit" id="btn_create" class="btn btn-success w-100">
                                        <i class="fas fa-save me-2"></i>Simpan Data
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed acc-edit" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEdit">
                                <i class="fas fa-user-edit me-2"></i> Edit Data Mahasiswa
                            </button>
                        </h2>
                        <div id="collapseEdit" class="accordion-collapse collapse" data-bs-parent="#accordionMahasiswa">
                            <div class="accordion-body p-4">
                                
                                <div class="alert alert-warning d-flex align-items-center border-0 shadow-sm mb-4">
                                    <i class="fas fa-search me-3 fs-4"></i>
                                    <div class="w-100">
                                        <label class="small fw-bold mb-1">Cari Mahasiswa berdasarkan NIM:</label>
                                        <div class="input-group">
                                            <input type="text" id="nim_edit_search" class="form-control" placeholder="Masukkan NIM...">
                                            <button class="btn btn-dark" type="button" id="btn_search_edit">Cari</button>
                                        </div>
                                    </div>
                                </div>

                                <fieldset id="fieldset_edit" disabled>
                                    <form id="form_edit">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Lengkap</label>
                                            <input type="text" id="nama_edit" class="form-control" required>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Program Studi</label>
                                            <select id="prodi_edit" class="form-select" required>
                                                <?php echo $pilihan_prodi_html; ?>
                                            </select>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" id="btn_update" class="btn btn-warning w-100 fw-bold">
                                                <i class="fas fa-sync-alt me-2"></i>Update Data
                                            </button>
                                            <button type="button" id="btn_cancel_edit" class="btn btn-outline-secondary">Batal</button>
                                        </div>
                                    </form>
                                </fieldset>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed acc-delete" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDelete">
                                <i class="fas fa-user-minus me-2"></i> Hapus Mahasiswa
                            </button>
                        </h2>
                        <div id="collapseDelete" class="accordion-collapse collapse" data-bs-parent="#accordionMahasiswa">
                            <div class="accordion-body p-4">
                                <div class="alert alert-danger bg-danger-subtle border-0 text-danger">
                                    <i class="fas fa-exclamation-triangle me-1"></i> <strong>Perhatian:</strong> Data yang dihapus tidak dapat dikembalikan.
                                </div>
                                <form id="form_delete" onsubmit="return false;">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Masukkan NIM</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                            <input type="text" id="nim_delete" class="form-control" placeholder="Contoh: 2477">
                                        </div>
                                    </div>
                                    <button id="btn_delete" class="btn btn-danger w-100">
                                        <i class="fas fa-trash-alt me-2"></i>Hapus Permanen
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div> 
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const BASE_URL = 'middleware.php';

        // --- 1. LOGIKA CREATE (POST) ---
        document.getElementById('form_create').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btn_create');
            
            const nim = document.getElementById('nim_create').value;
            const nama = document.getElementById('nama_create').value;
            const prodi = document.getElementById('prodi_create').value;

            if (!prodi) { Swal.fire('Peringatan', 'Pilih Program Studi!', 'warning'); return; }

            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
            btn.disabled = true;

            try {
                const response = await fetch(`${BASE_URL}?resource=mahasiswa`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nim, nama, prodi })
                });
                const result = await response.json();

                btn.innerHTML = originalText;
                btn.disabled = false;

                if (response.ok && !result.error) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: `Mahasiswa ${nama} ditambahkan.`, timer: 2000, showConfirmButton: false });
                    document.getElementById('form_create').reset();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: result.error });
                }
            } catch (err) {
                btn.innerHTML = originalText;
                btn.disabled = false;
                Swal.fire({ icon: 'error', title: 'Error', text: err.message });
            }
        });

        // --- 2. LOGIKA SEARCH UNTUK EDIT ---
        const fieldsetEdit = document.getElementById('fieldset_edit');
        const nimEditSearch = document.getElementById('nim_edit_search');
        const btnSearchEdit = document.getElementById('btn_search_edit');

        btnSearchEdit.addEventListener('click', async () => {
            const nim = nimEditSearch.value.trim();
            if (!nim) { Swal.fire('Info', 'Masukkan NIM terlebih dahulu.', 'info'); return; }

            const originalHtml = btnSearchEdit.innerHTML;
            btnSearchEdit.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            btnSearchEdit.disabled = true;

            try {
                const response = await fetch(`${BASE_URL}?resource=mahasiswa&nim=${nim}`);
                if (!response.ok) throw new Error("Mahasiswa tidak ditemukan.");
                
                const data = await response.json();
                let mhs = null;

                // Adaptasi respon server
                if(data.profil_mahasiswa) mhs = data.profil_mahasiswa;
                else if(data.nama) mhs = data;
                else if(Array.isArray(data)) mhs = data.find(m => m.nim == nim);

                if (mhs) {
                    document.getElementById('nama_edit').value = mhs.nama;
                    document.getElementById('prodi_edit').value = mhs.prodi;
                    
                    fieldsetEdit.disabled = false;
                    nimEditSearch.disabled = true;
                    btnSearchEdit.innerHTML = '<i class="fas fa-check"></i>';
                    btnSearchEdit.classList.replace('btn-dark', 'btn-success');
                    
                    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    Toast.fire({ icon: 'success', title: 'Data ditemukan.' });
                } else {
                    throw new Error("Data mahasiswa kosong/tidak ditemukan.");
                }

            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Tidak Ditemukan', text: `NIM ${nim} tidak terdaftar.` });
                fieldsetEdit.disabled = true;
                btnSearchEdit.innerHTML = originalHtml;
                btnSearchEdit.disabled = false;
            }
        });

        document.getElementById('btn_cancel_edit').addEventListener('click', () => {
            fieldsetEdit.disabled = true;
            document.getElementById('form_edit').reset();
            nimEditSearch.value = '';
            nimEditSearch.disabled = false;
            btnSearchEdit.innerHTML = 'Cari';
            btnSearchEdit.classList.replace('btn-success', 'btn-dark');
            btnSearchEdit.disabled = false;
        });

        // --- 3. LOGIKA UPDATE (PUT) ---
        document.getElementById('form_edit').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btn_update');
            const nim = nimEditSearch.value;
            const nama = document.getElementById('nama_edit').value;
            const prodi = document.getElementById('prodi_edit').value;

            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Updating...';
            btn.disabled = true;

            try {
                const response = await fetch(`${BASE_URL}?resource=mahasiswa&nim=${nim}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nama, prodi })
                });
                const result = await response.json();

                btn.innerHTML = originalText;
                btn.disabled = false;

                if (response.ok) {
                    Swal.fire({ icon: 'success', title: 'Terupdate!', text: `Data ${nama} berhasil diperbarui.`, timer: 2000, showConfirmButton: false });
                    document.getElementById('btn_cancel_edit').click();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal Update', text: result.error });
                }
            } catch (err) {
                btn.innerHTML = originalText;
                btn.disabled = false;
                Swal.fire({ icon: 'error', title: 'Error', text: err.message });
            }
        });

        // --- 4. LOGIKA DELETE (DELETE) ---
        document.getElementById('btn_delete').addEventListener('click', async () => {
            const nim = document.getElementById('nim_delete').value.trim();
            if (!nim) { Swal.fire('Peringatan', 'Masukkan NIM!', 'warning'); return; }

            const confirm = await Swal.fire({
                title: 'Hapus Permanen?',
                html: `NIM <b>${nim}</b> akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus!'
            });

            if (confirm.isConfirmed) {
                Swal.showLoading();
                try {
                    const response = await fetch(`${BASE_URL}?resource=mahasiswa&nim=${nim}`, { method: 'DELETE' });
                    const result = await response.json();

                    if (response.ok && !result.error) {
                        Swal.fire({ icon: 'success', title: 'Terhapus!', text: `Data ${nim} dihapus.`, timer: 2000, showConfirmButton: false });
                        document.getElementById('nim_delete').value = '';
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: result.error });
                    }
                } catch (err) {
                    Swal.fire({ icon: 'error', title: 'Error', text: err.message });
                }
            }
        });
    </script>
</body>
</html>