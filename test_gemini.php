<?php
// Test file untuk memverifikasi Gemini API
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

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo "<h2>Test Gemini API</h2>";
echo "<h3>Request:</h3>";
echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";

echo "<h3>Response:</h3>";
echo "<pre>" . $result . "</pre>";

if ($result === FALSE) {
    echo "<p style='color: red;'>❌ Error: Failed to get response from Gemini API</p>";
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
