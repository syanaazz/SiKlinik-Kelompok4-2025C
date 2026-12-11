<h4 class="mb-3"><?= $aksi === 'ubah' ? 'Ubah Pasien' : 'Tambah Pasien' ?></h4>

<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<form method="post" action="index.php?page=pasien" style="max-width:520px">
  <input type="hidden" name="do" value="simpan">
  <input type="hidden" name="mode" value="<?= e($aksi) ?>">
  <input type="hidden" name="id_pasien" value="<?= e($data['id_pasien']) ?>">

  <?php if ($aksi === 'ubah'): ?>
    <div class="mb-3">
      <label class="form-label">ID Pasien</label>
      <input type="text" class="form-control" value="<?= e($data['id_pasien']) ?>" disabled>
    </div>
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" maxlength="100"
           value="<?= e($data['nama']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tgl_lahir" class="form-control"
           max="<?= e(tanggal_acuan()) ?>" value="<?= e($data['tgl_lahir']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-select" required>
      <option value="">Pilih</option>
      <option value="L" <?= $data['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
      <option value="P" <?= $data['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Alamat</label>
    <input type="text" name="alamat" class="form-control" maxlength="200"
           value="<?= e($data['alamat']) ?>">
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a href="index.php?page=pasien" class="btn btn-outline-secondary">Batal</a>
</form>