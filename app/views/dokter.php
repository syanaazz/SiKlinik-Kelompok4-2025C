<?php if ($aksi === 'tambah' || $aksi === 'ubah'): ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">
            <?= $aksi === 'tambah' ? 'Tambah Dokter' : 'Edit Dokter' ?>
        </h3>
        <p class="text-muted mb-0">Kelola informasi dokter SiKlinik.</p>
    </div>

    <a href="index.php?page=dokter" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
    <?php foreach ($errors as $error): ?>
        <div><?= e($error) ?></div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST"
              action="index.php?page=dokter&aksi=<?= e($aksi) ?>">

            <input type="hidden" name="do" value="simpan">
            <input type="hidden" name="mode" value="<?= e($aksi) ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Dokter</label>
                <input type="text" name="id_dokter"
                       class="form-control" maxlength="10"
                       value="<?= e($data['id_dokter']) ?>"
                       <?= $aksi === 'ubah' ? 'readonly' : 'required' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Dokter</label>
                <input type="text" name="nama_dokter"
                       class="form-control" maxlength="100"
                       value="<?= e($data['nama_dokter']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Spesialis</label>
                <input type="text" name="spesialis"
                       class="form-control" maxlength="50"
                       value="<?= e($data['spesialis']) ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Dokter
            </button>

            <a href="index.php?page=dokter"
               class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<?php else: ?>

<style>
.dokter-card {
    border: 0;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,.05);
}

.dokter-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-bottom: 28px;
}

.dokter-toolbar .form-control,
.dokter-toolbar .form-select {
    min-height: 44px;
    border-radius: 11px;
}

.dokter-toolbar .btn {
    min-height: 44px;
    border-radius: 11px;
    padding: 9px 17px;
    white-space: nowrap;
}

.dokter-table thead th {
    background: #f5f7fb;
    color: #667085;
    font-weight: 600;
    padding: 15px;
    white-space: nowrap;
}

.dokter-table tbody td {
    padding: 16px 15px;
    vertical-align: middle;
}

.badge-spesialis {
    background: #e0f7fa;
    color: #087b8b;
    padding: 7px 12px;
    border-radius: 8px;
    font-weight: 600;
}

.badge-aktif {
    background: #dcfce7;
    color: #166534;
    padding: 7px 12px;
    border-radius: 8px;
}

.badge-belum {
    background: #fff1f2;
    color: #be123c;
    padding: 7px 12px;
    border-radius: 8px;
}

.badge-pasien {
    background: #eaf2ff;
    color: #2457a7;
    padding: 7px 12px;
    border-radius: 8px;
}

.dokter-toolbar .search-input {
    flex: 1 1 270px;
    min-width: 200px;
}

.dokter-toolbar .filter-select {
    flex: 0 1 190px;
    min-width: 150px;
}

.dokter-toolbar .toolbar-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

@media(max-width: 768px) {
    .dokter-toolbar .search-input,
    .dokter-toolbar .filter-select {
        flex: 1 1 100%;
    }
}
</style>

<div class="mb-4">
    <h2 class="fw-bold mb-1">Dokter</h2>
    <div class="text-muted small">
        Master &nbsp; • &nbsp; Dokter &nbsp; • &nbsp; Manage Dokter
    </div>
</div>

<div class="card dokter-card">
    <div class="card-body p-4">

        <!-- PENCARIAN DAN FILTER -->
        <form method="GET" class="dokter-toolbar">
            <input type="hidden" name="page" value="dokter">

            <div class="search-input">
                <input type="text" name="cari"
                       class="form-control"
                       placeholder="Cari ID, nama, atau spesialis dokter..."
                       value="<?= e($cari) ?>">
            </div>

            <div class="filter-select">
                <select name="spesialis" class="form-select">
                    <option value="">Semua Spesialis</option>

                    <?php foreach ($opsiSpesialis as $op): ?>
                        <option value="<?= e($op['spesialis']) ?>"
                            <?= $spesialis === $op['spesialis'] ? 'selected' : '' ?>>
                            <?= e($op['spesialis']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="toolbar-actions">
                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <a href="index.php?page=dokter"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

                <a href="index.php?page=dokter&aksi=tambah"
                   class="btn btn-success">
                    + Tambah Dokter
                </a>

                <button type="button"
                        class="btn btn-outline-success" disabled>
                    Import Data
                </button>

                <button type="button"
                        class="btn btn-outline-success" disabled>
                    Export
                </button>
            </div>
        </form>

        <!-- TABEL DOKTER -->
        <div class="table-responsive">
            <table class="table dokter-table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Dokter</th>
                        <th>Nama Dokter</th>
                        <th>Spesialisasi</th>
                        <th>Jumlah Pasien Unik</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!$rows): ?>
                    <tr>
                        <td colspan="7"
                            class="text-center text-muted py-4">
                            Data dokter tidak ditemukan.
                        </td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($rows as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>

                        <td class="fw-semibold">
                            <?= e($row['id_dokter']) ?>
                        </td>

                        <td>
                            <?= e($row['nama_dokter']) ?>
                        </td>

                        <td>
                            <span class="badge-spesialis">
                                <?= e($row['spesialis']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge-pasien">
                                <?= (int)$row['jumlah_pasien'] ?> pasien
                            </span>

                            <?php if ((int)$row['jumlah_pasien'] > 2): ?>
                                <div class="small text-success mt-1">
                                    Lebih dari 2 pasien
                                </div>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ((int)$row['jumlah_kunjungan'] === 0): ?>
                                <span class="badge-belum">
                                    Belum pernah menangani
                                </span>
                            <?php else: ?>
                                <span class="badge-aktif">
                                    Aktif
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <a href="index.php?page=dokter&aksi=ubah&id=<?= urlencode($row['id_dokter']) ?>"
                               class="btn btn-sm btn-success">
                                Edit
                            </a>

                            <form method="POST"
                                  action="index.php?page=dokter"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">

                                <input type="hidden"
                                       name="do" value="hapus">

                                <input type="hidden"
                                       name="id_dokter"
                                       value="<?= e($row['id_dokter']) ?>">

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-3">
            Jumlah dokter ditemukan: <?= $total ?> data.
        </div>

    </div>
</div>

<?php endif; ?>