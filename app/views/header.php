<?php
$menu = [
    'dashboard' => 'Dashboard',
    'pasien'    => 'Pasien',
    'dokter'    => 'Dokter',
    'kunjungan' => 'Kunjungan',
    'laporan'   => 'Laporan',
];
$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SiKlinik - <?= e($judul ?? '') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .sidebar { min-height: calc(100vh - 56px); background: #f1f3f5; }
    .sidebar .nav-link { color: #333; }
    .sidebar .nav-link.active { background: #0d6efd; color: #fff; border-radius: 6px; }
  </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SiKlinik</span>
    <span class="text-white small">Tanggal acuan: <?= e(tgl_indo(tanggal_acuan())) ?></span>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-2 sidebar p-3">
      <ul class="nav nav-pills flex-column gap-1">
        <?php foreach ($menu as $key => $label): ?>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === $key ? 'active' : '' ?>"
               href="index.php?page=<?= $key ?>"><?= $label ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </aside>
    <main class="col-md-10 p-4">
      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipe']) ?> alert-dismissible fade show">
          <?= e($flash['pesan']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>