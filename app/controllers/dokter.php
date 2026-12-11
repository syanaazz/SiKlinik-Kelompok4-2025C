<?php

require_once __DIR__ . '/../models/dokter_model.php';

$judul = 'Data Dokter';
$halaman = 'dokter';
$aksi = $_GET['aksi'] ?? 'daftar';
$errors = [];

$data = [
    'id_dokter' => '',
    'nama_dokter' => '',
    'spesialis' => ''
];

// Proses penyimpanan dokter
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['do'] ?? '') === 'simpan') {

    $mode = ($_POST['mode'] ?? '') === 'ubah'
        ? 'ubah' : 'tambah';

    $data = [
        'id_dokter' => strtoupper(trim($_POST['id_dokter'] ?? '')),
        'nama_dokter' => trim($_POST['nama_dokter'] ?? ''),
        'spesialis' => trim($_POST['spesialis'] ?? '')
    ];

    if ($mode === 'ubah' && !dokter_cari($data['id_dokter'])) {
        $errors[] = 'Data dokter tidak ditemukan.';
    }

    if ($mode === 'tambah' && $data['id_dokter'] === '') {
        $errors[] = 'ID dokter wajib diisi.';
    }

    if (strlen($data['id_dokter']) > 10) {
        $errors[] = 'ID dokter maksimal 10 karakter.';
    }

    if ($data['nama_dokter'] === '') {
        $errors[] = 'Nama dokter wajib diisi.';
    } elseif (mb_strlen($data['nama_dokter']) > 100) {
        $errors[] = 'Nama dokter maksimal 100 karakter.';
    }

    if ($data['spesialis'] === '') {
        $errors[] = 'Spesialis wajib diisi.';
    } elseif (mb_strlen($data['spesialis']) > 50) {
        $errors[] = 'Spesialis maksimal 50 karakter.';
    }

    if (!$errors) {
        try {
            if ($mode === 'tambah') {
                dokter_tambah($data);
                flash_set('success', 'Dokter berhasil ditambahkan.');
            } else {
                dokter_ubah($data);
                flash_set('success', 'Data dokter berhasil diperbarui.');
            }

            redirect('dokter');

        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'ID dokter sudah digunakan.';
            } else {
                $errors[] = 'Gagal menyimpan data dokter. Periksa kembali data.';
            }
        }
    }

    $aksi = $mode;
}

// Proses penghapusan dokter
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['do'] ?? '') === 'hapus') {

    $id = trim($_POST['id_dokter'] ?? '');

    try {
        if (!dokter_cari($id)) {
            flash_set('danger', 'Data dokter tidak ditemukan.');
        } else {
            dokter_hapus($id);
            flash_set('success', 'Dokter berhasil dihapus.');
        }
    } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) === 1451) {
            flash_set('danger', 'Dokter tidak dapat dihapus karena masih memiliki riwayat kunjungan.');
        } else {
            flash_set('danger', 'Gagal menghapus data dokter.');
        }
    }

    redirect('dokter');
}

// Form tambah atau ubah
if ($aksi === 'tambah' || $aksi === 'ubah') {

    if ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $info = dokter_cari(trim($_GET['id'] ?? ''));

        if (!$info) {
            flash_set('danger', 'Data dokter tidak ditemukan.');
            redirect('dokter');
        }

        $data = $info;
    }

    require __DIR__ . '/../views/header.php';
    require __DIR__ . '/../views/dokter.php';
    require __DIR__ . '/../views/footer.php';
    return;
}

// Halaman daftar dokter
$cari = trim($_GET['cari'] ?? '');
$spesialis = trim($_GET['spesialis'] ?? '');

$perHal = 5;
$hal = max(1, (int)($_GET['hal'] ?? 1));

$total = dokter_hitung($cari, $spesialis);
$jmlHal = max(1, (int)ceil($total / $perHal));
$hal = min($hal, $jmlHal);

$rows = dokter_daftar($cari, $spesialis, $perHal, ($hal - 1) * $perHal);
$opsiSpesialis = dokter_spesialis_opsi();

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/dokter.php';
require __DIR__ . '/../views/footer.php';