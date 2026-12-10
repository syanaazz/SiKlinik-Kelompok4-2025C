
<?php

require_once __DIR__ . '/../models/laporan_model.php';

$judul   = 'Laporan';
$halaman = 'laporan';

// Mengambil tahun berdasarkan tanggal acuan
$tahunAcuan = (int) substr(tanggal_acuan(), 0, 4);

// Mengambil daftar tahun dari database
$daftarTahun = array_map('intval', laporan_tahun_tersedia());

// Memastikan tahun acuan tersedia
if (!in_array($tahunAcuan, $daftarTahun, true)) {
    $daftarTahun[] = $tahunAcuan;
}

rsort($daftarTahun, SORT_NUMERIC);

// Memilih tahun laporan
$tahun = (int) ($_GET['tahun'] ?? $tahunAcuan);

// Validasi tahun
if (!in_array($tahun, $daftarTahun, true)) {
    $tahun = $tahunAcuan;
}

// Mengambil data laporan
$rataSpesialis = laporan_rata_biaya_spesialis();
$pasienRutin   = laporan_pasien_rutin($tahun);

// Menampilkan halaman laporan
require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/laporan.php';
require __DIR__ . '/../views/footer.php';
