<?php
// SIMULASI SERVER 4: DATA PRODI (Format Array Sederhana)
header('Content-Type: application/json');
$file_path = 'data/prodi.json';
$data = json_decode(file_get_contents($file_path), true);
$method = $_SERVER['REQUEST_METHOD'];

// Helper function untuk menyimpan data
function saveData($path, $data) {
    // Pastikan data disimpan kembali sebagai array, bukan object
    file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT));
}

switch ($method) {
    case 'GET':
        // Selalu kembalikan seluruh daftar prodi
        echo json_encode($data);
        break;

    case 'POST':
        // Menambah prodi baru
        $input = json_decode(file_get_contents('php://input'), true);
        $nama_prodi_baru = $input['nama_prodi'] ?? null;
        
        if ($nama_prodi_baru && !in_array($nama_prodi_baru, $data)) {
            array_push($data, $nama_prodi_baru);
            saveData($file_path, $data);
            http_response_code(201); // Created
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(['error' => 'Nama prodi diperlukan atau sudah ada']);
        }
        break;

    // CATATAN: 'PUT' (Update) tidak praktis untuk array sederhana.
    // Logika yang umum adalah HAPUS lalu TAMBAH lagi.

    case 'DELETE':
        // Menghapus prodi berdasarkan namanya
        $input = json_decode(file_get_contents('php://input'), true);
        $nama_prodi_hapus = $input['nama_prodi'] ?? null;

        if ($nama_prodi_hapus && in_array($nama_prodi_hapus, $data)) {
            
            // Filter array, buang yang namanya cocok
            $data = array_filter($data, function($item) use ($nama_prodi_hapus) {
                return $item !== $nama_prodi_hapus;
            });

            saveData($file_path, $data);
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Prodi tidak ditemukan untuk dihapus']);
        }
        break;

    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(['error' => 'Method not allowed']);
        break;
}