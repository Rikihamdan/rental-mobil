<?php
header('Content-Type: application/json; charset=utf-8');

$host = 'localhost';
$dbname = 'rental_mobil';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT id, nama, jenis, harga_per_hari, stok, deskripsi, gambar FROM mobil WHERE status = 'tersedia' ORDER BY created_at DESC");
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // add fallback image path
    foreach ($cars as &$c) {
        $c['gambar'] = !empty($c['gambar']) ? $c['gambar'] : '../assets/images/placeholder-car.png';
    }
    echo json_encode(['data' => $cars]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch data']);
}

?>
