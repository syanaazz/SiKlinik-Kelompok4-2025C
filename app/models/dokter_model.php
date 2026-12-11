<?php

function dokter_spesialis_opsi(): array {
    return db()->query("
        SELECT DISTINCT spesialis
        FROM dokter
        ORDER BY spesialis
    ")->fetchAll();
}

function dokter_where(string $cari = '', string $spesialis = ''): array {
    $where = ['1=1'];
    $params = [];

    if ($cari !== '') {
        $where[] = '(id_dokter LIKE ? OR nama_dokter LIKE ? OR spesialis LIKE ?)';
        $params[] = '%' . $cari . '%';
        $params[] = '%' . $cari . '%';
        $params[] = '%' . $cari . '%';
    }

    if ($spesialis !== '') {
        $where[] = 'spesialis = ?';
        $params[] = $spesialis;
    }

    return [' WHERE ' . implode(' AND ', $where), $params];
}

function dokter_hitung(string $cari = '', string $spesialis = ''): int {
    [$w, $p] = dokter_where($cari, $spesialis);

    $st = db()->prepare("SELECT COUNT(*) AS n FROM dokter" . $w);
    $st->execute($p);

    return (int)($st->fetch()['n'] ?? 0);
}

function dokter_daftar(string $cari = '', string $spesialis = '', int $limit = 10, int $offset = 0): array {
    [$w, $p] = dokter_where($cari, $spesialis);

    $sql = "SELECT id_dokter, nama_dokter, spesialis
            FROM dokter" . $w . "
            ORDER BY nama_dokter ASC
            LIMIT ? OFFSET ?";

    $st = db()->prepare($sql);

    $i = 1;
    foreach ($p as $v) {
        $st->bindValue($i++, $v);
    }
    $st->bindValue($i++, $limit, PDO::PARAM_INT);
    $st->bindValue($i++, $offset, PDO::PARAM_INT);

    $st->execute();
    return $st->fetchAll();
}

function dokter_cari(string $id): ?array {
    $st = db()->prepare("
        SELECT id_dokter, nama_dokter, spesialis
        FROM dokter
        WHERE id_dokter = ?
    ");
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function dokter_tambah(array $d): void {
    $st = db()->prepare("
        INSERT INTO dokter (id_dokter, nama_dokter, spesialis)
        VALUES (?, ?, ?)
    ");
    $st->execute([
        $d['id_dokter'],
        $d['nama_dokter'],
        $d['spesialis']
    ]);
}

function dokter_ubah(array $d): void {
    $st = db()->prepare("
        UPDATE dokter
        SET nama_dokter = ?, spesialis = ?
        WHERE id_dokter = ?
    ");
    $st->execute([
        $d['nama_dokter'],
        $d['spesialis'],
        $d['id_dokter']
    ]);
}

function dokter_hapus(string $id): void {
    $st = db()->prepare("DELETE FROM dokter WHERE id_dokter = ?");
    $st->execute([$id]);
}