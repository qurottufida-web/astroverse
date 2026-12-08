# AstroVerse 

**AstroVerse** adalah aplikasi edukasi berbasis web untuk membantu pengguna mengenal tata surya melalui informasi planet, kuis interaktif, dan konten video edukasi.

Project ini dikembangkan menggunakan **Laravel** dengan tampilan berbasis Blade dan Tailwind CSS.

---

##  Fitur Utama

### 1. Autentikasi Pengguna
- Registrasi akun.
- Login dan logout.
- Halaman profil pengguna.

### 2. Eksplorasi Tata Surya
- Menampilkan daftar planet.
- Menampilkan halaman detail setiap planet.
- Menyediakan informasi seperti deskripsi, jenis planet, diameter, jarak dari Matahari, periode orbit, periode rotasi, suhu, dan jumlah satelit sesuai data yang tersedia.

### 3. Kuis Interaktif
- Tersedia 3 tingkat kuis.
- Tingkat 1 terdiri dari 10 soal.
- Tingkat 2 terdiri dari 15 soal.
- Tingkat 3 terdiri dari 20 soal dan dilengkapi timer 30 detik per soal.
- Urutan soal diacak saat kuis dimainkan.
- Pengguna memperoleh poin dan penambahan skor ketika menjawab dengan benar.

### 4. Gamifikasi
- Sistem poin pengguna.
- Sistem level pengguna.
- Pencatatan jumlah jawaban kuis yang benar.

### 5. Video Edukasi
- Halaman video bertema tata surya dan luar angkasa.
- Konten video dikelompokkan berdasarkan kategori, seperti planet, bulan, edukasi, dan luar angkasa.

---

##  Dokumentasi Aplikasi

Berikut dokumentasi tampilan AstroVerse. Screenshot disimpan pada folder `document/screenshot/` di repository.

### Beranda
![Tampilan Beranda AstroVerse](document/screenshot/beranda.png)

### Jelajah Planet
![Halaman Jelajah Planet](document/screenshot/jelajah%20planet.png)

### Kuis
![Halaman Kuis](document/screenshot/kuis.png)

### Reels / Video Edukasi
![Halaman Reels](document/screenshot/reels.png)

---

##  Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 9 | Framework backend |
| MySQL | Database |
| Blade | Template halaman |
| Tailwind CSS | Styling antarmuka |
| JavaScript | Interaksi pada halaman |
| Alpine.js | Interaksi antarmuka |
| Laravel Mix | Pengelolaan aset frontend |

---

## Struktur Project

```text
AstroVerse/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── images/
│   └── media/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
│   └── web.php
├── docs/
│   └── screenshots/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

## ⚙️ Instalasi dan Menjalankan Project

### Persyaratan

Pastikan perangkat sudah memiliki:
- PHP 8.0 atau versi yang kompatibel dengan project.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Web server lokal, misalnya XAMPP.

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/REPOSITORY.git
```

Masuk ke folder project:

```bash
cd AstroVerse
```

### 2. Install Dependency Backend

```bash
composer install
```

### 3. Install Dependency Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows CMD:

```cmd
copy .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Buat Database

Buat database baru melalui phpMyAdmin atau MySQL, kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=astroverse
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi lokal.

### 7. Jalankan Migration

```bash
php artisan migrate
```

### 8. Build Aset Frontend

Untuk mode pengembangan:

```bash
npm run development
```

Atau untuk build produksi:

```bash
npm run production
```

### 9. Jalankan Aplikasi

```bash
php artisan serve
```

Buka alamat berikut di browser:

```text
http://127.0.0.1:8000
```

---

##  Database

Project menggunakan MySQL sebagai sistem manajemen basis data.

Migration yang ditemukan pada project mencakup tabel:
- `users`
- `planets`
- `quizzes`
- `videos`
- `password_resets`
- `failed_jobs`
- `personal_access_tokens`

Tabel pengguna juga memiliki atribut pendukung gamifikasi, yaitu `points`, `level`, dan `quiz_score`.

---

---

##  Pengembangan Selanjutnya

Beberapa hal yang dapat dikembangkan lebih lanjut:
- Menyempurnakan pengalaman pengguna pada perangkat mobile.
- Menambahkan variasi soal dan materi edukasi.
- Mengembangkan statistik perkembangan belajar pengguna.

---

##  Developer

**AstroVerse**  
Project edukasi tata surya berbasis web.

---

<p align="center">
  Made with curiosity about the universe 
</p>
