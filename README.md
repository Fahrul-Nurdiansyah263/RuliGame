# RuliGame 🎮 — Neo-Brutalist Game Store Catalog & Landing Page

[![Laravel Version](https://img.shields.io/badge/Laravel-v12.x-FF2D20?style=flat-flat&logo=laravel)](https://laravel.com)
[![Tailwind CSS Version](https://img.shields.io/badge/Tailwind%20CSS-v4.x-38B2AC?style=flat-flat&logo=tailwind-css)](https://tailwindcss.com)
[![PHP Version](https://img.shields.io/badge/PHP-%5E8.2-777BB4?style=flat-flat&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green)](https://opensource.org/licenses/MIT)

**RuliGame** adalah platform katalog dan landing page toko game modern yang dirancang dengan estetika desain **Neo-Brutalism**. Aplikasi ini dibangun menggunakan framework **Laravel 12**, **Tailwind CSS v4**, **Vite**, dan database **SQLite** (bawaan).

Aplikasi ini menyajikan visual yang berani (*bold*), kontras tinggi, menggunakan font *Space Grotesk*, border hitam tebal, dan bayangan (*hard shadow*) khas gaya Neo-Brutalisme untuk memberikan kesan premium, unik, dan interaktif bagi para gamer.

---

## ✨ Fitur Utama

- **Neo-Brutalist UI/UX**: Desain antarmuka berani dengan skema warna kuning-hitam-putih yang memikat, lengkap dengan mikro-animasi pada tombol (*hover* & *active transitions*).
- **Dynamic Game Catalog**: Menampilkan daftar game original yang diambil secara dinamis dari database, lengkap dengan informasi genre, platform, deskripsi singkat, gambar thumbnail, serta harga dalam format mata uang Rupiah (IDR).
- **Modular Blade Components**: UI dibagi menjadi beberapa komponen Blade yang rapi dan terorganisir (`Navbar`, `Hero`, `Services`, `About`, `Product Card Grid`, `Testimonials`, dan `Footer`).
- **Database Seeding**: Dilengkapi seeder data awal yang berisi 10 judul game populer seperti *Elden Ring*, *God of War Ragnarök*, *Hogwarts Legacy*, dll.

---

## ⚙️ Fitur CRUD Admin (Manajemen Katalog Game)

Untuk mengelola katalog game yang tampil pada landing page, aplikasi menyediakan dashboard admin lengkap di rute `/admin/games` dengan fitur CRUD terintegrasi:

1. **Create (Tambah Game Baru)**
   - Formulir input terperinci bergaya brutalist: Nama, Genre, Platform, Harga, dan Deskripsi Game.
   - Pengunggahan berkas thumbnail produk secara lokal ke dalam folder `storage/app/public/thumbnails`.
2. **Read (Lihat Katalog & Dashboard)**
   - Tabel administrasi bersih bergaya Neo-Brutalisme yang menampilkan detail lengkap setiap game.
   - Pemuatan gambar dinamis: secara cerdas mendeteksi apakah thumbnail berupa URL eksternal (dari data seeder) atau berkas lokal hasil unggahan.
3. **Update (Edit Data & Thumbnail)**
   - Pengisian formulir edit otomatis (*pre-filled*) berdasarkan game terpilih.
   - Menampilkan preview thumbnail yang sedang aktif saat ini.
   - Dukungan unggah ulang gambar thumbnail: Jika gambar baru diunggah, berkas lama otomatis terhapus dari penyimpanan lokal untuk menghemat disk. Jika tidak diganti, data thumbnail lama tetap terjaga.
4. **Delete (Hapus Game & Berkas)**
   - Menghapus data game secara permanen dari database.
   - Dilengkapi **Neo-Brutalist Confirmation Modal** berbasis Javascript (tanpa `alert`/`confirm` bawaan browser) untuk kenyamanan dan keamanan UI/UX.
   - Menghapus berkas thumbnail fisik dari penyimpanan server secara otomatis saat game dihapus.

---

## 🛠️ Tech Stack & Dependencies

- **Framework Core**: [Laravel 12.x](https://laravel.com)
- **Frontend Compiler**: [Vite 6.x](https://vite.dev) & [Laravel Vite Plugin](https://github.com/laravel/vite-plugin)
- **Styling**: [Tailwind CSS v4.x](https://tailwindcss.com) dengan custom utility class untuk efek Neo-Brutalisme.
- **Database**: SQLite (secara bawaan/default).
- **Fonts**: [Space Grotesk](https://fonts.google.com/specimen/Space+Grotesk) via Google Fonts.

---

## 📂 Struktur Folder Penting

Berikut adalah beberapa komponen penting dalam proyek ini:

- **Routing**: Rute aplikasi didefinisikan pada [`routes/web.php`](routes/web.php) yang memuat rute publik dan grup admin.
- **Controller**: Logika katalog dan operasi CRUD ditangani di [`app/Http/Controllers/GameController.php`](app/Http/Controllers/GameController.php).
- **Model**: Model data game terletak di [`app/Models/Game.php`](app/Models/Game.php) dengan properti `$fillable` lengkap.
- **Views**:
  - Halaman utama: [`resources/views/landing.blade.php`](resources/views/landing.blade.php).
  - Komponen modular: [`resources/views/components/`](resources/views/components/) (Navbar, Hero, Product, About, dll).
  - Layout admin (masih berupa template kosong): [`resources/views/admin/games/`](resources/views/admin/games/) (`index`, `create`, `edit`).
- **Seeder & Migration**:
  - Migrasi database game: [`database/migrations/2026_05_26_023721_create_games_table.php`](database/migrations/2026_05_26_023721_create_games_table.php).
  - Seeder game populer: [`database/seeders/GameSeeder.php`](database/seeders/GameSeeder.php).

---

## 🚀 Panduan Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi **RuliGame** di lingkungan lokal Anda:

### 1. Prasyarat (Prerequisites)
Pastikan komputer Anda sudah terinstal:
- PHP >= 8.2
- Composer
- Node.js & NPM

### 2. Kloning Repositori
```bash
git clone https://github.com/username/RuliGame.git
cd RuliGame
```

### 3. Instal Dependensi
Instal paket composer PHP:
```bash
composer install
```
Instal paket frontend JavaScript:
```bash
npm install
```

### 4. Konfigurasi Environment File
Salin file konfigurasi `.env.example` ke `.env`:
```bash
cp .env.example .env
```
*(Di Windows PowerShell)*:
```powershell
copy .env.example .env
```

Lalu buat Application Key baru:
```bash
php artisan key:generate
```

### 5. Setup Database (SQLite)
Secara default, Laravel 12 menggunakan SQLite. Buat file database kosong:
*(Di Linux/macOS)*:
```bash
touch database/database.sqlite
```
*(Di Windows PowerShell)*:
```powershell
New-Item -Path database/database.sqlite -ItemType File
```

Jalankan migrasi tabel beserta pengisian data awal (*seeding*):
```bash
php artisan migrate --seed
```
*Catatan: Seeder game didefinisikan terpisah. Jika data game tidak otomatis muncul, jalankan:*
```bash
php artisan db:seed --class=GameSeeder
```

### 6. Menjalankan Server
Jalankan server lokal Laravel dan compiler aset Vite secara bersamaan dengan satu perintah bawaan:
```bash
composer run dev
```
Atau jalankan secara terpisah di dua terminal berbeda:
- **Terminal 1 (Laravel Server)**:
  ```bash
  php artisan serve
  ```
- **Terminal 2 (Vite Compiler)**:
  ```bash
  npm run dev
  ```

Buka browser Anda dan akses aplikasi di: **`http://127.0.0.1:8000`**

---

## 🔗 Arsitektur Rute (Route Architecture)

Aplikasi ini mendefinisikan rute-rute berikut:

| Method | URI | Route Name | Controller Action | Deskripsi |
|---|---|---|---|---|
| **GET** | `/` | `home` | `GameController@landing` | Halaman landing utama (publik) |
| **GET** | `/admin/games` | `admin.games.index` | `GameController@index` | Daftar game di panel admin |
| **GET** | `/admin/games/create` | `admin.games.create` | `GameController@create` | Form tambah game baru |
| **POST** | `/admin/games` | `admin.games.store` | `GameController@store` | Menyimpan game baru ke database |
| **GET** | `/admin/games/{game}` | `admin.games.show` | `GameController@show` | Menampilkan detail spesifik game |
| **GET** | `/admin/games/{game}/edit` | `admin.games.edit` | `GameController@edit` | Form ubah data game |
| **PUT** | `/admin/games/{game}` | `admin.games.update` | `GameController@update` | Memperbarui data game ke database |
| **DELETE** | `/admin/games/{game}` | `admin.games.destroy` | `GameController@destroy` | Menghapus game dari database |

---

## 🎨 Detail Desain Neo-Brutalisme

Visual RuliGame dirancang agar tampil berani dan berbeda dari landing page store konvensional. Fitur desain yang diterapkan meliputi:
- **Borders & Shadows**: Border hitam pebal (`border-3` atau `border-4` solid `#000`) yang digabungkan dengan hard shadow (`box-shadow: 5px 5px 0px #000` atau `8px 8px 0px #000`) tanpa *blur*.
- **Typography**: Menggunakan font sans-serif geometris **Space Grotesk** dengan bobot *extra bold* dan huruf kapital (*uppercase*) pada judul-judul utama.
- **Micro-Animations**: Tombol bertransisi saat di-hover/di-klik dengan memindahkan posisi tombol secara diagonal dan memperkecil bayangan (mensimulasikan penekanan fisik).

---

## 📝 Lisensi

Aplikasi ini dirilis di bawah lisensi [MIT License](LICENSE).
