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

// PROSES TAMBAH DAN UBAH
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['do'] ?? '') === 'simpan') {

    $mode = $_POST['mode'] ?? 'tambah';

    $data = [
        'id_dokter' => trim($_POST['id_dokter'] ?? ''),
        'nama_dokter' => trim($_POST['nama_dokter'] ?? ''),
        'spesialis' => trim($_POST['spesialis'] ?? '')
    ];

    if ($data['id_dokter'] === '') {
        $errors[] = 'ID dokter wajib diisi.';
    }

    if ($data['nama_dokter'] === '') {
        $errors[] = 'Nama dokter wajib diisi.';
    }

    if ($data['spesialis'] === '') {
        $errors[] = 'Spesialis wajib diisi.';
    }

    if (strlen($data['id_dokter']) > 10) {
        $errors[] = 'ID dokter maksimal 10 karakter.';
    }

    if (mb_strlen($data['nama_dokter']) > 100) {
        $errors[] = 'Nama dokter maksimal 100 karakter.';
    }

    if (mb_strlen($data['spesialis']) > 50) {
        $errors[] = 'Spesialis maksimal 50 karakter.';
    }

    if (!$errors) {
        try {
            if ($mode === 'ubah') {
                dokter_ubah($data);
                flash_set('success', 'Data dokter berhasil diperbarui.');
            } else {
                dokter_tambah($data);
                flash_set('success', 'Dokter berhasil ditambahkan.');
            }

            redirect('dokter');

        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'ID dokter sudah digunakan.';
            } else {
                $errors[] = 'Gagal menyimpan data dokter.';
            }
        }
    }

    $aksi = $mode;
}

// PROSES HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['do'] ?? '') === 'hapus') {

    $id = trim($_POST['id_dokter'] ?? '');

    try {
        dokter_hapus($id);
        flash_set('success', 'Data dokter berhasil dihapus.');

    } catch (PDOException $e) {
        if ((int)($e->errorInfo[1] ?? 0) === 1451) {
            flash_set(
                'danger',
                'Dokter tidak dapat dihapus karena sudah memiliki riwayat kunjungan.'
            );
        } else {
            flash_set('danger', 'Gagal menghapus data dokter.');
        }
    }

    redirect('dokter');
}

// FORM TAMBAH / UBAH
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

// DAFTAR DOKTER + FILTER
$cari = trim($_GET['cari'] ?? '');
$spesialis = trim($_GET['spesialis'] ?? '');

$opsiSpesialis = dokter_spesialis_semua();

$total = dokter_hitung($cari, $spesialis);
$rows = dokter_daftar($cari, $spesialis);

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/dokter.php';
require __DIR__ . '/../views/footer.php';