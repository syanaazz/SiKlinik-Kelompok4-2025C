<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Kunjungan</h4>
  <a href="index.php?page=kunjungan&aksi=tambah" class="btn btn-primary">+ Registrasi Kunjungan</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
  <input type="hidden" name="page" value="kunjungan">
  <div class="col-md-4">
    <input type="text" name="cari" class="form-control" placeholder="Cari ID atau nama pasien..." value="<?= e($cari) ?>">
  </div>
  <div class="col-md-3">
    <input type="month" name="bulan" class="form-control" value="<?= e($bulan) ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-primary">Cari</button>
    <a href="index.php?page=kunjungan" class="btn btn-outline-secondary">Reset</a>
  </div>
</form>

<p class="text-muted small mb-2"><?= (int)$total ?> kunjungan ditemukan.</p>

<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead>
    <tr>
      <th>No</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Diagnosa</th>
      <th class="text-end">Biaya</th><th class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php if (!$rows): ?>
    <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>
  <?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id_kunjungan'] ?></td>
      <td><?= e(tgl_indo($r['tgl_kunjungan'])) ?></td>
      <td><?= e($r['nama']) ?> <small class="text-muted">(<?= e($r['id_pasien']) ?>)</small></td>
      <td><?= e($r['nama_dokter']) ?></td>
      <td><?= e($r['diagnosa'] ?: '-') ?></td>
      <td class="text-end"><?= rupiah($r['biaya']) ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-secondary" target="_blank"
           href="index.php?page=kunjungan&aksi=cetak&id=<?= (int)$r['id_kunjungan'] ?>">Cetak</a>
        <a class="btn btn-sm btn-outline-primary"
           href="index.php?page=kunjungan&aksi=ubah&id=<?= (int)$r['id_kunjungan'] ?>">Koreksi</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<?php if ($jmlHal > 1): ?>
  <nav><ul class="pagination">
    <?php for ($i = 1; $i <= $jmlHal; $i++): ?>
      <li class="page-item <?= $i === $hal ? 'active' : '' ?>">
        <a class="page-link"
           href="index.php?page=kunjungan&hal=<?= $i ?>&cari=<?= urlencode($cari) ?>&bulan=<?= urlencode($bulan) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul></nav>
<?php endif; ?>