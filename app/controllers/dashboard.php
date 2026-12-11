<?php
require_once __DIR__ . '/../models/dashboard_model.php';

$judul   = 'Dashboard';
$halaman = 'dashboard';

$bulan = trim($_GET['bulan'] ?? substr(tanggal_acuan(), 0, 7));

if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
    $bulan = substr(tanggal_acuan(), 0, 7);
}

$totalPasien = dashboard_total_pasien();
$totalDokter = dashboard_total_dokter();

$ringkasan = dashboard_ringkasan_bulan($bulan);
$totalKunjungan = (int)$ringkasan['total_kunjungan'];
$totalPendapatan = (float)$ringkasan['total_pendapatan'];

$kinerjaDokter = dashboard_kinerja_dokter($bulan);
$komposisi = dashboard_komposisi_pasien();
$diagnosisTerbanyak = dashboard_diagnosis_terbanyak(5);
$rataBiayaSpesialis = dashboard_rata_biaya_spesialis();

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/dashboard.php';
require __DIR__ . '/../views/footer.php';