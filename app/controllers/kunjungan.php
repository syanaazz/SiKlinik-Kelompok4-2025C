<?php
require_once __DIR__ . '/../models/kunjungan_model.php';

$judul   = 'Kunjungan';
$halaman = 'kunjungan';
$aksi    = $_GET['aksi'] ?? 'daftar';       // daftar | tambah | ubah | cetak
$errors  = [];
$info    = null;                            // data lengkap kunjungan (mode ubah)
$data    = [
    'id_kunjungan'  => '',
    'id_pasien'     => trim($_GET['id_pasien'] ?? ''),
    'id_dokter'     => '',
    'tgl_kunjungan' => tanggal_acuan(),
    'diagnosa'      => '',
    'biaya'         => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'simpan') {
    $mode = ($_POST['mode'] ?? '') === 'ubah' ? 'ubah' : 'tambah';
    $data = [
        'id_kunjungan'  => trim($_POST['id_kunjungan'] ?? ''),
        'id_pasien'     => trim($_POST['id_pasien'] ?? ''),
        'id_dokter'     => trim($_POST['id_dokter'] ?? ''),
        'tgl_kunjungan' => trim($_POST['tgl_kunjungan'] ?? ''),
        'diagnosa'      => trim($_POST['diagnosa'] ?? ''),
        'biaya'         => trim($_POST['biaya'] ?? ''),
    ];

    if ($mode === 'ubah') {
        $info = kunjungan_cari((int)$data['id_kunjungan']);
        if (!$info) {
            flash_set('danger', 'Data kunjungan tidak ditemukan.');
            redirect('kunjungan');
        }
        $data['id_pasien'] = $info['id_pasien'];     // pasien tidak boleh diganti
    }

    // validasi sisi server
    if ($data['id_pasien'] === '') $errors[] = 'Pasien wajib dipilih.';
    if ($data['id_dokter'] === '') $errors[] = 'Dokter wajib dipilih.';
    if ($data['diagnosa'] === '')  $errors[] = 'Diagnosa wajib diisi.';
    if (mb_strlen($data['diagnosa']) > 150) $errors[] = 'Diagnosa maksimal 150 karakter.';

    $tgl = DateTime::createFromFormat('Y-m-d', $data['tgl_kunjungan']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['tgl_kunjungan']) {
        $errors[] = 'Tanggal kunjungan wajib diisi dengan format yang benar.';
    } elseif ($data['tgl_kunjungan'] > tanggal_acuan()) {
        $errors[] = 'Tanggal kunjungan tidak boleh melewati tanggal acuan (' . tgl_indo(tanggal_acuan()) . ').';
    }

    if (!ctype_digit($data['biaya']) || (int)$data['biaya'] <= 0) {
        $errors[] = 'Biaya harus berupa angka lebih dari 0.';
    } elseif (strlen($data['biaya']) > 9) {
        $errors[] = 'Biaya terlalu besar (maksimal Rp999.999.999).';
    }

    if (!$errors) {
        try {
            if ($mode === 'tambah') {
                $baru = kunjungan_tambah($data);
                flash_set('success', 'Kunjungan No. ' . $baru . ' berhasil dicatat. Klik Cetak untuk bukti kunjungan.');
            } else {
                $berubah = kunjungan_ubah($data, $info);
                flash_set($berubah ? 'success' : 'info',
                          $berubah ? 'Kunjungan berhasil dikoreksi dan dicatat di log.' : 'Tidak ada perubahan data.');
            }
            redirect('kunjungan');
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1452) {      // pelanggaran foreign key
                $errors[] = 'Pasien atau dokter yang dipilih tidak ditemukan.';
            } else {
                $errors[] = 'Gagal menyimpan data. Silakan coba lagi.';
            }
        }
    }
    $aksi = $mode;    // tampilkan form lagi beserta pesan galat
}

// ----- CETAK BUKTI -----
if ($aksi === 'cetak') {
    $info = kunjungan_cari((int)($_GET['id'] ?? 0));
    if (!$info) {
        flash_set('danger', 'Data kunjungan tidak ditemukan.');
        redirect('kunjungan');
    }
    require __DIR__ . '/../views/kunjungan_cetak.php';     // halaman mandiri, tanpa sidebar
    return;
}

// ----- FORM TAMBAH / UBAH -----
if ($aksi === 'tambah' || $aksi === 'ubah') {
    if ($aksi === 'ubah') {
        if (!$info) {                                       // GET pertama kali
            $info = kunjungan_cari((int)($_GET['id'] ?? 0));
            if (!$info) {
                flash_set('danger', 'Data kunjungan tidak ditemukan.');
                redirect('kunjungan');
            }
            $data = [
                'id_kunjungan'  => $info['id_kunjungan'],
                'id_pasien'     => $info['id_pasien'],
                'id_dokter'     => $info['id_dokter'],
                'tgl_kunjungan' => $info['tgl_kunjungan'],
                'diagnosa'      => (string)$info['diagnosa'],
                'biaya'         => (string)(int)$info['biaya'],
            ];
        }
        $logs = kunjungan_log((int)$info['id_kunjungan']);
    }
    $daftarPasien = kunjungan_pasien_semua();
    $daftarDokter = kunjungan_dokter_semua();

    require __DIR__ . '/../views/header.php';
    require __DIR__ . '/../views/kunjungan_form.php';
    require __DIR__ . '/../views/footer.php';
    return;
}

// ----- DAFTAR -----
$cari   = trim($_GET['cari'] ?? '');
$bulan  = trim($_GET['bulan'] ?? '');
$perHal = 10;
$hal    = max(1, (int)($_GET['hal'] ?? 1));

$total  = kunjungan_hitung($cari, $bulan);
$jmlHal = max(1, (int)ceil($total / $perHal));
$hal    = min($hal, $jmlHal);
$rows   = kunjungan_daftar($cari, $bulan, $perHal, ($hal - 1) * $perHal);

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/kunjungan_daftar.php';
require __DIR__ . '/../views/footer.php';