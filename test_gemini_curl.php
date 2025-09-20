<?php
// Test file untuk memverifikasi Gemini API menggunakan cURL
$apiKey = 'AIzaSyB9ML16A23yH88myE77p5CdZ3yoG0wEDQo';
$message = "Halo, apa kabar?";

$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey;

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

// Menggunakan cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen(json_encode($data))
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<h2>Test Gemini API dengan cURL</h2>";
echo "<h3>Request:</h3>";
echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";

echo "<h3>HTTP Code:</h3>";
echo "<p>" . $httpCode . "</p>";

if ($error) {
    echo "<h3>cURL Error:</h3>";
    echo "<p style='color: red;'>❌ " . $error . "</p>";
}

echo "<h3>Response:</h3>";
echo "<pre>" . $result . "</pre>";

if ($result === FALSE || $httpCode !== 200) {
    echo "<p style='color: red;'>❌ Error: Failed to get response from Gemini API (HTTP Code: " . $httpCode . ")</p>";
} else {
    $response = json_decode($result, true);
    
    if (isset($response['candidates'][0]['content']['parts'][0]['text'])) {
        echo "<p style='color: green;'>✅ Success: " . $response['candidates'][0]['content']['parts'][0]['text'] . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: Invalid response format</p>";
        echo "<pre>" . json_encode($response, JSON_PRETTY_PRINT) . "</pre>";
    }
}
?>


