<?php if ($aksi === 'tambah' || $aksi === 'ubah'): ?>

<!-- FORM TAMBAH DAN EDIT DOKTER -->

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">
            <?= $aksi === 'tambah' ? 'Tambah Dokter' : 'Edit Dokter' ?>
        </h3>
        <p class="text-muted">Kelola informasi dokter SiKlinik.</p>
    </div>

    <a href="index.php?page=dokter"
       class="btn btn-outline-secondary">Kembali</a>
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
                <label class="form-label">ID Dokter</label>
                <input type="text" name="id_dokter"
                       class="form-control"
                       maxlength="10"
                       value="<?= e($data['id_dokter']) ?>"
                       <?= $aksi === 'ubah' ? 'readonly' : 'required' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <input type="text" name="nama_dokter"
                       class="form-control"
                       maxlength="100"
                       value="<?= e($data['nama_dokter']) ?>"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Spesialis</label>
                <input type="text" name="spesialis"
                       class="form-control"
                       maxlength="50"
                       value="<?= e($data['spesialis']) ?>"
                       required>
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

<!-- TAMPILAN DAFTAR DOKTER -->

<style>
.dokter-tabs {
    border-bottom: 1px solid #dee2e6;
    gap: 8px;
    margin-bottom: 24px;
}

.dokter-tabs .nav-link {
    color: #64748b;
    padding: 12px 16px;
    border-radius: 8px 8px 0 0;
    border: 1px solid transparent;
    font-weight: 500;
}

.dokter-tabs .nav-link.active {
    color: #245db5;
    background: white;
    border-color: #dee2e6 #dee2e6 white;
}

.dokter-tabs .badge {
    background: #6c757d;
    margin-left: 5px;
}

.dokter-table th {
    padding: 15px 12px;
    white-space: nowrap;
}

.dokter-table td {
    padding: 15px 12px;
    vertical-align: middle;
}

.dokter-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.04);
}
</style>

<!-- JUDUL HALAMAN -->

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Dokter</h3>
        <div class="text-muted small">
            Master &nbsp; • &nbsp; Dokter &nbsp; • &nbsp; Manage Dokter
        </div>
    </div>

    <a href="index.php?page=dokter&aksi=tambah"
       class="btn btn-primary">
        + Dokter Baru
    </a>
</div>


<!-- SOAL 4a: MENAMPILKAN SEMUA DOKTER -->

<ul class="nav nav-tabs dokter-tabs">

    <li class="nav-item">
        <a class="nav-link <?= $filter === 'semua' ? 'active' : '' ?>"
           href="index.php?page=dokter&filter=semua">
            Semua Dokter
            <span class="badge">4a</span>
        </a>
    </li>


    <!-- SOAL 4e: DOKTER DENGAN PASIEN LEBIH DARI 2 -->

    <li class="nav-item">
        <a class="nav-link <?= $filter === 'pasien2' ? 'active' : '' ?>"
           href="index.php?page=dokter&filter=pasien2">
            Pasien &gt; 2
            <span class="badge">4e</span>
        </a>
    </li>


    <!-- SOAL 4i: DOKTER YANG BELUM AKTIF -->

    <li class="nav-item">
        <a class="nav-link <?= $filter === 'belum_aktif' ? 'active' : '' ?>"
           href="index.php?page=dokter&filter=belum_aktif">
            Belum Aktif
            <span class="badge">4i</span>
        </a>
    </li>

</ul>

<!-- PENCARIAN DAN FILTER SPESIALIS -->

<form method="GET"
      action="index.php"
      class="row g-3 align-items-center mb-4">

    <input type="hidden" name="page" value="dokter">
    <input type="hidden" name="filter" value="<?= e($filter) ?>">

    <div class="col-md-5">
        <input type="text"
               name="cari"
               class="form-control"
               placeholder="Cari ID atau nama dokter..."
               value="<?= e($cari) ?>">
    </div>

    <div class="col-md-3">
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

    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="index.php?page=dokter&filter=<?= e($filter) ?>"
           class="btn btn-outline-secondary">
            Reset
        </a>
    </div>

</form>

<!-- TABEL HASIL FILTER -->

<div class="card dokter-card">
    <div class="card-body p-3">

        <div class="table-responsive">

            <table class="table table-hover dokter-table mb-0">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Dokter</th>
                        <th>Spesialis</th>
                        <th class="text-end">Jumlah Pasien</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
           
                <tbody>

                <?php if (!$rows): ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Tidak ada data dokter ditemukan.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($rows as $row): ?>

                    <tr>
                        <td><?= e($row['id_dokter']) ?></td>

                        <td class="fw-semibold">
                            <?= e($row['nama_dokter']) ?>
                        </td>

                        <td><?= e($row['spesialis']) ?></td>

                        <td class="text-end">
                            <?= (int)$row['jumlah_pasien'] ?>
                        </td>

                        <!-- TOMBOL AKSI -->
                        <td class="text-center">

                            <!-- EDIT DOKTER -->
                            <a href="index.php?page=dokter&aksi=ubah&id=<?= urlencode($row['id_dokter']) ?>"
                            class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <!-- HAPUS DOKTER -->
                            <form method="POST"
                                action="index.php?page=dokter"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">

                                <input type="hidden" name="do" value="hapus">

                                <input type="hidden"
                                    name="id_dokter"
                                    value="<?= e($row['id_dokter']) ?>">

                                <input type="hidden"
                                    name="filter"
                                    value="<?= e($filter) ?>">

                                <button type="submit" class="btn btn-sm btn-danger">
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
