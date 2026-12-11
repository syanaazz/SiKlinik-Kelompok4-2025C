
<?php if ($aksi === 'tambah' || $aksi === 'ubah'): ?>

<!-- FORM TAMBAH / EDIT DOKTER -->

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">
            <?= $aksi === 'tambah' ? 'Tambah Dokter' : 'Edit Dokter' ?>
        </h3>
        <p class="text-muted mb-0">Kelola informasi dokter klinik.</p>
    </div>

    <a href="index.php?page=dokter" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">

        <form method="POST"
              action="index.php?page=dokter&aksi=<?= e($aksi) ?>">

            <input type="hidden" name="do" value="simpan">
            <input type="hidden" name="mode" value="<?= e($aksi) ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Dokter</label>
                <input type="text" name="id_dokter"
                       class="form-control"
                       maxlength="10"
                       value="<?= e($data['id_dokter']) ?>"
                       <?= $aksi === 'ubah' ? 'readonly' : 'required' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Dokter</label>
                <input type="text" name="nama_dokter"
                       class="form-control"
                       maxlength="100"
                       value="<?= e($data['nama_dokter']) ?>"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Spesialis</label>
                <input type="text" name="spesialis"
                       class="form-control"
                       maxlength="50"
                       value="<?= e($data['spesialis']) ?>"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                <?= $aksi === 'tambah' ? 'Simpan Dokter' : 'Simpan Perubahan' ?>
            </button>

            <a href="index.php?page=dokter"
               class="btn btn-outline-secondary">Batal</a>
        </form>

    </div>
</div>

<?php else: ?>

<!-- DAFTAR DOKTER -->

<style>
.dokter-card {
    border: none;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0,0,0,.05);
}

.dokter-toolbar {
    margin-bottom: 28px;
}

.dokter-toolbar form {
    row-gap: 18px !important;
}

.dokter-toolbar .form-control {
    min-height: 46px;
    border-radius: 11px;
}

.dokter-toolbar .btn {
    min-height: 46px;
    padding: 10px 18px;
    border-radius: 11px;
    white-space: nowrap;
}

.dokter-toolbar .toolbar-buttons {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    gap: 12px;
}

.dokter-table thead th {
    background: #f5f7fa;
    color: #64748b;
    font-size: 13px;
    padding: 16px;
    border: none;
    white-space: nowrap;
}

.dokter-table tbody td {
    padding: 17px 15px;
    vertical-align: middle;
}

.dokter-table tbody tr:hover {
    background: #f8fafc;
}

.badge-spesialis {
    display: inline-block;
    background: #e0f7fa;
    color: #008b9a;
    padding: 7px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
}

.badge-status {
    display: inline-block;
    background: #e5f7e9;
    color: #24934a;
    padding: 7px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
}

.dokter-actions {
    display: flex;
    justify-content: center;
    gap: 7px;
}

@media (max-width: 768px) {
    .dokter-toolbar .toolbar-buttons {
        width: 100%;
        justify-content: flex-start;
    }

    .dokter-toolbar .toolbar-buttons .btn {
        flex: 1;
    }
}
</style>

<!-- JUDUL -->

<div class="mb-4">
    <h3 class="fw-bold mb-1">Dokter</h3>
    <div class="text-muted small">
        Master &nbsp; • &nbsp; Dokter &nbsp; • &nbsp; Manage Dokter
    </div>
</div>

<div class="card dokter-card">
    <div class="card-body p-4">

        <!-- PENCARIAN DAN TOMBOL -->

        <div class="dokter-toolbar">

            <form method="GET" class="row g-3 align-items-center">

                <input type="hidden" name="page" value="dokter">

                <div class="col-lg-5 col-md-12">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari ID, nama, atau spesialis dokter..."
                           value="<?= e($cari) ?>">
                </div>

                <div class="col-lg-7 col-md-12">
                    <div class="toolbar-buttons">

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
                                class="btn btn-outline-success"
                                disabled>
                            Import Data
                        </button>

                        <button type="button"
                                class="btn btn-outline-success"
                                disabled>
                            Export
                        </button>

                    </div>
                </div>

            </form>

        </div>

        <!-- TABEL DATA DOKTER -->

        <div class="table-responsive">

            <table class="table dokter-table align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Dokter</th>
                        <th>Nama Dokter</th>
                        <th>Spesialisasi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!$rows): ?>

                        <tr>
                            <td colspan="6"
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
                                    <span class="badge-status">
                                        Aktif
                                    </span>
                                </td>

                                <td>
                                    <div class="dokter-actions">

                                        <a href="index.php?page=dokter&aksi=ubah&id=<?= urlencode($row['id_dokter']) ?>"
                                           class="btn btn-sm btn-success">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="index.php?page=dokter"
                                              onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">

                                            <input type="hidden"
                                                   name="do"
                                                   value="hapus">

                                            <input type="hidden"
                                                   name="id_dokter"
                                                   value="<?= e($row['id_dokter']) ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- JUMLAH DATA -->

        <div class="text-muted small mt-3">
            Jumlah dokter ditemukan: <?= count($rows) ?> data.
        </div>

    </div>
</div>

<?php endif; ?>
