<?php
session_start();
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/helpers.php';

$boleh   = ['dashboard', 'pasien', 'dokter', 'kunjungan', 'laporan'];
$halaman = $_GET['page'] ?? 'dashboard';
if (!in_array($halaman, $boleh, true)) {
    $halaman = 'dashboard';
}

$file = __DIR__ . '/../app/controllers/' . $halaman . '.php';
if (file_exists($file)) {
    require $file;
} else {
    $judul = ucfirst($halaman);
    require __DIR__ . '/../app/views/header.php';
    echo '<h4>' . e($judul) . '</h4><p class="text-muted">Halaman belum dibuat.</p>';
    require __DIR__ . '/../app/views/footer.php';
}