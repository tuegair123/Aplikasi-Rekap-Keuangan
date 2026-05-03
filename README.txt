
# APLIKASI PENCATAT KEUANGAN (KEUANGANKU) - AI INTEGRATED

Aplikasi web berbasis CodeIgniter 4 untuk mencatat pengeluaran harian yang dilengkapi dengan fitur asisten finansial menggunakan Google Gemini AI (Gemini 3 Flash Preview).

## 🛠️ PRASYARAT (REQUIREMENTS)

Sebelum menjalankan aplikasi, pastikan perangkat Anda memiliki:
1.  **XAMPP** (disarankan versi dengan PHP 8.1 atau yang lebih baru).
2.  **Database MySQL** (sudah termasuk dalam XAMPP).
3.  **Koneksi Internet** (wajib untuk memproses analisis AI).
4.  **Google AI Studio API Key** (untuk mengakses layanan Gemini AI).

## ⚙️ CARA INSTALASI & SETUP

1.  **Pindahkan Folder Project:**
    Letakkan folder project ini ke dalam direktori server lokal Anda:
    `C:\xampp\htdocs\keuanganku`

2.  **Konfigurasi Database:**
    - Buka `phpMyAdmin` (http://localhost/phpmyadmin).
    - Buat database baru bernama `db_keuangan`.
    - Import tabel `pengeluaran` atau jalankan query berikut:
    
      CREATE TABLE pengeluaran (
          id INT AUTO_INCREMENT PRIMARY KEY,
          tanggal_beli DATE,
          nama_barang VARCHAR(255),
          harga INT,
          created_at DATETIME
      );

3.  **Konfigurasi File .env:**
    Rename file `env` menjadi `.env` di root folder, lalu sesuaikan isinya:
    
    - app.baseURL = 'http://localhost/keuanganku/public/'
    - database.default.hostname = localhost
    - database.default.database = db_keuangan
    - database.default.username = root
    - database.default.password = 
    - GEMINI_API_KEY = (Masukkan_API_Key_Anda_Disini)

4.  **Konfigurasi AI Model:**
    Aplikasi ini menggunakan model terbaru: `gemini-3-flash-preview`. 
    Pastikan di `app/Controllers/Keuangan.php` pada fungsi `analisisAI`, URL API mengarah ke:
    https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key=

## 🚀 CARA MENJALANKAN

1.  Nyalakan **Apache** dan **MySQL** dari XAMPP Control Panel.
2.  Buka browser (Chrome/Edge/Firefox).
3.  Ketik alamat berikut:
    http://localhost/keuanganku/public/
4.  Input data pengeluaran (Nama Barang & Harga).
5.  Klik tombol **"Refresh Analisis"** pada box AI Financial Insight untuk mendapatkan saran dari AI.

## 📝 CATATAN DEBUGGING

- Jika AI tidak merespon: Pastikan koneksi internet stabil dan API Key di file .env sudah benar.
- Error SSL (XAMPP): Di dalam Controller, pastikan opsi `CURLOPT_SSL_VERIFYPEER` diatur ke `false` agar koneksi ke Google API tidak diblokir oleh server lokal.
- Error 404 (AI Model): Jika muncul error model not found, pastikan nama model di URL API sesuai dengan yang tertera di Google AI Studio (saat ini: gemini-3-flash-preview).

---
Dibuat untuk mempermudah monitoring keuangan dengan sentuhan kecerdasan buatan. Selamat mencoba!
