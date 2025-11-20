<?php
header('Content-Type: application/json');
// Helper URL dasar
$baseUrl = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? null;
$nim = $_GET['nim'] ?? null;

// --- FUNGSI PROXY (Untuk meneruskan request Create/Update/Delete) ---
function proxy_request($url, $method, $body_data) {
    $options = [
        'http' => [
            'method' => $method,
            'header' => "Content-Type: application/json\r\n",
            'content' => $body_data,
            'ignore_errors' => true 
        ]
    ];
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    // Teruskan status code HTTP
    if ($http_response_header) {
        foreach ($http_response_header as $header) {
            if (preg_match('/^HTTP\/\d\.\d\s+(\d+)\s*(.*)$/', $header, $matches)) {
                http_response_code((int)$matches[1]);
            }
        }
    }
    return $result;
}

// ==================================================================
// LOGIKA 1: AGREGASI DATA (Tampil Transkrip & Jadwal)
// ==================================================================
if ($method === 'GET' && $nim && !$resource) {
    
    // 1. Panggil Service Mahasiswa
    $mhsJson = @file_get_contents($baseUrl . "/mahasiswa_service.php?nim=" . $nim);
    $mahasiswaData = json_decode($mhsJson, true);

    if (!$mahasiswaData || isset($mahasiswaData['error'])) {
        http_response_code(404);
        echo json_encode(['error' => 'Data mahasiswa tidak ditemukan']);
        exit;
    }

    // 2. Panggil Service Nilai
    $nilaiJson = @file_get_contents($baseUrl . "/nilai_service.php?nim=" . $nim);
    $nilaiData = json_decode($nilaiJson, true);

    // 3. Panggil Service Jadwal (INTEGRASI PRODI)
    $jadwalData = [];
    if (isset($mahasiswaData['prodi'])) {
        // PENTING: urlencode agar "Teknik Informatika" terbaca benar di URL
        $prodiEncoded = urlencode($mahasiswaData['prodi']); 
        $jadwalUrl = $baseUrl . "/jadwal_service.php?prodi=" . $prodiEncoded;
        
        $jadwalJson = @file_get_contents($jadwalUrl);
        $jadwalData = json_decode($jadwalJson, true);
        
        // Jika service jadwal mengembalikan error object, ubah jadi array kosong
        if (isset($jadwalData['error'])) {
            $jadwalData = [];
        }
    }

    // 4. Gabungkan Hasil
    $hasil_akhir = [
        'profil_mahasiswa' => $mahasiswaData,
        'transkrip_nilai' => $nilaiData ?: [],
        'jadwal_prodi' => $jadwalData ?: []
    ];
    
    echo json_encode($hasil_akhir);

// ==================================================================
// LOGIKA 2: PROXY CRUD (Kelola Data)
// ==================================================================
} else if ($resource) {
    
    $target_service = '';
    switch ($resource) {
        case 'mahasiswa': $target_service = '/mahasiswa_service.php'; break;
        case 'nilai':     $target_service = '/nilai_service.php'; break;
        case 'jadwal':    $target_service = '/jadwal_service.php'; break;
        case 'prodi':     $target_service = '/prodi_service.php'; break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Resource tidak dikenal']);
            exit;
    }

    $body = file_get_contents('php://input');
    // Teruskan semua query string (seperti ?nim=...&prodi=...)
    $target_url = $baseUrl . $target_service . '?' . $_SERVER['QUERY_STRING'];
    
    echo proxy_request($target_url, $method, $body);

} else {
    http_response_code(400);
    echo json_encode(['error' => 'Permintaan tidak valid']);
}
?>