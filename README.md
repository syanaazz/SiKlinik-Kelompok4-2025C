**SiKlinik — Sistem Informasi Klinik**

SiKlinik adalah aplikasi web untuk mengelola data pasien dan dokter, mencatat kunjungan, serta melihat pendapatan klinik. Aplikasi ini dikembangkan oleh Kelompok 4 Kelas 2025C untuk Studi Kasus 4 pada Mini Project Basis Data Lanjut.

**Menjalankan SiKlinik dengan XAMPP di Windows**

**Unduh proyek**

1. Di halaman utama repositori, pilih branch `main`, lalu klik **Code → Download ZIP**.
2. Ekstrak ZIP ke `C:\xampp\htdocs\`. Pastikan folder `SiKlinik-Kelompok4-2025C-main` langsung berisi folder `app`, `config`, `database`, dan `public`.
3. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.

**Impor database**

1. Buka [phpMyAdmin](http://localhost/phpmyadmin/) di browser.
2. Klik **New**, masukkan nama `db_siklinik`, lalu klik **Create**.
3. Pilih `db_siklinik` di sebelah kiri, lalu buka tab **Import**.
4. Klik **Choose File** dan pilih `database.sql` dari folder `database` di dalam proyek. Klik **Import** atau **Go**.
5. Setelah impor berhasil, buka tab **Structure**. Akan terlihat lima tabel, yaitu `dokter`, `pasien`, `kunjungan`, `log_kunjungan`, dan `users`.

**Atur koneksi database**

1. Buka folder `config` di dalam proyek.
2. Salin `config.example.php` ke folder yang sama. Beri nama salinannya `config.php`.
3. Buka `config.php`. Pengaturan bawaan menggunakan host `127.0.0.1`, database `db_siklinik`, username `root`, dan password kosong. Jika pengaturan MySQL di komputer sudah sama, langsung lanjut ke langkah berikutnya. Jika akun MySQL berbeda, sesuaikan `DB_USER` dan `DB_PASS`, lalu simpan.

**Buka dan uji aplikasi**

1. Buka [SiKlinik di localhost](http://localhost/SiKlinik-Kelompok4-2025C-main/public/). Jika folder proyek sudah diganti namanya, sesuaikan alamat tersebut dengan nama folder di `htdocs`.
2. Pada menu **Dashboard**, pilih **Oktober 2026**, lalu klik **Terapkan**. Dengan data awal, dashboard menampilkan **5 kunjungan** dan total pendapatan **Rp1.250.000**.
3. Untuk memeriksa riwayat pasien, buka menu **Pasien**, lalu pilih profil **Budi Santoso (P001)**. Halaman profil menampilkan empat kunjungan selama tahun 2026, diurutkan dari yang terbaru.

**Menu aplikasi**

- **Dashboard** menampilkan ringkasan kunjungan, pendapatan, kinerja dokter, dan komposisi pasien.
- **Pasien** digunakan untuk mengelola data pasien dan melihat riwayat kunjungan.
- **Dokter** menampilkan daftar dokter, spesialisasi, dan jumlah pasien yang ditangani.
- **Kunjungan** digunakan untuk mencatat dan melihat kunjungan pasien.
- **Laporan** menampilkan rekap berdasarkan data kunjungan klinik.
