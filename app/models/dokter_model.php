<?php

// SOAL 4a, 4e, 4i
// Mengambil daftar dokter dan menghitung pasien unik
function dokter_daftar(
    string $cari = '',
    string $filter = '',
    string $spesialis = ''
): array {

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

    // Filter spesialis
    if ($spesialis !== '') {
        $sql .= " AND d.spesialis = ?";
        $params[] = $spesialis;
    }

    $sql .= " GROUP BY
                d.id_dokter,
                d.nama_dokter,
                d.spesialis";

    // SOAL 4e: Pasien lebih dari 2
    if ($filter === 'pasien2') {
        $sql .= " HAVING COUNT(DISTINCT k.id_pasien) > 2";
    }

    // SOAL 4i: Belum pernah menangani pasien
    elseif ($filter === 'belum_aktif') {
        $sql .= " HAVING COUNT(k.id_kunjungan) = 0";
    }

    $sql .= " ORDER BY d.nama_dokter";

    $st = db()->prepare($sql);
    $st->execute($params);

    return $st->fetchAll();
}


// Menghitung jumlah dokter
function dokter_hitung(
    string $cari = '',
    string $filter = '',
    string $spesialis = ''
): int {

    return count(
        dokter_daftar($cari, $filter, $spesialis)
    );
}


// Mengambil pilihan spesialis
function dokter_spesialis_semua(): array {

    $st = db()->query(
        "SELECT DISTINCT spesialis
         FROM dokter
         ORDER BY spesialis"
    );

    return $st->fetchAll();
}


// Mencari dokter berdasarkan ID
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
        "INSERT INTO dokter
         (id_dokter, nama_dokter, spesialis)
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
