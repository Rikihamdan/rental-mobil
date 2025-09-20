<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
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
    exit();
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$message = $input['message'] ?? '';
$sessionId = $input['session_id'] ?? '';

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit();
}

// Process the message
$response = processMessage($message, $pdo, $sessionId);

// Save chat history
saveChatHistory($pdo, $sessionId, $message, $response);

echo json_encode(['response' => $response]);

function processMessage($message, $pdo, $sessionId) {
    $originalMessage = $message; // Keep original for Gemini
    $message = strtolower(trim($message));
    
    // Try Gemini API first for all messages
    $geminiResponse = getGeminiResponse($originalMessage);
    if ($geminiResponse !== null && !empty(trim($geminiResponse))) {
        return $geminiResponse;
    }
    
    // If Gemini fails, fallback to database responses
    // Check for specific keywords and provide appropriate responses
    if (strpos($message, 'harga') !== false || strpos($message, 'biaya') !== false || strpos($message, 'tarif') !== false) {
        return getPriceInfo($pdo);
    }
    
    if (strpos($message, 'jenis') !== false || strpos($message, 'mobil') !== false || strpos($message, 'katalog') !== false) {
        return getCarTypes($pdo);
    }
    
    if (strpos($message, 'booking') !== false || strpos($message, 'pesan') !== false || strpos($message, 'sewa') !== false) {
        return getBookingInfo();
    }
    
    if (strpos($message, 'stok') !== false || strpos($message, 'tersedia') !== false || strpos($message, 'ada') !== false) {
        return getStockInfo($pdo);
    }
    
    if (strpos($message, 'jam') !== false || strpos($message, 'operasional') !== false || strpos($message, 'buka') !== false) {
        return getOperatingHours();
    }
    
    if (strpos($message, 'diskon') !== false || strpos($message, 'promo') !== false || strpos($message, 'murah') !== false) {
        return getPromoInfo();
    }
    
    if (strpos($message, 'kontak') !== false || strpos($message, 'telepon') !== false || strpos($message, 'whatsapp') !== false) {
        return getContactInfo();
    }
    
    if (strpos($message, 'alamat') !== false || strpos($message, 'lokasi') !== false) {
        return getLocationInfo();
    }
    
    if (strpos($message, 'syarat') !== false || strpos($message, 'ketentuan') !== false) {
        return getTermsInfo();
    }
    
    // If no specific keyword found, return general response
    return getGeneralResponse($message);
}

function getPriceInfo($pdo) {
    try {
        $stmt = $pdo->query("SELECT nama, harga_per_hari FROM mobil WHERE status = 'tersedia' ORDER BY harga_per_hari ASC");
        $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response = "Berikut daftar harga rental mobil kami:\n\n";
        foreach ($cars as $car) {
            $response .= "• " . $car['nama'] . ": Rp " . number_format($car['harga_per_hari'], 0, ',', '.') . "/hari\n";
        }
        $response .= "\nHarga sudah termasuk asuransi dan pajak. Untuk informasi lebih lanjut, silakan hubungi WhatsApp kami.";
        
        return $response;
    } catch (PDOException $e) {
        return "Maaf, saya tidak dapat mengakses informasi harga saat ini. Silakan hubungi WhatsApp kami untuk informasi lengkap.";
    }
}

function getCarTypes($pdo) {
    try {
        $stmt = $pdo->query("SELECT jenis, COUNT(*) as jumlah FROM mobil WHERE status = 'tersedia' GROUP BY jenis");
        $types = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response = "Kami menyediakan berbagai jenis mobil:\n\n";
        foreach ($types as $type) {
            $response .= "• " . strtoupper($type['jenis']) . " (" . $type['jumlah'] . " unit)\n";
        }
        $response .= "\nSemua mobil dalam kondisi prima dan siap pakai. Untuk melihat detail lengkap, silakan kunjungi katalog mobil di website kami.";
        
        return $response;
    } catch (PDOException $e) {
        return "Kami menyediakan berbagai jenis mobil seperti MPV, Sedan, SUV, dan Hatchback. Silakan hubungi WhatsApp kami untuk informasi lengkap.";
    }
}

function getBookingInfo() {
    return "Untuk booking mobil, Anda bisa:\n\n" .
           "1. Pilih mobil di katalog website\n" .
           "2. Klik tombol 'Pesan via WhatsApp'\n" .
           "3. Kirim pesan dengan detail:\n" .
           "   - Nama lengkap\n" .
           "   - Tanggal rental\n" .
           "   - Durasi rental\n" .
           "   - Tujuan perjalanan\n\n" .
           "Tim kami akan segera merespons dan memproses booking Anda.";
}

function getStockInfo($pdo) {
    try {
        $stmt = $pdo->query("SELECT nama, stok FROM mobil WHERE status = 'tersedia' AND stok > 0 ORDER BY stok DESC");
        $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $response = "Berikut ketersediaan mobil saat ini:\n\n";
        foreach ($cars as $car) {
            $response .= "• " . $car['nama'] . ": " . $car['stok'] . " unit tersedia\n";
        }
        $response .= "\nStok dapat berubah sewaktu-waktu. Untuk konfirmasi terbaru, silakan hubungi WhatsApp kami.";
        
        return $response;
    } catch (PDOException $e) {
        return "Maaf, saya tidak dapat mengakses informasi stok saat ini. Silakan hubungi WhatsApp kami untuk informasi ketersediaan mobil.";
    }
}

function getOperatingHours() {
    return "Jam operasional rental mobil kami:\n\n" .
           "• Senin - Jumat: 08:00 - 20:00 WIB\n" .
           "• Sabtu: 08:00 - 18:00 WIB\n" .
           "• Minggu: 09:00 - 17:00 WIB\n\n" .
           "Customer service WhatsApp tersedia 24/7 untuk melayani pertanyaan dan booking Anda.";
}

function getPromoInfo() {
    return "Promo dan diskon yang sedang berlangsung:\n\n" .
           "• Rental mingguan: Diskon 10%\n" .
           "• Rental bulanan: Diskon 20%\n" .
           "• Member setia: Diskon tambahan 5%\n" .
           "• Paket keluarga: Diskon 15% untuk 3+ mobil\n\n" .
           "Syarat dan ketentuan berlaku. Hubungi WhatsApp kami untuk informasi promo terbaru.";
}

function getContactInfo() {
    return "Hubungi kami melalui:\n\n" .
           "📱 WhatsApp: +62 812-3456-7890\n" .
           "📞 Telepon: +62 21-1234-5678\n" .
           "📧 Email: info@rentalmobil.com\n" .
           "🌐 Website: www.rentalmobil.com\n\n" .
           "Tim customer service siap membantu Anda 24/7!";
}

function getLocationInfo() {
    return "Lokasi rental mobil kami:\n\n" .
           "📍 Alamat: Jl. Sudirman No. 123, Jakarta Pusat 10110\n" .
           "🚗 Akses mudah dari berbagai area Jakarta\n" .
           "🅿️ Parkir luas dan aman\n" .
           "🚇 Dekat stasiun MRT Sudirman\n\n" .
           "Kami juga menyediakan layanan antar-jemput untuk area tertentu.";
}

function getTermsInfo() {
    return "Syarat dan ketentuan rental:\n\n" .
           "• Usia minimal 21 tahun\n" .
           "• SIM A aktif minimal 1 tahun\n" .
           "• KTP dan KK asli\n" .
           "• Deposit sesuai jenis mobil\n" .
           "• Asuransi sudah termasuk\n" .
           "• BBM ditanggung penyewa\n\n" .
           "Untuk detail lengkap, silakan hubungi WhatsApp kami.";
}

function getGeneralResponse($message) {
    // Simple responses for general questions
    $responses = [
        "Halo! Saya siap membantu Anda dengan informasi rental mobil. Ada yang bisa saya bantu?",
        "Terima kasih atas pertanyaan Anda. Untuk informasi lengkap, silakan hubungi WhatsApp kami di +62 812-3456-7890",
        "Saya di sini untuk membantu Anda. Silakan tanyakan tentang harga, jenis mobil, atau cara booking.",
        "Apakah ada yang ingin Anda ketahui tentang layanan rental mobil kami?",
        "Silakan pilih topik yang ingin Anda tanyakan: harga, jenis mobil, booking, atau stok ketersediaan."
    ];
    
    return $responses[array_rand($responses)];
}

function saveChatHistory($pdo, $sessionId, $userMessage, $botResponse) {
    try {
        $stmt = $pdo->prepare("INSERT INTO chat_history (session_id, user_message, bot_response) VALUES (?, ?, ?)");
        $stmt->execute([$sessionId, $userMessage, $botResponse]);
    } catch (PDOException $e) {
        // Log error but don't fail the request
        error_log("Failed to save chat history: " . $e->getMessage());
    }
}

// Function to integrate with Gemini API (if available)
function getGeminiResponse($message) {
    // Replace with your actual Gemini API key
    $apiKey = 'AIzaSyB9ML16A23yH88myE77p5CdZ3yoG0wEDQo';
    
    if (empty($apiKey)) {
        return null; // Fallback to rule-based responses
    }
    
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $apiKey;
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    [
                        'text' => "Anda adalah chatbot untuk rental mobil. Jawab pertanyaan tentang rental mobil dengan ramah dan informatif. Konteks: Kami menyediakan rental mobil dengan berbagai jenis kendaraan. Pertanyaan: " . $message
                    ]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 1024,
        ]
    ];
    
    $options = [
        'http' => [
            'header' => "Content-type: application/json\r\n",
            'method' => 'POST',
            'content' => json_encode($data),
            'timeout' => 30
        ]
    ];
    
    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    
    // Debug logging
    error_log("Gemini API Request: " . json_encode($data));
    error_log("Gemini API Response: " . $result);
    
    if ($result === FALSE) {
        error_log("Gemini API Error: Failed to get response");
        return null;
    }
    
    $response = json_decode($result, true);
    
    if (isset($response['candidates'][0]['content']['parts'][0]['text'])) {
        $geminiText = $response['candidates'][0]['content']['parts'][0]['text'];
        error_log("Gemini API Success: " . $geminiText);
        return $geminiText;
    }
    
    error_log("Gemini API Error: Invalid response format - " . json_encode($response));
    return null;
}
?>