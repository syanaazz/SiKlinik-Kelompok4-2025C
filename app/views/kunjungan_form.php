<h4 class="mb-3"><?= $aksi === 'ubah' ? 'Koreksi Kunjungan' : 'Registrasi Kunjungan' ?></h4>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<form method="post" action="index.php?page=kunjungan" style="max-width:560px">
  <input type="hidden" name="do" value="simpan">
  <input type="hidden" name="mode" value="<?= e($aksi) ?>">
  <input type="hidden" name="id_kunjungan" value="<?= e($data['id_kunjungan']) ?>">

  <div class="mb-3">
    <label class="form-label">Pasien</label>
    <?php if ($aksi === 'ubah'): ?>
      <input type="text" class="form-control" disabled
             value="<?= e($info['nama']) ?> (<?= e($info['id_pasien']) ?>)">
    <?php else: ?>
      <select name="id_pasien" class="form-select" required>
        <option value="">Pilih pasien</option>
        <?php foreach ($daftarPasien as $p): ?>
          <option value="<?= e($p['id_pasien']) ?>" <?= $p['id_pasien'] === $data['id_pasien'] ? 'selected' : '' ?>>
            <?= e($p['id_pasien']) ?> - <?= e($p['nama']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div class="form-text">Belum terdaftar? <a href="index.php?page=pasien&aksi=tambah">Daftarkan pasien baru</a>.</div>
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label class="form-label">Dokter</label>
    <select name="id_dokter" class="form-select" required>
      <option value="">Pilih dokter</option>
      <?php foreach ($daftarDokter as $d): ?>
        <option value="<?= e($d['id_dokter']) ?>" <?= $d['id_dokter'] === $data['id_dokter'] ? 'selected' : '' ?>>
          <?= e($d['nama_dokter']) ?> (<?= e($d['spesialis']) ?>)
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal Kunjungan</label>
    <input type="date" name="tgl_kunjungan" class="form-control"
           max="<?= e(tanggal_acuan()) ?>" value="<?= e($data['tgl_kunjungan']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Diagnosa</label>
    <input type="text" name="diagnosa" class="form-control" maxlength="150"
           value="<?= e($data['diagnosa']) ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Biaya (Rp)</label>
    <input type="number" name="biaya" class="form-control" min="1" step="1"
           value="<?= e($data['biaya']) ?>" required>
  </div>

  <button class="btn btn-primary">Simpan</button>
  <a href="index.php?page=kunjungan" class="btn btn-outline-secondary">Batal</a>
</form>

<?php if ($aksi === 'ubah'): ?>
  <hr class="my-4">
  <h6>Riwayat Koreksi</h6>
  <?php if (!$logs): ?>
    <p class="text-muted small">Belum pernah dikoreksi.</p>
  <?php else: ?>
    <table class="table table-sm">
      <thead><tr><th>Waktu</th><th>Perubahan</th></tr></thead>
      <tbody>
      <?php foreach ($logs as $l): ?>
        <tr><td class="text-nowrap"><?= e($l['diubah_pada']) ?></td><td><?= e($l['keterangan']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
<?php endif; ?>