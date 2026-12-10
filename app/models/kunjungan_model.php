<?php
function kunjungan_pasien_semua(): array {
    return db()->query("SELECT id_pasien, nama FROM pasien ORDER BY nama")->fetchAll();
}
function kunjungan_dokter_semua(): array {
    return db()->query("SELECT id_dokter, nama_dokter, spesialis FROM dokter ORDER BY nama_dokter")->fetchAll();
}

// WHERE dinamis: pencarian (ID/nama pasien) + filter bulan (YYYY-MM)
function kunjungan_where(string $cari, string $bulan): array {
    $where  = ['(p.nama LIKE ? OR p.id_pasien LIKE ?)'];
    $params = ['%' . $cari . '%', '%' . $cari . '%'];
    if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
        $where[]  = 'k.tgl_kunjungan >= ?';
        $params[] = $bulan . '-01';
        $where[]  = 'k.tgl_kunjungan < ?';
        $params[] = date('Y-m-d', strtotime($bulan . '-01 +1 month'));
    }
    return [' WHERE ' . implode(' AND ', $where), $params];
}

function kunjungan_hitung(string $cari, string $bulan): int {
    [$w, $p] = kunjungan_where($cari, $bulan);
    $st = db()->prepare("SELECT COUNT(*) AS n
                         FROM kunjungan k JOIN pasien p ON k.id_pasien = p.id_pasien" . $w);
    $st->execute($p);
    return (int)$st->fetch()['n'];
}

// Daftar kunjungan (JOIN pasien + dokter)
function kunjungan_daftar(string $cari, string $bulan, int $limit, int $offset): array {
    [$w, $p] = kunjungan_where($cari, $bulan);
    $sql = "SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya,
                   p.id_pasien, p.nama, d.nama_dokter
            FROM kunjungan k
            JOIN pasien p ON k.id_pasien = p.id_pasien
            JOIN dokter d ON k.id_dokter = d.id_dokter" . $w . "
            ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC
            LIMIT ? OFFSET ?";
    $st = db()->prepare($sql);
    $i = 1;
    foreach ($p as $v) { $st->bindValue($i++, $v); }
    $st->bindValue($i++, $limit, PDO::PARAM_INT);
    $st->bindValue($i++, $offset, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

// Satu kunjungan lengkap (untuk form ubah dan cetak bukti)
function kunjungan_cari(int $id): ?array {
    $sql = "SELECT k.id_kunjungan, k.id_pasien, k.id_dokter, k.tgl_kunjungan, k.diagnosa, k.biaya,
                   p.nama, p.tgl_lahir, p.jenis_kelamin,
                   TIMESTAMPDIFF(YEAR, p.tgl_lahir, ?) AS usia,
                   d.nama_dokter, d.spesialis
            FROM kunjungan k
            JOIN pasien p ON k.id_pasien = p.id_pasien
            JOIN dokter d ON k.id_dokter = d.id_dokter
            WHERE k.id_kunjungan = ?";
    $st = db()->prepare($sql);
    $st->execute([tanggal_acuan(), $id]);
    return $st->fetch() ?: null;
}

function kunjungan_tambah(array $d): int {
    $st = db()->prepare("INSERT INTO kunjungan (id_pasien, id_dokter, tgl_kunjungan, diagnosa, biaya)
                         VALUES (?, ?, ?, ?, ?)");
    $st->execute([$d['id_pasien'], $d['id_dokter'], $d['tgl_kunjungan'], $d['diagnosa'], $d['biaya']]);
    return (int)db()->lastInsertId();
}

// Koreksi: UPDATE + catatan log dalam SATU transaksi. Mengembalikan false jika tidak ada perubahan.
function kunjungan_ubah(array $d, array $lama): bool {
    $ket = [];
    if ($lama['id_dokter'] !== $d['id_dokter'])         $ket[] = 'Dokter: ' . $lama['id_dokter'] . ' -> ' . $d['id_dokter'];
    if ($lama['tgl_kunjungan'] !== $d['tgl_kunjungan']) $ket[] = 'Tanggal: ' . $lama['tgl_kunjungan'] . ' -> ' . $d['tgl_kunjungan'];
    if ((string)$lama['diagnosa'] !== $d['diagnosa'])   $ket[] = 'Diagnosa: ' . $lama['diagnosa'] . ' -> ' . $d['diagnosa'];
    if ((int)$lama['biaya'] !== (int)$d['biaya'])       $ket[] = 'Biaya: ' . rupiah($lama['biaya']) . ' -> ' . rupiah($d['biaya']);
    if (!$ket) return false;

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $st = $pdo->prepare("UPDATE kunjungan
                             SET id_dokter = ?, tgl_kunjungan = ?, diagnosa = ?, biaya = ?
                             WHERE id_kunjungan = ?");
        $st->execute([$d['id_dokter'], $d['tgl_kunjungan'], $d['diagnosa'], $d['biaya'], $d['id_kunjungan']]);

        $lg = $pdo->prepare("INSERT INTO log_kunjungan (id_kunjungan, keterangan) VALUES (?, ?)");
        $lg->execute([$d['id_kunjungan'], mb_substr(implode('; ', $ket), 0, 255)]);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}

function kunjungan_log(int $id): array {
    $st = db()->prepare("SELECT diubah_pada, keterangan FROM log_kunjungan
                         WHERE id_kunjungan = ? ORDER BY id_log DESC");
    $st->execute([$id]);
    return $st->fetchAll();
}