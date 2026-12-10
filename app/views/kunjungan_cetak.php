<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bukti Kunjungan No. <?= (int)$info['id_kunjungan'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print { .no-print { display: none; } }
    .bukti { max-width: 560px; margin: 30px auto; }
  </style>
</head>
<body>
<div class="bukti border p-4">
  <h4 class="text-center mb-0">SiKlinik</h4>
  <p class="text-center text-muted small">Bukti Kunjungan</p>
  <hr>
  <table class="table table-borderless table-sm mb-0">
    <tr><td style="width:150px">No. Kunjungan</td><td>: <?= (int)$info['id_kunjungan'] ?></td></tr>
    <tr><td>Tanggal</td><td>: <?= e(tgl_indo($info['tgl_kunjungan'])) ?></td></tr>
    <tr><td>Pasien</td><td>: <?= e($info['nama']) ?> (<?= e($info['id_pasien']) ?>)</td></tr>
    <tr><td>Jenis kelamin</td><td>: <?= $info['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
    <tr><td>Usia</td><td>: <?= (int)$info['usia'] ?> tahun</td></tr>
    <tr><td>Dokter</td><td>: <?= e($info['nama_dokter']) ?> (<?= e($info['spesialis']) ?>)</td></tr>
    <tr><td>Diagnosa</td><td>: <?= e($info['diagnosa'] ?: '-') ?></td></tr>
    <tr><td class="fw-bold">Biaya</td><td class="fw-bold">: <?= rupiah($info['biaya']) ?></td></tr>
  </table>
  <hr>
  <p class="small text-muted mb-0">Dicetak pada <?= e(tgl_indo(tanggal_acuan())) ?></p>
</div>
<div class="text-center no-print mb-4">
  <button class="btn btn-primary" onclick="window.print()">Cetak</button>
  <button class="btn btn-outline-secondary" onclick="window.close()">Tutup</button>
</div>
</body>
</html>