<?php

// Mengambil pilihan spesialis untuk dropdown filter
function dokter_spesialis_semua(): array {
    return db()->query(
        "SELECT DISTINCT spesialis FROM dokter ORDER BY spesialis"
    )->fetchAll();
}

// Mengambil daftar dokter, jumlah pasien unik, dan jumlah kunjungan
function dokter_daftar(string $cari = '', string $spesialis = ''): array {
    $sql = "SELECT
                d.id_dokter,
                d.nama_dokter,
                d.spesialis,
                COUNT(DISTINCT k.id_pasien) AS jumlah_pasien,
                COUNT(k.id_kunjungan) AS jumlah_kunjungan
            FROM dokter d
            LEFT JOIN kunjungan k
                ON d.id_dokter = k.id_dokter
            WHERE (
                d.id_dokter LIKE ?
                OR d.nama_dokter LIKE ?
                OR d.spesialis LIKE ?
            )";

    $params = [
        "%$cari%",
        "%$cari%",
        "%$cari%"
    ];

    if ($spesialis !== '') {
        $sql .= " AND d.spesialis = ?";
        $params[] = $spesialis;
    }

    $sql .= " GROUP BY
                d.id_dokter,
                d.nama_dokter,
                d.spesialis
              ORDER BY d.nama_dokter";

    $st = db()->prepare($sql);
    $st->execute($params);

    return $st->fetchAll();
}

// Menghitung total dokter sesuai filter
function dokter_hitung(string $cari = '', string $spesialis = ''): int {
    $sql = "SELECT COUNT(*) FROM dokter
            WHERE (
                id_dokter LIKE ?
                OR nama_dokter LIKE ?
                OR spesialis LIKE ?
            )";

    $params = ["%$cari%", "%$cari%", "%$cari%"];

    if ($spesialis !== '') {
        $sql .= " AND spesialis = ?";
        $params[] = $spesialis;
    }

    $st = db()->prepare($sql);
    $st->execute($params);

    return (int)$st->fetchColumn();
}

// Mencari satu dokter
function dokter_cari(string $id): ?array {
    $st = db()->prepare(
        "SELECT * FROM dokter WHERE id_dokter = ?"
    );
    $st->execute([$id]);

    return $st->fetch() ?: null;
}

// Menambahkan dokter
function dokter_tambah(array $d): void {
    $st = db()->prepare(
        "INSERT INTO dokter (id_dokter, nama_dokter, spesialis)
         VALUES (?, ?, ?)"
    );

    $st->execute([
        $d['id_dokter'],
        $d['nama_dokter'],
        $d['spesialis']
    ]);
}

// Mengubah dokter
function dokter_ubah(array $d): void {
    $st = db()->prepare(
        "UPDATE dokter
         SET nama_dokter = ?, spesialis = ?
         WHERE id_dokter = ?"
    );

    $st->execute([
        $d['nama_dokter'],
        $d['spesialis'],
        $d['id_dokter']
    ]);
}

// Menghapus dokter
function dokter_hapus(string $id): void {
    $st = db()->prepare(
        "DELETE FROM dokter WHERE id_dokter = ?"
    );

    $st->execute([$id]);
}