<?php
require_once __DIR__ . '/../models/pasien_model.php';

$judul  = 'Pasien';
$aksi   = $_GET['aksi'] ?? 'daftar';      // daftar | tambah | ubah | detail
$errors = [];
$data   = ['id_pasien' => '', 'nama' => '', 'tgl_lahir' => '', 'jenis_kelamin' => '', 'alamat' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = $_POST['do'] ?? '';

    // ----- SIMPAN (tambah / ubah) -----
    if ($do === 'simpan') {
        $mode = ($_POST['mode'] ?? '') === 'ubah' ? 'ubah' : 'tambah';
        $data = [
            'id_pasien'     => trim($_POST['id_pasien'] ?? ''),
            'nama'          => trim($_POST['nama'] ?? ''),
            'tgl_lahir'     => trim($_POST['tgl_lahir'] ?? ''),
            'jenis_kelamin' => trim($_POST['jenis_kelamin'] ?? ''),
            'alamat'        => trim($_POST['alamat'] ?? ''),
        ];

        // validasi sisi server
        if ($data['nama'] === '')                         $errors[] = 'Nama pasien wajib diisi.';
        if (mb_strlen($data['nama']) > 100)               $errors[] = 'Nama pasien maksimal 100 karakter.';
        if (!in_array($data['jenis_kelamin'], ['L', 'P'], true)) $errors[] = 'Jenis kelamin wajib dipilih.';
        if (mb_strlen($data['alamat']) > 200)             $errors[] = 'Alamat maksimal 200 karakter.';

        $tgl = DateTime::createFromFormat('Y-m-d', $data['tgl_lahir']);
        if (!$tgl || $tgl->format('Y-m-d') !== $data['tgl_lahir']) {
            $errors[] = 'Tanggal lahir wajib diisi dengan format yang benar.';
        } elseif ($data['tgl_lahir'] > tanggal_acuan()) {
            $errors[] = 'Tanggal lahir tidak boleh melewati tanggal acuan.';
        }

        if (!$errors) {
            try {
                if ($mode === 'tambah') {
                    $data['id_pasien'] = pasien_id_baru();
                    pasien_tambah($data);
                    flash_set('success', 'Pasien ' . $data['nama'] . ' berhasil ditambahkan dengan ID ' . $data['id_pasien'] . '.');
                } else {
                    pasien_ubah($data);
                    flash_set('success', 'Data pasien berhasil diubah.');
                }
                redirect('pasien');
            } catch (PDOException $e) {
                $errors[] = 'Gagal menyimpan data. Silakan coba lagi.';
            }
        }
        $aksi = $mode;   // tampilkan form lagi beserta pesan galat
    }

    // ----- HAPUS -----
    if ($do === 'hapus') {
        $id = trim($_POST['id_pasien'] ?? '');
        try {
            pasien_hapus($id);
            flash_set('success', 'Pasien berhasil dihapus.');
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1451) {   // pelanggaran foreign key
                flash_set('danger', 'Pasien ini tidak dapat dihapus karena memiliki riwayat kunjungan.');
            } else {
                flash_set('danger', 'Gagal menghapus data pasien.');
            }
        }
        redirect('pasien');
    }
}

$halaman = 'pasien';

// ----- FORM TAMBAH / UBAH -----
if ($aksi === 'tambah' || $aksi === 'ubah') {
    if ($aksi === 'ubah' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $data = pasien_cari($_GET['id'] ?? '');
        if (!$data) {
            flash_set('danger', 'Data pasien tidak ditemukan.');
            redirect('pasien');
        }
    }
    require __DIR__ . '/../views/header.php';
    require __DIR__ . '/../views/pasien_form.php';
    require __DIR__ . '/../views/footer.php';
    return;
}

// ----- PROFIL PASIEN (Soal 4b, 4j) -----
if ($aksi === 'detail') {
    $id = $_GET['id'] ?? '';
    $p  = pasien_profil($id);
    if (!$p) {
        flash_set('danger', 'Data pasien tidak ditemukan.');
        redirect('pasien');
    }
    $riwayat = pasien_riwayat($id);                         // Soal 4b
    $tahun   = (int)substr(tanggal_acuan(), 0, 4);
    $ring    = pasien_ringkasan_tahun($id, $tahun);         // Soal 4j
    $rutin   = (int)$ring['jumlah_kunjungan'] > 3;

    require __DIR__ . '/../views/header.php';
    require __DIR__ . '/../views/pasien_detail.php';
    require __DIR__ . '/../views/footer.php';
    return;
}

// ----- DAFTAR (Soal 4d) -----
$cari   = trim($_GET['cari'] ?? '');
$filter = ($_GET['filter'] ?? '') === 'lansia' ? 'lansia' : '';
$perHal = 10;
$hal    = max(1, (int)($_GET['hal'] ?? 1));

$total  = pasien_hitung($cari, $filter);
$jmlHal = max(1, (int)ceil($total / $perHal));
$hal    = min($hal, $jmlHal);
$rows   = pasien_daftar($cari, $filter, $perHal, ($hal - 1) * $perHal);

require __DIR__ . '/../views/header.php';
require __DIR__ . '/../views/pasien_daftar.php';
require __DIR__ . '/../views/footer.php';