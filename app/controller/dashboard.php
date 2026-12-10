<?php
$judul = 'Dashboard';

$jml = [];
foreach (['pasien', 'dokter', 'kunjungan'] as $t) {
    // nama tabel dari array tetap di kode, bukan dari input pengguna
    $jml[$t] = db()->query("SELECT COUNT(*) AS n FROM $t")->fetch()['n'];
}

require __DIR__ . '/../views/header.php';
?>
<h4>Dashboard Klinik</h4>
<div class="row g-3 mt-1">
  <div class="col-md-4"><div class="card p-3"><small>Pasien Terdaftar</small><h3><?= $jml['pasien'] ?></h3></div></div>
  <div class="col-md-4"><div class="card p-3"><small>Dokter</small><h3><?= $jml['dokter'] ?></h3></div></div>
  <div class="col-md-4"><div class="card p-3"><small>Total Kunjungan</small><h3><?= $jml['kunjungan'] ?></h3></div></div>
</div>
<?php require __DIR__ . '/../views/footer.php'; ?>