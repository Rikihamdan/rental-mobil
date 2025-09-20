# API Documentation

## Overview
API untuk website rental mobil dengan endpoint untuk chatbot, mobil, dan data lainnya.

## Base URL
```
http://localhost/rental-mobil/api/
```

## Endpoints

### 1. Chatbot API

#### POST /chatbot.php
Mengirim pesan ke chatbot dan mendapatkan respons.

**Request Body:**
```json
{
    "message": "Halo, apa saja jenis mobil yang tersedia?",
    "session_id": "session_1234567890_abcdef"
}
```

**Response:**
```json
{
    "response": "Kami menyediakan berbagai jenis mobil seperti MPV, Sedan, SUV, dan Hatchback. Silakan hubungi WhatsApp kami untuk informasi lengkap."
}
```

**Error Response:**
```json
{
    "error": "Message is required"
}
```

## Database Schema

### Tables

#### mobil
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| nama | VARCHAR(100) | Nama mobil |
| jenis | VARCHAR(50) | Jenis mobil (mpv, sedan, suv, hatchback) |
| harga_per_hari | DECIMAL(10,2) | Harga rental per hari |
| stok | INT | Jumlah stok |
| gambar | VARCHAR(255) | Path gambar |
| deskripsi | TEXT | Deskripsi mobil |
| fitur | TEXT | Fitur mobil |
| status | ENUM | Status (tersedia, tidak_tersedia) |
| created_at | TIMESTAMP | Tanggal dibuat |
| updated_at | TIMESTAMP | Tanggal diupdate |

#### pelanggan
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| nama | VARCHAR(100) | Nama pelanggan |
| email | VARCHAR(100) | Email pelanggan |
| no_telepon | VARCHAR(20) | Nomor telepon |
| alamat | TEXT | Alamat pelanggan |
| created_at | TIMESTAMP | Tanggal dibuat |

#### pemesanan
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| id_pelanggan | INT | Foreign key ke pelanggan |
| id_mobil | INT | Foreign key ke mobil |
| tanggal_mulai | DATE | Tanggal mulai rental |
| tanggal_selesai | DATE | Tanggal selesai rental |
| durasi_hari | INT | Durasi rental dalam hari |
| total_harga | DECIMAL(10,2) | Total harga |
| status | ENUM | Status (pending, dikonfirmasi, selesai, dibatalkan) |
| created_at | TIMESTAMP | Tanggal dibuat |

#### chat_history
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| session_id | VARCHAR(100) | ID session chat |
| user_message | TEXT | Pesan user |
| bot_response | TEXT | Respons bot |
| created_at | TIMESTAMP | Tanggal dibuat |

## Error Codes

| Code | Description |
|------|-------------|
| 400 | Bad Request - Data tidak valid |
| 500 | Internal Server Error - Error database |

## Rate Limiting
- 100 requests per minute per IP
- 1000 requests per hour per IP

## Authentication
Admin panel menggunakan session-based authentication.

## CORS
API mendukung CORS untuk semua origin.

## Examples

### JavaScript
```javascript
// Mengirim pesan ke chatbot
const response = await fetch('/api/chatbot.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        message: 'Halo, apa saja jenis mobil yang tersedia?',
        session_id: 'session_1234567890_abcdef'
    })
});

const data = await response.json();
console.log(data.response);
```

### PHP
```php
// Mengirim pesan ke chatbot
$data = [
    'message' => 'Halo, apa saja jenis mobil yang tersedia?',
    'session_id' => 'session_1234567890_abcdef'
];

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents('http://localhost/rental-mobil/api/chatbot.php', false, $context);
$response = json_decode($result, true);
echo $response['response'];
```