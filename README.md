# Sistem Informasi Pemilihan Restoran dengan GDSS

Sistem informasi berbasis web untuk pemilihan restoran terbaik menggunakan metode **Group Decision Support System (GDSS)** yang mengkombinasikan **TOPSIS** dan **Borda Count**.

## 📋 Deskripsi Project

Aplikasi ini membantu proses pengambilan keputusan kelompok dalam memilih restoran terbaik berdasarkan multiple kriteria. Setiap Decision Maker (DM) memberikan penilaian terhadap alternatif restoran, kemudian sistem menghitung ranking menggunakan metode TOPSIS untuk setiap DM, dan mengagregasi hasilnya menggunakan metode Borda Count untuk mendapatkan ranking final kelompok.

## ✨ Fitur Utama

- 🔐 **Autentikasi & Role Management** (Admin & Decision Maker)
- 📊 **Dashboard** dengan visualisasi hasil GDSS
- 🍽️ **Manajemen Alternatif** (Restoran)
- 📝 **Manajemen Kriteria** dengan tipe Benefit/Cost
- ⚖️ **Pembobotan Kriteria** per Decision Maker
- 📈 **Penilaian Alternatif** per Decision Maker
- 🧮 **Kalkulasi TOPSIS** untuk setiap DM
- 🎯 **Agregasi Borda Count** untuk ranking kelompok
- 📱 **Responsive UI** dengan Tailwind CSS

## 🛠️ Teknologi

- **Framework**: Laravel 11.x
- **PHP**: ^8.2
- **Database**: SQLite (default) / MySQL
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Authentication**: Laravel Sanctum

## 📦 Instalasi

### Prasyarat

- PHP >= 8.2
- Composer
- Node.js & NPM
- Database (SQLite/MySQL)

### Langkah Instalasi

1. **Clone Repository**
```bash
git clone <repository-url>
cd laravel-si
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Konfigurasi Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database** (Edit file `.env`)
```env
DB_CONNECTION=sqlite
# Atau untuk MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel_si
# DB_USERNAME=root
# DB_PASSWORD=
```

5. **Migrasi Database & Seeder**
```bash
php artisan migrate --seed
```

6. **Build Assets**
```bash
npm run dev
# Atau untuk production:
# npm run build
```

7. **Jalankan Server**
```bash
php artisan serve
```

Aplikasi dapat diakses di: `http://localhost:8000`

## 🗂️ Struktur Database

### Tables Utama:

- **users** - Data pengguna (Admin & Decision Maker)
- **alternatives** (alternatifs) - Data alternatif restoran
- **criteria** (kriterias) - Data kriteria penilaian
- **dm_weights** - Bobot kriteria per DM
- **assessments** (assesments) - Penilaian alternatif oleh DM

## 🧮 Metodologi

### 1. TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)

Untuk setiap Decision Maker:
- Membuat matriks keputusan ternormalisasi
- Membuat matriks ternormalisasi terbobot
- Menentukan solusi ideal positif (A+) dan negatif (A-)
- Menghitung jarak setiap alternatif ke A+ dan A-
- Menghitung nilai preferensi (closeness coefficient)

### 2. Borda Count

Agregasi ranking dari semua DM:
- Mengkonversi ranking TOPSIS setiap DM menjadi poin Borda
- Formula: `Poin = (n - rank) + 1`
- Menjumlahkan total poin untuk setiap alternatif
- Ranking final berdasarkan total poin tertinggi

## 📁 Struktur Kode Penting

```
app/
├── Http/Controllers/
│   ├── AuthController.php          # Autentikasi
│   ├── GdssController.php          # API GDSS
│   └── Web/
│       ├── AlternativeController.php
│       ├── AssessmentController.php
│       ├── CriterionController.php
│       └── DashboardController.php
├── Models/
│   ├── User.php
│   ├── Alternatif.php
│   ├── Kriteria.php
│   ├── Assesment.php
│   └── DMWeight.php
└── Services/
    ├── TopsisService.php           # Logika TOPSIS
    └── BordaService.php            # Logika Borda Count
```

## 🔑 Default Login

Setelah seeder:

**Admin:**
- Email: `admin@example.com`
- Password: `password`

**Decision Maker:**
- Email: `dm1@example.com` - `dm4@example.com`
- Password: `password`

## 🚀 API Endpoints

```
GET  /api/topsis/{userId}  - Hasil TOPSIS per DM
GET  /api/borda            - Hasil agregasi Borda Count
```

## 📝 Catatan Penting

- Pastikan setiap DM sudah memberikan bobot untuk semua kriteria
- Pastikan setiap DM sudah memberikan penilaian untuk semua alternatif
- Nilai penilaian harus dalam range yang valid sesuai kriteria
- Tipe kriteria (Benefit/Cost) mempengaruhi perhitungan A+ dan A-

## 🤝 Kontribusi

Kontribusi selalu welcome! Silakan buat pull request atau issue untuk saran dan perbaikan.

## 📄 Lisensi

Project ini menggunakan [MIT License](https://opensource.org/licenses/MIT).
