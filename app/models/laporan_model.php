
<?php

// Mengambil tahun yang tersedia dalam database
function laporan_tahun_tersedia(): array {
    $sql = "SELECT DISTINCT YEAR(tgl_kunjungan) AS tahun
            FROM kunjungan
            ORDER BY tahun DESC";

    return db()->query($sql)->fetchAll(PDO::FETCH_COLUMN);
}


// SOAL 4h: Rata-rata biaya berdasarkan spesialis
function laporan_rata_biaya_spesialis(): array {
    $sql = "SELECT
                d.spesialis,
                COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                ROUND(AVG(k.biaya), 0) AS rata_rata_biaya
            FROM dokter d
            JOIN kunjungan k
                ON d.id_dokter = k.id_dokter
            GROUP BY d.spesialis
            ORDER BY rata_rata_biaya DESC";

    return db()->query($sql)->fetchAll();
}


// SOAL 4j: Pasien rutin lebih dari 3 kunjungan per tahun
function laporan_pasien_rutin(int $tahun): array {
    $awal = $tahun . '-01-01';
    $akhir = ($tahun + 1) . '-01-01';

    $sql = "SELECT
                p.id_pasien,
                p.nama,
                COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                SUM(k.biaya) AS total_biaya
            FROM pasien p
            JOIN kunjungan k
                ON p.id_pasien = k.id_pasien
            WHERE k.tgl_kunjungan >= ?
              AND k.tgl_kunjungan < ?
            GROUP BY p.id_pasien, p.nama
            HAVING COUNT(k.id_kunjungan) > 3
            ORDER BY jumlah_kunjungan DESC";

    $stmt = db()->prepare($sql);
    $stmt->execute([$awal, $akhir]);

    return $stmt->fetchAll();
}
