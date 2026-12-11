<?php
$kata = preg_split('/\s+/', trim($p['nama']));
$inisial = mb_strtoupper(mb_substr($kata[0], 0, 1) . (isset($kata[1]) ? mb_substr($kata[1], 0, 1) : ''));
?>
<a href="index.php?page=pasien" class="text-decoration-none">&larr; Kembali ke daftar</a>

<div class="card p-3 my-3">
  <div class="d-flex align-items-center gap-3">
    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
         style="width:64px;height:64px;font-size:1.3rem"><?= e($inisial) ?></div>
    <div>
      <h5 class="mb-1"><?= e($p['nama']) ?>
        <?php if ((int)$p['usia'] > 60): ?><span class="badge text-bg-warning">lansia</span><?php endif; ?>
      </h5>
      <div class="text-muted small">
        <?= e($p['id_pasien']) ?> |
        <?= $p['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?> |
        <?= e(tgl_indo($p['tgl_lahir'])) ?> (<?= (int)$p['usia'] ?> tahun) |
        <?= e($p['alamat']) ?>
      </div>
    </div>
  </div>
  <hr>
  <div class="d-flex flex-wrap gap-4 align-items-center">
    <div><small class="text-muted">Kunjungan (<?= $tahun ?>)</small>
         <div class="fs-5"><?= (int)$ring['jumlah_kunjungan'] ?> kunjungan</div></div>
    <div><small class="text-muted">Total biaya (<?= $tahun ?>)</small>
         <div class="fs-5"><?= rupiah($ring['total_biaya']) ?></div></div>
    <?php if ($rutin): ?>
      <span class="badge text-bg-success fs-6">Pasien rutin <span class="badge text-bg-light">4j</span></span>
    <?php endif; ?>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
  <h5 class="mb-0">Riwayat Kunjungan <small class="text-muted">(terbaru di atas)</small>
    <span class="badge text-bg-secondary">4b</span></h5>
  <a class="btn btn-primary btn-sm"
     href="index.php?page=kunjungan&aksi=tambah&id_pasien=<?= urlencode($p['id_pasien']) ?>">+ Kunjungan Baru</a>
</div>

<?php if (!$riwayat): ?>
  <p class="text-muted">Belum ada riwayat kunjungan.</p>
<?php endif; ?>

<?php foreach ($riwayat as $k): ?>
  <div class="card mb-2">
    <div class="card-body d-flex justify-content-between">
      <div>
        <div class="fw-semibold"><?= e(tgl_indo($k['tgl_kunjungan'])) ?></div>
        <div>Diagnosa: <?= e($k['diagnosa'] ?: '-') ?></div>
        <small class="text-muted"><?= e($k['nama_dokter']) ?> (<?= e($k['spesialis']) ?>)</small>
      </div>
      <div class="fw-semibold"><?= rupiah($k['biaya']) ?></div>
    </div>
  </div>
<?php endforeach; ?>