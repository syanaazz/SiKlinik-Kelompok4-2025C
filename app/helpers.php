<?php
// Tanggal acuan: demo = 2026-11-13, produksi = hari ini (setara CURDATE())
function tanggal_acuan(): string {
    return MODE_DEMO ? TANGGAL_ACUAN : date('Y-m-d');
}

// Escape output HTML (cegah XSS)
function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Rp7.650.000
function rupiah($n): string {
    return 'Rp' . number_format((float)$n, 0, ',', '.');
}

// 13 Nov 2026
function tgl_indo(?string $tgl): string {
    if (!$tgl) return '-';
    $bln = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    [$y, $m, $d] = explode('-', $tgl);
    return (int)$d . ' ' . $bln[(int)$m] . ' ' . $y;
}

// Notifikasi sukses/gagal
function flash_set(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}
function flash_get(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function redirect(string $page, string $extra = ''): void {
    header('Location: index.php?page=' . $page . $extra);
    exit;
}
function hari_indo(string $tgl): string {
    $hariInggris = date('l', strtotime($tgl));
    $map = [
        'Sunday'    => 'Minggu',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
    ];
    return $map[$hariInggris] ?? $hariInggris;
}

function tgl_indo_panjang(string $tgl): string {
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    [$y, $m, $d] = explode('-', $tgl);
    return (int)$d . ' ' . $bulan[(int)$m] . ' ' . $y;
}