# Penjelasan Sistem

Dokumen ini memberikan penjelasan lengkap, objektif, dan terstruktur mengenai seluruh sistem pada proyek ini. Tujuannya untuk menjadi bahan laporan teknis yang menjelaskan arsitektur, alur data, komponen utama, dan petunjuk menjalankan aplikasi secara lokal.

## Ringkasan Proyek

Proyek ini adalah aplikasi berbasis Laravel (PHP) dengan antarmuka web yang menyediakan pengelolaan entitas `Barang`, sistem pelacakan (`Tracking`), manajemen pengguna dengan peran, serta fitur impor data (Excel) dan QR code untuk barang. Sistem menyimpan metrik SAW (Simple Additive Weighting) pada entitas `Barang` untuk keperluan penilaian/pemeringkatan barang.

## Tujuan Sistem

- Menyediakan CRUD untuk `Barang` beserta atribut-atribut penilaian.
- Menyimpan riwayat/aktivitas terkait barang melalui `Tracking`.
- Memungkinkan impor massal data barang melalui file Excel.
- Menghasilkan dan menyimpan QR code untuk tiap `Barang`.
- Menghitung dan menyimpan nilai SAW (`nilai_saw`) untuk kebutuhan perankingan.

## Arsitektur Tingkat Tinggi

- Framework: Laravel (struktur MVC: Models, Views, Controllers).
- Frontend: Blade views di `resources/views`, aset JS/CSS di `resources/js` dan `resources/css`.
- Database: MySQL/SQLite/Postgres (konfigurasi di `config/database.php` dan `.env`).
- Import/Export: menggunakan kelas import (`app/Imports/BarangImport.php`) — kemungkinan memakai paket `maatwebsite/excel`.

## Struktur Folder Utama (ringkas)

- `app/Models/` — model `Barang`, `Tracking`, `User`.
- `app/Http/Controllers/` — kontroler HTTP untuk fitur aplikasi.
- `app/Http/Requests/` — validasi request khusus.
- `app/Imports/` — logika impor (mis. `BarangImport.php`).
- `database/migrations/` — skema tabel dan perubahan (mencakup penambahan `qrcode`, field SAW, `nilai_saw`, `status`, dan `user_id` pada tabel terkait).
- `resources/views/` — tampilan Blade untuk dashboard, daftar barang, formulir, dll.
- `routes/web.php` dan `routes/auth.php` — deklarasi rute aplikasi.

## Komponen dan Perannya

1. Models

- `Barang`:
    - Menyimpan atribut barang termasuk: identitas, atribut SAW (mis. beberapa field bobot/parameter), `nilai_saw`, `qrcode`, dan `status`.
    - Biasanya berisi accessor/mutator untuk atribut yang diformat atau perhitungan ringan.
- `Tracking`:
    - Menyimpan riwayat perubahan atau aktivitas terkait `Barang` (mis. perubahan status, pemindahan, tindakan pengguna).
    - Memiliki relasi ke `User` (pembuat / pelaksana) dan ke `Barang`.
- `User`:
    - Model pengguna dengan atribut role/otorisasi. Role ditambahkan lewat migration `add_role_to_users_table.php`.

2. Controllers

- Menangani permintaan HTTP (melayani form, menerima file impor, menjalankan logika penyimpanan/ubah/hapus, mengarahkan ke view atau mengembalikan respons JSON).
- Kontroler bertanggung jawab memicu impor (`BarangImport`), memicu perhitungan SAW bila diperlukan, dan mencatat `Tracking`.

3. Imports

- `app/Imports/BarangImport.php` berfungsi untuk mem-parsing file Excel/CSV, memvalidasi baris, dan membuat/ memperbarui entri `Barang`.

4. Validasi (Requests)

- Kelas di `app/Http/Requests/` memusatkan aturan validasi untuk create/update `Barang` dan operasi lain agar konsistensi data terjaga.

5. Middleware & Providers

- Middleware standar Laravel (auth, web, verify) serta middleware khusus (jika ada) mengatur hak akses berdasarkan role.
- Service providers dapat mendaftarkan binding atau event listener terkait proses impor, perhitungan SAW, atau pembuatan QR code.

6. Views & Frontend

- Blade template menyajikan halaman dashboard, daftar barang, formulir tambah/edit, halaman pelacakan, dan laporan.
- Aset JS/CSS dikelola melalui Vite (`vite.config.js`) dan Tailwind (`tailwind.config.js`). Perintah build ada di `package.json`.

## Alur Data (Contoh Use Case)

1. Pengguna mengunggah file Excel lewat antarmuka impor.
2. `BarangImport` membaca setiap baris, memvalidasi, lalu membuat/ memperbarui record `Barang`.
3. Setelah pembuatan `Barang`, jika ada kolom SAW, sistem menghitung skor SAW dan menyimpan `nilai_saw` pada record.
4. Jika ada mekanisme QR code, sistem menghasilkan gambar/ string `qrcode` dan menyimpannya pada kolom `qrcode`.
5. Setiap perubahan penting dicatat pada tabel `trackings` oleh `Tracking` model.

## Perhitungan SAW (Simple Additive Weighting)

Catatan: Migrasi menunjukkan adanya field SAW dan `nilai_saw`. Implementasi tipikal:

- Kumpulkan atribut/parameter yang relevan untuk setiap `Barang` (mis. harga, kualitas, stok, fasilitas).
- Normalisasi tiap atribut sesuai jenis (benefit/cost).
- Kali setiap nilai ternormalisasi dengan bobot atribut.
- Jumlahkan hasil terbobot untuk mendapat `nilai_saw` final.

Lokasi implementasi SAW kemungkinan berada pada:

- Model `Barang` (metode bantu untuk menghitung `nilai_saw`), atau
- Service atau helper terpisah yang dipanggil setelah impor atau update.

## Database — Tabel Kunci dan Kolom Penting

- `barangs` (lihat migration `create_barangs_table.php` dan tambahan lain):
    - contoh kolom: `id`, `nama`, `deskripsi`, `qrcode`, `status`, `nilai_saw`, `saw_field_1`, `saw_field_2`, ... timestamps
- `trackings`:
    - contoh kolom: `id`, `barang_id`, `user_id`, `action`, `note`, timestamps
- `users`:
    - contoh kolom: `id`, `name`, `email`, `password`, `role`, timestamps

## Paket Pihak Ketiga yang Terlihat/Relevan

- `maatwebsite/excel` — impor/ekspor Excel (ada `app/Imports/BarangImport.php`).
- `barryvdh/laravel-dompdf` atau paket serupa (mungkin digunakan untuk laporan PDF jika ada fitur cetak laporan).
- Paket autentikasi/autorisasi standar Laravel.

## Keamanan dan Otorisasi

- Otentikasi: mekanisme Laravel default (routes `auth.php`) — pastikan `composer install` dan scaffolding auth (jika menggunakan Breeze/Jetstream) sudah dikonfigurasi.
- Otorisasi: pembatasan akses berdasarkan `role` di `User` — middleware dan pengecekan di kontroler harus mencegah akses tidak sah.

## Pengujian

- Struktur `tests/` berisi kerangka untuk `Feature` dan `Unit` tests. Untuk laporan, jalankan `php artisan test` untuk memverifikasi test-suite.

## Cara Menjalankan Aplikasi Secara Lokal

1. Salin file lingkungan: `cp .env.example .env` (atau buat `.env` lalu isi kredensial DB).
2. Instal dependensi PHP: `composer install`.
3. Instal dependensi frontend: `npm install`.
4. Generate key Laravel: `php artisan key:generate`.
5. Jalankan migrasi: `php artisan migrate`.
6. (Opsional) Seed data: `php artisan db:seed`.
7. Jalankan Vite untuk pengembangan frontend: `npm run dev`.
8. Jalankan server: `php artisan serve` atau gunakan environment (Laragon) untuk hosting lokal.

Contoh perintah singkat untuk environment developer:

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

## Lokasi Kode yang Perlu Diperiksa untuk Laporan

- Logika impor: `app/Imports/BarangImport.php`.
- Perhitungan SAW: periksa `app/Models/Barang.php`, `app/Services/` (jika ada), serta kontroler yang memicu perhitungan.
- Pembuatan QR code: cari penggunaan library QR (helper, controller, atau model mutator).
- Pencatatan aktivitas: `app/Models/Tracking.php` dan kontroler terkait.

## Rekomendasi untuk Laporan

- Sertakan diagram alur data singkat (impor → validasi → simpan → hitung SAW → catat tracking).
- Ambil contoh record database (dump JSON) untuk memperlihatkan `nilai_saw` dan `qrcode`.
- Verifikasi implementasi SAW: salin skrip atau fungsi yang melakukan normalisasi dan pembobotan untuk dokumentasi matematis.
- Lampirkan migration dan sample input impor (Excel) sebagai bukti proses.

## Batasan & Hal yang Perlu Diverifikasi

- Beberapa logika bisnis (mis. bobot SAW, normalisasi, pembuatan QR code, aturan role) mungkin tersembunyi di helper atau service — periksa repository untuk file selain yang disebutkan.
- Pastikan paket pihak ketiga yang diasumsikan terinstal (`maatwebsite/excel`, generator QR, PDF) memang tercantum di `composer.json`.

---

Dokumen ini bersifat deskriptif dan objektif berdasarkan struktur proyek. Jika Anda mau, saya dapat:

- Menambahkan diagram alur (Mermaid) atau contoh JSON/dump untuk lampiran laporan.
- Menelusuri kode untuk mengekstrak fungsi SAW persis dan menyalinnya ke bagian "Perhitungan SAW" untuk dokumentasi matematis.

Beritahu saya jika Anda ingin saya sertakan output spesifik (diagram, contoh data, atau cuplikan kode) untuk laporan Anda.
