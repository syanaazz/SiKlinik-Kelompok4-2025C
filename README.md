SiKlinik — Sistem Informasi Klinik
SiKlinik adalah aplikasi web untuk mengelola data pasien dan dokter, mencatat kunjungan, serta melihat pendapatan klinik. Aplikasi ini dikembangkan oleh Kelompok 4, Kelas 2025C untuk Studi Kasus 4 pada Mini Project Basis Data Lanjut.
Menjalankan aplikasi dengan XAMPP di Windows
Siapkan XAMPP dengan Apache, PHP, MySQL/MariaDB, dan phpMyAdmin. Contoh berikut menggunakan Apache pada port 80 dan basis data pada port 3306.
1. Unduh proyek dan jalankan XAMPP
1. Pada halaman repositori GitHub, pilih branch main, lalu klik Code → Download ZIP.
2. Ekstrak ZIP ke C:\xampp\htdocs\. Pastikan file public\index.php berada di C:\xampp\htdocs\SiKlinik-Kelompok4-2025C-main\public\index.php.
3. Buka XAMPP Control Panel, lalu klik Start pada Apache dan MySQL.
2. Impor basis data
1. Buka phpMyAdmin, klik New, lalu buat basis data kosong bernama db_siklinik.
2. Klik db_siklinik di panel kiri, lalu buka tab Import.
3. Klik Choose File, pilih [database.sql](database/database.sql) dari folder proyek, lalu klik Import atau Go.
4. Setelah impor selesai, buka tab Structure. Tabel yang muncul adalah pasien, dokter, kunjungan, log_kunjungan, dan users. Data awal mencakup 6 pasien, 4 dokter, dan 11 kunjungan.
3. Atur koneksi basis data
1. Di dalam folder proyek, buka folder config.
2. Salin [config.example.php](config/config.example.php) ke folder yang sama, lalu beri nama salinannya config.php. Aplikasi membaca file config/config.php saat dijalankan.
3. Buka config.php. Jika MySQL lokal menggunakan host 127.0.0.1, basis data db_siklinik, pengguna root, dan kata sandi kosong, pengaturan contoh sudah sesuai. Jika akun MySQL berbeda, sesuaikan DB_USER dan DB_PASS dengan akun lokal.
4. Untuk memeriksa hasil latihan dengan tanggal acuan 13 November 2026, gunakan pengaturan bawaan MODE_DEMO = true dan TANGGAL_ACUAN = '2026-11-13'.
File config.php digunakan secara lokal. Repositori menyediakan file contoh agar setiap pengguna dapat mengatur koneksi di komputernya sendiri.
4. Buka dan periksa aplikasi
Buka SiKlinik di localhost. Jika nama folder hasil ekstraksi berbeda, sesuaikan nama folder pada alamat tersebut.

Untuk memeriksa apakah aplikasi berhasil membaca data awal, buka Dashboard, pilih periode Oktober 2026, lalu klik Terapkan. Dashboard menampilkan 5 kunjungan dengan total pendapatan Rp1.250.000. Pada menu Pasien, buka profil Budi Santoso (P001) untuk melihat empat kunjungan pada tahun 2026, diurutkan dari yang terbaru.
Menu aplikasi
Menu	Fungsi
Dashboard	Melihat ringkasan kunjungan, pendapatan, kinerja dokter, dan komposisi pasien.
Pasien	Mengelola data pasien, menyaring pasien berdasarkan usia, dan melihat riwayat kunjungan.
Dokter	Melihat daftar dokter berdasarkan spesialisasi dan jumlah pasien yang ditangani.
Kunjungan	Mencatat dan melihat data kunjungan pasien.
Laporan	Melihat rekap berdasarkan data kunjungan klinik.


Jika aplikasi belum terbuka
Pesan yang muncul	Yang perlu diperiksa
Failed opening required ... config/config.php	Pastikan salinan file bernama tepat config.php di folder config.
Unknown database 'db_siklinik' atau tabel tidak ditemukan	Pastikan nama basis data sesuai dengan DB_NAME dan file SQL sudah diimpor ke basis data tersebut.
Access denied	Sesuaikan nama pengguna dan kata sandi MySQL di config/config.php.
404 Not Found	Cocokkan alamat di browser dengan nama folder di dalam htdocs, lalu buka subfolder public/.
