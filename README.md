# 🚀 Portal SIAKAD --- Sistem Informasi Akademik Terdistribusi

Portal SIAKAD adalah aplikasi web sederhana yang mensimulasikan Sistem
Informasi Akademik dengan konsep **sistem terdistribusi**.\
Aplikasi dibangun menggunakan **PHP Native**, **JSON sebagai database**,
dan **Middleware API** untuk komunikasi data antar modul.

------------------------------------------------------------------------

## 📌 Features Utama

### 🔹 Dashboard

-   Menampilkan profil mahasiswa\
-   Menampilkan transkrip nilai\
-   Menampilkan jadwal kuliah

### 🔹 CRUD Program Studi

-   Tambah Prodi\
-   Hapus Prodi\
-   List Prodi

### 🔹 CRUD Mahasiswa

-   Tambah mahasiswa\
-   Edit mahasiswa\
-   Hapus mahasiswa\
-   Pencarian mahasiswa\
-   UI menggunakan Accordion

### 🔹 CRUD Nilai

-   Input nilai\
-   Edit nilai\
-   Hapus nilai\
-   Tampilan menggunakan Tabs

### 🔹 CRUD Jadwal Kuliah

-   Tambah jadwal berdasarkan Prodi\
-   Validasi mata kuliah

### 🔹 Middleware

Semua request dilakukan melalui satu endpoint:

    middleware.php

------------------------------------------------------------------------

## 📁 Struktur Direktori

    siakad/
     ├─ data/
     │   ├─ mahasiswa.json
     │   ├─ prodi.json
     │   ├─ jadwal.json
     │   └─ nilai.json
     ├─ index.php
     ├─ mahasiswa.php
     ├─ prodi.php
     ├─ jadwal.php
     ├─ nilai.php
     ├─ middleware.php
     ├─ nav.php
     ├─ style.css
     └─ README.md

------------------------------------------------------------------------

## ⚙️ Instalasi

1.  Clone repository:

        git clone https://github.com/faiztzy/siakad.git

2.  Pindahkan folder ke webserver:

    -   XAMPP → `htdocs/siakad`\
    -   Laragon → `www/siakad`

3.  Pastikan folder `data/` dapat ditulis (Linux/Mac):

        chmod -R 777 data/

4.  Jalankan di browser:

        http://localhost/siakad

------------------------------------------------------------------------

## 🔌 Dokumentasi API Middleware

### **Prodi**

    GET     ?resource=prodi
    POST    { nama_prodi }
    DELETE  { nama_prodi }

### **Mahasiswa**

    GET     ?resource=mahasiswa&nim=...
    POST    { nim, nama, prodi }
    PUT     ?nim=... + { nama, prodi }
    DELETE  ?nim=...

### **Jadwal**

    POST    ?prodi=... + { hari, jam, mk }

### **Nilai**

    POST    ?nim=... + { mk, nilai }

------------------------------------------------------------------------

## 👨‍💻 Author

**Nur Faiz**\
GitHub: https://github.com/faiztzy

------------------------------------------------------------------------

## 📜 License

MIT License.

------------------------------------------------------------------------

Jika ingin versi README dengan **badge GitHub**, **screenshot UI**, atau
**dark mode style**, tinggal minta 😊
