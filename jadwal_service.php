<?php
// SIMULASI SERVER 3: DATA JADWAL (RESTful)
header('Content-Type: application/json');
$file_path = 'data/jadwal.json';
$data = json_decode(file_get_contents($file_path), true);
$method = $_SERVER['REQUEST_METHOD'];

function saveData($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

// Ambil parameter 'prodi'
// urldecode opsional karena $_GET biasanya sudah otomatis decode
$prodi = isset($_GET['prodi']) ? $_GET['prodi'] : null;

switch ($method) {
    case 'GET':
        if ($prodi) {
            // Cek apakah prodi ada di dalam json
            if (isset($data[$prodi])) {
                echo json_encode($data[$prodi]);
            } else {
                // Jangan return 404 jika prodi valid tapi belum ada jadwal
                // Return array kosong agar frontend tidak error
                echo json_encode([]); 
            }
        } else {
            // Tampilkan semua jika tidak ada filter
            echo json_encode($data);
        }
        break;

    case 'POST': // Menambah jadwal
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$prodi || empty($input['mk'])) {
            http_response_code(400); echo json_encode(['error' => 'Data tidak lengkap']); exit;
        }
        
        $mk_baru = trim($input['mk']);
        
        // Validasi Duplikat MK di Prodi ini
        if (isset($data[$prodi])) {
            foreach ($data[$prodi] as $item) {
                if (strcasecmp($item['mk'], $mk_baru) === 0) {
                    http_response_code(409);
                    echo json_encode(['error' => "MK '$mk_baru' sudah ada di prodi ini!"]); exit;
                }
            }
        }

        $jadwal_baru = [
            'hari' => $input['hari'],
            'jam' => $input['jam'],
            'mk' => $mk_baru
        ];
        
        if (!isset($data[$prodi])) { $data[$prodi] = []; } // Buat array prodi jika belum ada
        
        array_push($data[$prodi], $jadwal_baru);
        saveData($file_path, $data);
        
        http_response_code(201);
        echo json_encode($data[$prodi]);
        break;

    case 'DELETE': // Hapus jadwal
        $mk_to_delete = $_GET['mk'] ?? null;
        if ($prodi && isset($data[$prodi]) && $mk_to_delete) {
            $awal = count($data[$prodi]);
            $data[$prodi] = array_values(array_filter($data[$prodi], function($item) use ($mk_to_delete) {
                return $item['mk'] !== $mk_to_delete;
            }));
            
            if (count($data[$prodi]) < $awal) {
                saveData($file_path, $data);
                echo json_encode(['message' => 'Terhapus']);
            } else {
                http_response_code(404); echo json_encode(['error' => 'MK tidak ditemukan']);
            }
        } else {
            http_response_code(400); echo json_encode(['error' => 'Prodi/MK invalid']);
        }
        break;
        
    default:
        http_response_code(405); echo json_encode(['error' => 'Method not allowed']); break;
}
?>