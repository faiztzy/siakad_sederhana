<?php
// SIMULASI SERVER 2: DATA NILAI (RESTful)
header('Content-Type: application/json');

// Load Data Nilai
$file_path = 'data/nilai.json';
$data = json_decode(file_get_contents($file_path), true);

// Load Data Mahasiswa untuk Validasi
$mhs_path = 'data/mahasiswa.json';
$mhs_data = json_decode(file_get_contents($mhs_path), true);

$method = $_SERVER['REQUEST_METHOD'];

function saveData($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

$nim = $_GET['nim'] ?? null;

switch ($method) {
    case 'GET':
        if ($nim && isset($data[$nim])) {
            echo json_encode($data[$nim]);
        } elseif ($nim) {
            echo json_encode([]); 
        } else {
            echo json_encode($data);
        }
        break;

    case 'POST': // CREATE
        $input = json_decode(file_get_contents('php://input'), true);
        
        // 1. Validasi Input
        if (!$nim || empty($input['mk']) || empty($input['nilai']) || empty($input['prodi'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Data tidak lengkap']); exit;
        }

        // 2. Validasi Prodi & NIM
        if (!isset($mhs_data[$nim])) {
            http_response_code(404);
            echo json_encode(['error' => "NIM tidak ditemukan"]); exit;
        }
        if ($input['prodi'] !== $mhs_data[$nim]['prodi']) {
            http_response_code(400);
            echo json_encode(['error' => "Validasi Gagal: NIM ini bukan dari Prodi " . $input['prodi']]); exit;
        }

        // 3. Validasi Duplikat
        $mk_baru = trim($input['mk']);
        if (isset($data[$nim])) {
            foreach ($data[$nim] as $item) {
                if (strcasecmp($item['mk'], $mk_baru) === 0) {
                    http_response_code(409);
                    echo json_encode(['error' => "Nilai untuk MK ini sudah ada!"]); exit;
                }
            }
        }

        // Simpan
        $nilai_baru = ['mk' => $mk_baru, 'nilai' => $input['nilai']];
        if (!isset($data[$nim])) { $data[$nim] = []; }
        array_push($data[$nim], $nilai_baru);
        saveData($file_path, $data);
        
        http_response_code(201);
        echo json_encode(['message' => 'Berhasil disimpan', 'data' => $data[$nim]]);
        break;

    case 'PUT': // UPDATE
        $input = json_decode(file_get_contents('php://input'), true);
        
        // 1. Validasi Input
        if (!$nim || empty($input['mk']) || empty($input['nilai_baru']) || empty($input['prodi'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Data update tidak lengkap']); exit;
        }

        // 2. Validasi Prodi & NIM (SAMA SEPERTI POST)
        if (!isset($mhs_data[$nim])) {
            http_response_code(404);
            echo json_encode(['error' => "NIM tidak ditemukan"]); exit;
        }
        if ($input['prodi'] !== $mhs_data[$nim]['prodi']) {
            http_response_code(400);
            echo json_encode(['error' => "Validasi Gagal: NIM ini bukan dari Prodi " . $input['prodi']]); exit;
        }

        $mk_to_update = $input['mk'];
        $nilai_baru = $input['nilai_baru'];

        // Proses Update
        if (isset($data[$nim])) {
            $found = false;
            foreach ($data[$nim] as $key => $item) {
                if ($item['mk'] === $mk_to_update) {
                    $data[$nim][$key]['nilai'] = $nilai_baru;
                    $found = true;
                    break;
                }
            }
            
            if ($found) {
                saveData($file_path, $data);
                echo json_encode(['message' => 'Berhasil diupdate', 'data' => $data[$nim]]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Mata kuliah tidak ditemukan pada mahasiswa ini']);
            }
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Data nilai mahasiswa tidak ditemukan']);
        }
        break;

    case 'DELETE': // DELETE
        $mk_to_delete = $_GET['mk'] ?? null;
        $prodi_input = $_GET['prodi'] ?? null; // Ambil prodi dari URL

        // 1. Validasi Input
        if (!$nim || !$mk_to_delete || !$prodi_input) {
            http_response_code(400);
            echo json_encode(['error' => 'NIM, MK, dan Prodi diperlukan']); exit;
        }

        // 2. Validasi Prodi & NIM (SAMA SEPERTI POST)
        if (!isset($mhs_data[$nim])) {
            http_response_code(404);
            echo json_encode(['error' => "NIM tidak ditemukan"]); exit;
        }
        if ($prodi_input !== $mhs_data[$nim]['prodi']) {
            http_response_code(400);
            echo json_encode(['error' => "Validasi Gagal: NIM ini bukan dari Prodi " . $prodi_input]); exit;
        }

        // Proses Hapus
        if (isset($data[$nim])) {
            $original_count = count($data[$nim]);
            $data[$nim] = array_values(array_filter($data[$nim], function($item) use ($mk_to_delete) {
                return $item['mk'] !== $mk_to_delete;
            }));

            if (count($data[$nim]) < $original_count) {
                saveData($file_path, $data);
                echo json_encode(['message' => 'Berhasil dihapus', 'data' => $data[$nim]]);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Mata Kuliah tidak ditemukan']);
            }
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Data mahasiswa tidak ditemukan']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}