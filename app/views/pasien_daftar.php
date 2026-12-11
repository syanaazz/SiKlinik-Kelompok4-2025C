<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Pasien <span class="badge text-bg-secondary">4d</span></h4>
  <a href="index.php?page=pasien&aksi=tambah" class="btn btn-primary">+ Pasien Baru</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
  <input type="hidden" name="page" value="pasien">
  <div class="col-md-4">
    <input type="text" name="cari" class="form-control" placeholder="Cari ID atau nama pasien..." value="<?= e($cari) ?>">
  </div>
  <div class="col-md-3">
    <select name="filter" class="form-select">
      <option value="">Semua</option>
      <option value="lansia" <?= $filter === 'lansia' ? 'selected' : '' ?>>Lansia (&gt; 60 tahun)</option>
    </select>
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-primary">Cari</button>
    <a href="index.php?page=pasien" class="btn btn-outline-secondary">Reset</a>
  </div>
</form>

<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead>
    <tr>
      <th>ID</th><th>Nama</th><th>Jenis Kelamin</th><th>Tgl Lahir</th>
      <th class="text-end">Usia</th><th class="text-end">Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php if (!$rows): ?>
    <tr><td colspan="6" class="text-center text-muted">Tidak ada data.</td></tr>
  <?php endif; ?>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['id_pasien']) ?></td>
      <td><?= e($r['nama']) ?></td>
      <td><?= $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
      <td><?= e(tgl_indo($r['tgl_lahir'])) ?></td>
      <td class="text-end">
        <?= (int)$r['usia'] ?>
        <?php if ((int)$r['usia'] > 60): ?><span class="badge text-bg-warning">lansia</span><?php endif; ?>
      </td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-secondary"
           href="index.php?page=pasien&aksi=detail&id=<?= urlencode($r['id_pasien']) ?>">Profil</a>
        <a class="btn btn-sm btn-outline-primary"
           href="index.php?page=pasien&aksi=ubah&id=<?= urlencode($r['id_pasien']) ?>">Ubah</a>
        <form method="post" action="index.php?page=pasien" class="d-inline"
              onsubmit="return confirm('Hapus pasien <?= e(addslashes($r['nama'])) ?>?');">
          <input type="hidden" name="do" value="hapus">
          <input type="hidden" name="id_pasien" value="<?= e($r['id_pasien']) ?>">
          <button class="btn btn-sm btn-outline-danger">Hapus</button>
        </form>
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
           href="index.php?page=pasien&hal=<?= $i ?>&cari=<?= urlencode($cari) ?>&filter=<?= urlencode($filter) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul></nav>
<?php endif; ?>