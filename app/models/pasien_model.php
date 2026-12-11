<?php
// WHERE dinamis: pencarian (ID/nama) + filter lansia. Semua tetap memakai parameter.
function pasien_where(string $cari, string $filter): array {
    $where  = ['(nama LIKE ? OR id_pasien LIKE ?)'];
    $params = ['%' . $cari . '%', '%' . $cari . '%'];
    if ($filter === 'lansia') {
        $where[]  = 'TIMESTAMPDIFF(YEAR, tgl_lahir, ?) > 60';   // Soal 4d: filter lansia
        $params[] = tanggal_acuan();
    }
    return [' WHERE ' . implode(' AND ', $where), $params];
}

function pasien_hitung(string $cari, string $filter): int {
    [$w, $p] = pasien_where($cari, $filter);
    $st = db()->prepare("SELECT COUNT(*) AS n FROM pasien" . $w);
    $st->execute($p);
    return (int)$st->fetch()['n'];
}

// -- Soal 4d: daftar pasien dengan kolom usia (TIMESTAMPDIFF) dan filter lansia
function pasien_daftar(string $cari, string $filter, int $limit, int $offset): array {
    [$w, $p] = pasien_where($cari, $filter);
    $sql = "SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat,
                   TIMESTAMPDIFF(YEAR, tgl_lahir, ?) AS usia
            FROM pasien" . $w . "
            ORDER BY id_pasien
            LIMIT ? OFFSET ?";
    $st = db()->prepare($sql);
    $i = 1;
    $st->bindValue($i++, tanggal_acuan());                 // tanggal acuan untuk kolom usia
    foreach ($p as $v) {
        $st->bindValue($i++, $v);
    }
    $st->bindValue($i++, $limit, PDO::PARAM_INT);
    $st->bindValue($i++, $offset, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

// -- Soal 4d: profil satu pasien beserta usianya
function pasien_profil(string $id): ?array {
    $sql = "SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat,
                   TIMESTAMPDIFF(YEAR, tgl_lahir, ?) AS usia
            FROM pasien
            WHERE id_pasien = ?";
    $st = db()->prepare($sql);
    $st->execute([tanggal_acuan(), $id]);
    return $st->fetch() ?: null;
}

// -- Soal 4b: linimasa riwayat kunjungan pasien (JOIN, ORDER BY DESC)
function pasien_riwayat(string $id): array {
    $sql = "SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya,
                   d.nama_dokter, d.spesialis
            FROM kunjungan k
            JOIN dokter d ON k.id_dokter = d.id_dokter
            WHERE k.id_pasien = ?
            ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC";
    $st = db()->prepare($sql);
    $st->execute([$id]);
    return $st->fetchAll();
}

// -- Soal 4j: jumlah kunjungan dan total biaya pasien pada satu tahun (untuk penanda "Pasien rutin")
function pasien_ringkasan_tahun(string $id, int $tahun): array {
    $sql = "SELECT COUNT(*) AS jumlah_kunjungan,
                   COALESCE(SUM(biaya), 0) AS total_biaya
            FROM kunjungan
            WHERE id_pasien = ?
              AND tgl_kunjungan >= ? AND tgl_kunjungan < ?";
    $st = db()->prepare($sql);
    $st->execute([$id, $tahun . '-01-01', ($tahun + 1) . '-01-01']);
    return $st->fetch();
}

// ===== CRUD =====
function pasien_id_baru(): string {
    $r = db()->query("SELECT id_pasien FROM pasien ORDER BY id_pasien DESC LIMIT 1")->fetch();
    $n = $r ? (int)substr($r['id_pasien'], 1) + 1 : 1;
    return 'P' . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
}

function pasien_cari(string $id): ?array {
    $st = db()->prepare("SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat FROM pasien WHERE id_pasien = ?");
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function pasien_tambah(array $d): void {
    $st = db()->prepare("INSERT INTO pasien (id_pasien, nama, tgl_lahir, jenis_kelamin, alamat) VALUES (?, ?, ?, ?, ?)");
    $st->execute([$d['id_pasien'], $d['nama'], $d['tgl_lahir'], $d['jenis_kelamin'], $d['alamat']]);
}

function pasien_ubah(array $d): void {
    $st = db()->prepare("UPDATE pasien SET nama = ?, tgl_lahir = ?, jenis_kelamin = ?, alamat = ? WHERE id_pasien = ?");
    $st->execute([$d['nama'], $d['tgl_lahir'], $d['jenis_kelamin'], $d['alamat'], $d['id_pasien']]);
}

function pasien_hapus(string $id): void {
    $st = db()->prepare("DELETE FROM pasien WHERE id_pasien = ?");
    $st->execute([$id]);
}