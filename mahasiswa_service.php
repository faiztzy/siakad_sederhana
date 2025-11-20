<?php
// SIMULASI SERVER 1: DATA MAHASISWA (RESTful)
header('Content-Type: application/json');
$file_path = 'data/mahasiswa.json';
$data = json_decode(file_get_contents($file_path), true);
$method = $_SERVER['REQUEST_METHOD'];

// Helper function untuk menyimpan data
function saveData($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

switch ($method) {
    case 'GET':
        $nim = $_GET['nim'] ?? null;
        if ($nim) {
            echo isset($data[$nim]) ? json_encode($data[$nim]) : json_encode(['error' => 'Not Found']);
        } else {
            echo json_encode($data); // Mengambil SEMUA mahasiswa
        }
        break;

    case 'POST':
        // Membuat mahasiswa baru (asumsi data dikirim sebagai JSON)
        $input = json_decode(file_get_contents('php://input'), true);
        $nim_baru = $input['nim'] ?? null;
        if ($nim_baru && !isset($data[$nim_baru])) {
            
            // --- PERUBAHAN DI SINI ---
            // Kita simpan 'prodi' sesuai data dari client
            $data[$nim_baru] = [
                'nama' => $input['nama'],
                'prodi' => $input['prodi'] 
            ];
            // --- AKHIR PERUBAHAN ---

            saveData($file_path, $data);
            http_response_code(201); // Created
            echo json_encode($data[$nim_baru]);
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(['error' => 'NIM diperlukan atau sudah ada']);
        }
        break;

    case 'PUT':
        // Update mahasiswa (hanya bisa via NIM di URL)
        $nim = $_GET['nim'] ?? null;
        if ($nim && isset($data[$nim])) {
            $input = json_decode(file_get_contents('php://input'), true);
            // Hanya update field yang ada di input
            $data[$nim] = array_merge($data[$nim], $input);
            saveData($file_path, $data);
            echo json_encode($data[$nim]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Mahasiswa tidak ditemukan']);
        }
        break;

    case 'DELETE':
        $nim = $_GET['nim'] ?? null;
        if ($nim && isset($data[$nim])) {
            $deleted_data = $data[$nim];
            unset($data[$nim]);
            saveData($file_path, $data);
            echo json_encode(['success' => true, 'deleted' => $deleted_data]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Mahasiswa tidak ditemukan']);
        }
        break;

    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(['error' => 'Method not allowed']);
        break;
}