<?php

function dashboard_total_pasien(): int {
    $st = db()->query("SELECT COUNT(*) AS total FROM pasien");
    $row = $st->fetch();
    return (int)($row['total'] ?? 0);
}

function dashboard_total_dokter(): int {
    $st = db()->query("SELECT COUNT(*) AS total FROM dokter");
    $row = $st->fetch();
    return (int)($row['total'] ?? 0);
}

function dashboard_ringkasan_bulan(string $bulan): array {
    $awal  = $bulan . '-01';
    $akhir = date('Y-m-d', strtotime($awal . ' +1 month'));

    $st = db()->prepare("
        SELECT 
            COUNT(*) AS total_kunjungan,
            COALESCE(SUM(biaya), 0) AS total_pendapatan
        FROM kunjungan
        WHERE tgl_kunjungan >= ?
          AND tgl_kunjungan < ?
    ");
    $st->execute([$awal, $akhir]);

    return $st->fetch() ?: [
        'total_kunjungan' => 0,
        'total_pendapatan' => 0
    ];
}

function dashboard_kinerja_dokter(string $bulan): array {
    $awal  = $bulan . '-01';
    $akhir = date('Y-m-d', strtotime($awal . ' +1 month'));

    $st = db()->prepare("
        SELECT 
            d.id_dokter,
            d.nama_dokter,
            COUNT(k.id_kunjungan) AS jumlah_kunjungan,
            COALESCE(SUM(k.biaya), 0) AS total_pendapatan
        FROM dokter d
        LEFT JOIN kunjungan k 
            ON d.id_dokter = k.id_dokter
           AND k.tgl_kunjungan >= ?
           AND k.tgl_kunjungan < ?
        GROUP BY d.id_dokter, d.nama_dokter
        ORDER BY jumlah_kunjungan DESC, total_pendapatan DESC, d.nama_dokter ASC
    ");
    $st->execute([$awal, $akhir]);

    return $st->fetchAll();
}

function dashboard_komposisi_pasien(): array {
    $st = db()->query("
        SELECT jenis_kelamin, COUNT(*) AS jumlah
        FROM pasien
        GROUP BY jenis_kelamin
    ");

    $hasil = [
        'L' => 0,
        'P' => 0
    ];

    foreach ($st->fetchAll() as $row) {
        $jk = $row['jenis_kelamin'];
        $hasil[$jk] = (int)$row['jumlah'];
    }

    return $hasil;
}

function dashboard_diagnosis_terbanyak(int $limit = 5): array {
    $limit = max(1, $limit);

    $sql = "
        SELECT diagnosa, COUNT(*) AS jumlah
        FROM kunjungan
        GROUP BY diagnosa
        ORDER BY jumlah DESC, diagnosa ASC
        LIMIT $limit
    ";

    return db()->query($sql)->fetchAll();
}

function dashboard_rata_biaya_spesialis(): array {
    $st = db()->query("
        SELECT 
            d.spesialis,
            ROUND(AVG(k.biaya), 0) AS rata_biaya
        FROM dokter d
        JOIN kunjungan k ON d.id_dokter = k.id_dokter
        GROUP BY d.spesialis
        ORDER BY rata_biaya DESC, d.spesialis ASC
    ");

    return $st->fetchAll();
}