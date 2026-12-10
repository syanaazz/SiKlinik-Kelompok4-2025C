
<h4 class="mb-4">Laporan Klinik</h4>

<!-- LAPORAN 4h -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="mb-3">
            <h5 class="mb-1">Rata-rata Biaya per Spesialis</h5>
            <p class="text-muted small mb-0">
                Menampilkan rata-rata biaya kunjungan berdasarkan
                spesialisasi dokter.
            </p>
            <span class="badge text-bg-primary mt-2">Soal 4h</span>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Spesialis</th>
                        <th class="text-end">Jumlah Kunjungan</th>
                        <th class="text-end">Rata-rata Biaya</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!$rataSpesialis): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada data kunjungan.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($rataSpesialis as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td><?= e($r['spesialis']) ?></td>

                            <td class="text-end">
                                <?= (int)$r['jumlah_kunjungan'] ?>
                            </td>

                            <td class="text-end fw-semibold">
                                <?= rupiah($r['rata_rata_biaya']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>


<!-- LAPORAN 4j -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-3">

            <div>
                <h5 class="mb-1">Laporan Pasien Rutin</h5>
                <p class="text-muted small mb-0">
                    Pasien dengan lebih dari 3 kunjungan dalam satu tahun.
                </p>
                <span class="badge text-bg-primary mt-2">Soal 4j</span>
            </div>

            <form method="get" action="index.php"
                  class="d-flex gap-2">

                <input type="hidden" name="page" value="laporan">

                <select name="tahun" class="form-select"
                        onchange="this.form.submit()">

                    <?php foreach ($daftarTahun as $t): ?>
                        <option value="<?= $t ?>"
                            <?= $t === $tahun ? 'selected' : '' ?>>
                            Tahun <?= $t ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <noscript>
                    <button class="btn btn-primary">
                        Tampilkan
                    </button>
                </noscript>
            </form>

        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>ID Pasien</th>
                        <th>Nama Pasien</th>
                        <th class="text-end">Jumlah Kunjungan</th>
                        <th class="text-end">Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!$pasienRutin): ?>
                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">
                                Tidak ada pasien rutin pada tahun
                                <?= (int)$tahun ?>.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($pasienRutin as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td><?= e($r['id_pasien']) ?></td>

                            <td><?= e($r['nama']) ?></td>

                            <td class="text-end">
                                <?= (int)$r['jumlah_kunjungan'] ?>
                            </td>

                            <td class="text-end">
                                <?= rupiah($r['total_biaya']) ?>
                            </td>

                            <td>
                                <span class="badge text-bg-success">
                                    Pasien Rutin
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>
