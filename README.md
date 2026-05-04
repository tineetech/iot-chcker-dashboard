# 🔌 Smart Parking – IoT Equipment Checker

Aplikasi web berbasis PHP untuk memantau dan mencatat status komponen IoT pada sistem **Smart Parking**. Digunakan oleh teknisi untuk melakukan checklist kondisi fisik perangkat keras secara terstruktur, mencatat riwayat pemeriksaan, dan mengekspor laporan PDF.

---

## 📋 Fitur Utama

| Fitur | Keterangan |
|---|---|
| **Dashboard** | Statistik ringkasan status komponen (OK / Rusak / Perlu Periksa) + aktivitas terbaru |
| **Form Checklist** | Pemeriksaan komponen per kategori dengan input status dan catatan |
| **Bulk Submit** | Kirim semua hasil checklist sekaligus dalam satu sesi |
| **Tabel Status** | Tampilan tabel lengkap semua komponen beserta status terakhir |
| **Riwayat** | Histori 20 pemeriksaan terakhir per komponen |
| **Kelola Komponen** | CRUD komponen (tambah, edit, hapus) beserta konfigurasi pin |
| **Export PDF** | Cetak laporan checklist ke file PDF menggunakan jsPDF |
| **Autentikasi** | Login berbasis session PHP dengan proteksi halaman |

---

## 🗂 Struktur File

```
iotcheckerkomponent/
├── config.php          # Konfigurasi koneksi database (MySQL/MariaDB)
├── auth.php            # Middleware autentikasi & manajemen session
├── login.php           # Halaman login
├── index.php           # Halaman utama (Dashboard, Checklist, Tabel, Kelola)
├── api.php             # Backend REST API (JSON responses)
└── cibunarh_iot_checker.sql  # Dump database (schema + data awal)
```

---

## 🛠 Teknologi

- **Backend:** PHP 8+ dengan MySQLi (prepared statements)
- **Database:** MySQL / MariaDB
- **Frontend:** Vanilla HTML, CSS, JavaScript (tanpa framework)
- **Font:** Plus Jakarta Sans, JetBrains Mono
- **PDF Export:** [jsPDF](https://github.com/parallax/jsPDF) + jsPDF AutoTable

---

## ⚙️ Persyaratan

- PHP >= 8.0
- MySQL / MariaDB
- Web server: Apache / Nginx (atau PHP built-in server untuk development)
- Ekstensi PHP: `mysqli`, `session`

---

## 🚀 Cara Instalasi

### 1. Clone / Upload File
Upload semua file ke direktori root web server (misal: `htdocs/` atau `public_html/`).

### 2. Import Database
Buat database baru dan import file SQL:

```bash
mysql -u root -p
CREATE DATABASE cibunarh_iot_checker;
EXIT;

mysql -u root -p cibunarh_iot_checker < cibunarh_iot_checker.sql
```

### 3. Konfigurasi Database
Edit file `config.php` sesuai kredensial database Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'username_anda');
define('DB_PASS', 'password_anda');
define('DB_NAME', 'cibunarh_iot_checker');
```

### 4. Akses Aplikasi
Buka browser dan arahkan ke URL server, contoh:

```
http://localhost/iotcheckerkomponent/
```

---

## 🔐 Login Default

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `iot555` |

> ⚠️ **Ganti kredensial login** di file `auth.php` sebelum deploy ke production.

---

## 🗄 Skema Database

### Tabel `komponen`
Menyimpan daftar komponen IoT yang dimonitor.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key |
| `kategori` | VARCHAR | Kategori komponen |
| `nama` | VARCHAR | Nama / label komponen |
| `pin_trig` | INT | Pin TRIG (untuk ultrasonic) |
| `pin_echo` | INT | Pin ECHO (untuk ultrasonic) |
| `pin_sda` | INT | Pin SDA (untuk I2C) |
| `pin_scl` | INT | Pin SCL (untuk I2C) |
| `pin_servo` | INT | Pin servo |
| `created_at` | TIMESTAMP | Waktu penambahan |

### Tabel `checklist_log`
Menyimpan log setiap hasil pemeriksaan komponen.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key |
| `komponen_id` | INT | FK ke tabel `komponen` |
| `status` | ENUM | `OK` / `RUSAK` / `PERLU_PERIKSA` |
| `catatan` | TEXT | Catatan hasil pemeriksaan |
| `dicek_oleh` | VARCHAR | Nama teknisi pemeriksa |
| `dicek_pada` | TIMESTAMP | Waktu pemeriksaan |

---

## 📡 API Endpoint

Semua request ke `api.php` memerlukan session login yang valid.

| Action | Method | Parameter | Keterangan |
|---|---|---|---|
| `get_komponen` | GET | — | Ambil semua komponen + status terakhir |
| `get_stats` | GET | — | Statistik dashboard + aktivitas terbaru |
| `get_history` | GET | `id` | Riwayat 20 pemeriksaan per komponen |
| `add_komponen` | POST | `kategori`, `nama`, `pin_*` | Tambah komponen baru |
| `edit_komponen` | POST | `id`, `kategori`, `nama`, `pin_*` | Update data komponen |
| `delete_komponen` | POST | `id` | Hapus komponen beserta log-nya |
| `submit_checklist` | POST | `komponen_id`, `status`, `catatan`, `dicek_oleh` | Submit satu checklist |
| `bulk_submit` | POST (JSON) | `dicek_oleh`, `checks[]` | Submit checklist massal |

**Contoh request bulk_submit:**
```json
{
  "dicek_oleh": "Admin",
  "checks": [
    { "komponen_id": 1, "status": "OK", "catatan": "Berfungsi normal" },
    { "komponen_id": 2, "status": "RUSAK", "catatan": "Kabel putus" }
  ]
}
```

---

## 🔩 Komponen IoT yang Dimonitor

Aplikasi ini dikonfigurasi untuk sistem Smart Parking dengan komponen:

- **Ultrasonic Sensor** (S1–S6) — deteksi keberadaan kendaraan di slot parkir
- **Servo** (S1–S2) — palang pintu otomatis
- **LCD I2C** (LCD 1–2) — display informasi slot parkir
- **LED** (LED 1–5) — indikator status slot
- **Buzzer** (Buzzer 1–6) — sinyal audio
- **Lainnya** — Stepdown converter, Adapter 5V, ESP32 CH340, ESP32 CAM, I/O Expander, FTDI

---

## 🔒 Catatan Keamanan

- Kredensial login disimpan sebagai konstanta hardcoded di `auth.php` — **ubah sebelum production**.
- File `config.php` berisi password database — pastikan file ini **tidak dapat diakses publik** (tambahkan rule di `.htaccess`).
- API menggunakan prepared statements MySQLi untuk mencegah SQL injection.
- Session menggunakan `session_regenerate_id()` untuk mencegah session fixation.

---

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan internal sistem Smart Parking. Tidak untuk didistribusikan secara publik tanpa izin.