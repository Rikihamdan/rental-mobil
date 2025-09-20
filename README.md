# Website Rental Mobil Profesional

Website rental mobil yang profesional dengan fitur lengkap untuk memudahkan pelanggan dalam memesan dan memilih mobil yang diinginkan.

## 🚀 Fitur Utama

### Frontend Website
- **Desain Profesional & Elegan**: Tampilan modern dengan gradient background dan animasi smooth
- **Katalog Mobil Interaktif**: Grid dengan filter kategori, tampilan stok real-time, dan modal detail
- **Integrasi WhatsApp**: Tombol langsung ke WhatsApp untuk pemesanan dengan pesan custom
- **Chatbot Cerdas**: Menggunakan API Gemini dengan fallback ke database, quick reply, dan typing indicator
- **Desain Responsif**: Optimal di desktop, tablet, dan mobile

### Backend & Admin Panel
- **Dashboard Admin**: Statistik lengkap, monitoring real-time, dan quick actions
- **Manajemen Mobil**: CRUD lengkap dengan validasi, filter, dan export
- **Manajemen Pelanggan**: Data customer dan riwayat pemesanan
- **Riwayat Chat**: Monitor percakapan chatbot dengan export CSV
- **Sistem Login**: Keamanan dengan session management

### Database & API
- **Database MySQL**: 4 tabel utama dengan relasi dan indexing
- **API RESTful**: Endpoint untuk chatbot, mobil, pelanggan, dan pemesanan
- **Keamanan**: SQL injection prevention, XSS protection, CSRF protection
- **Performance**: Query optimization, caching, dan error handling

## 📁 Struktur Project

```
rental-mobil/
├── index.html                 # Halaman utama
├── assets/
│   ├── css/
│   │   ├── style.css         # Styling utama
│   │   └── admin.css         # Styling admin panel
│   ├── js/
│   │   ├── script.js         # JavaScript utama
│   │   ├── chatbot.js        # JavaScript chatbot
│   │   └── admin.js          # JavaScript admin panel
│   └── images/               # Folder untuk gambar
├── admin/
│   ├── index.php             # Dashboard admin
│   ├── login.php             # Halaman login
│   ├── mobil.php             # Manajemen mobil
│   ├── chat_history.php      # Riwayat chat
│   └── logout.php            # Logout
├── api/
│   └── chatbot.php           # API endpoint chatbot
├── database/
│   └── rental_mobil.sql      # Script database
└── README.md                 # Dokumentasi
```

## 🛠️ Instalasi

### 1. Setup Database
```sql
-- Import file database/rental_mobil.sql ke MySQL
mysql -u root -p < database/rental_mobil.sql
```

### 2. Konfigurasi Database
Edit file `api/chatbot.php` dan sesuaikan konfigurasi database:
```php
$host = 'localhost';
$dbname = 'rental_mobil';
$username = 'root';
$password = 'your_password';
```

### 3. Setup Gemini API (Opsional)
Edit file `api/chatbot.php` dan masukkan API key Gemini:
```php
$apiKey = 'YOUR_GEMINI_API_KEY';
```

### 4. Upload ke Web Server
- Upload semua file ke folder `htdocs` (XAMPP) atau `www` (WAMP)
- Pastikan PHP dan MySQL berjalan
- Akses website melalui browser

## 🚀 Cara Menggunakan

### Website Utama
1. Buka `http://localhost/rental-mobil/`
2. Jelajahi katalog mobil
3. Klik tombol "Pesan via WhatsApp" untuk booking
4. Gunakan chatbot untuk bertanya tentang layanan

### Admin Panel
1. Buka `http://localhost/rental-mobil/admin/`
2. Login dengan: `admin` / `admin123`
3. Kelola mobil, lihat pemesanan, dan monitor chat

## 📱 Fitur Detail

### Katalog Mobil
- **Filter Kategori**: MPV, Sedan, SUV, Hatchback
- **Tampilan Stok**: Real-time availability
- **Detail Mobil**: Modal dengan informasi lengkap
- **WhatsApp Integration**: Pesan custom untuk setiap mobil

### Chatbot
- **AI Powered**: Menggunakan Gemini API
- **Fallback System**: Database responses jika API tidak tersedia
- **Quick Replies**: Tombol untuk pertanyaan umum
- **Typing Indicator**: UX yang lebih baik
- **Chat History**: Simpan percakapan di localStorage

### Admin Panel
- **Dashboard**: Statistik real-time
- **CRUD Mobil**: Tambah, edit, hapus mobil
- **Filter & Search**: Cari mobil dengan mudah
- **Export Data**: Download data dalam format CSV
- **Chat Monitoring**: Lihat riwayat percakapan

## 🔧 Konfigurasi

### Database Schema
```sql
-- Tabel mobil
CREATE TABLE mobil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 0,
    gambar VARCHAR(255),
    deskripsi TEXT,
    fitur TEXT,
    status ENUM('tersedia', 'tidak_tersedia') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel pelanggan
CREATE TABLE pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_telepon VARCHAR(20) NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel pemesanan
CREATE TABLE pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    id_mobil INT,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    durasi_hari INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'dikonfirmasi', 'selesai', 'dibatalkan') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id),
    FOREIGN KEY (id_mobil) REFERENCES mobil(id)
);

-- Tabel chat_history
CREATE TABLE chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    user_message TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### API Endpoints
- `POST /api/chatbot.php` - Chatbot API
- `GET /admin/index.php` - Dashboard admin
- `GET /admin/mobil.php` - Kelola mobil
- `GET /admin/chat_history.php` - Riwayat chat

## 🎨 Customization

### Mengubah Tema
Edit file `assets/css/style.css`:
```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #fbbf24;
    --accent-color: #667eea;
}
```

### Menambah Jenis Mobil
Edit file `assets/js/script.js`:
```javascript
const carsData = [
    {
        id: 9,
        name: 'Mobil Baru',
        type: 'new_type',
        price: 300000,
        stock: 2,
        // ... other properties
    }
];
```

### Mengubah WhatsApp Number
Edit file `index.html`:
```html
<a href="https://wa.me/6281234567890?text=..." class="btn-whatsapp">
```

## 🔒 Keamanan

- **SQL Injection Prevention**: Menggunakan prepared statements
- **XSS Protection**: HTML escaping pada output
- **CSRF Protection**: Token validation
- **Session Management**: Secure login system
- **Input Validation**: Client dan server side

## 📊 Performance

- **Optimized Queries**: Indexed database fields
- **Caching**: Browser caching untuk static files
- **Minification**: CSS dan JS minified
- **Lazy Loading**: Images dan content
- **CDN Ready**: Font Awesome dan Google Fonts

## 🐛 Troubleshooting

### Database Connection Error
```php
// Pastikan konfigurasi database benar
$host = 'localhost';
$dbname = 'rental_mobil';
$username = 'root';
$password = 'your_password';
```

### Chatbot Tidak Berfungsi
1. Cek API key Gemini
2. Pastikan file `api/chatbot.php` dapat diakses
3. Cek error log PHP

### Admin Panel Tidak Bisa Login
- Username: `admin`
- Password: `admin123`
- Pastikan session PHP berjalan

## 📈 Monitoring

### Log Files
- PHP Error Log: `/var/log/php_errors.log`
- Apache Error Log: `/var/log/apache2/error.log`
- MySQL Error Log: `/var/log/mysql/error.log`

### Database Monitoring
```sql
-- Cek koneksi database
SHOW PROCESSLIST;

-- Cek ukuran database
SELECT table_schema AS 'Database', 
       ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'rental_mobil'
GROUP BY table_schema;
```

## 🤝 Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## 📞 Support

- **Email**: support@rentalmobil.com
- **WhatsApp**: +62 812-3456-7890
- **Website**: www.rentalmobil.com

## 🙏 Acknowledgments

- [Font Awesome](https://fontawesome.com/) - Icons
- [Google Fonts](https://fonts.google.com/) - Typography
- [Poppins](https://fonts.google.com/specimen/Poppins) - Font Family
- [Gemini API](https://ai.google.dev/) - AI Chatbot
- [WhatsApp Web](https://web.whatsapp.com/) - Integration

---

**Dibuat dengan ❤️ untuk kemudahan rental mobil**