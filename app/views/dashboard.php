<?php
$bulanTampil = date('F Y', strtotime($bulan . '-01'));
$laki = (int)($komposisi['L'] ?? 0);
$perempuan = (int)($komposisi['P'] ?? 0);
?>

<style>
  .hero-dashboard {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: white;
    border-radius: 18px;
    padding: 28px;
  }
  .card-dashboard {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 10px 24px rgba(0,0,0,.05);
  }
  .mini-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 10px 24px rgba(0,0,0,.05);
    min-height: 150px;
  }
  .mini-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #eef4ff;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2563eb;
    font-weight: bold;
  }
  .section-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 0;
  }
  .section-subtitle {
    color: #6b7280;
    font-size: .9rem;
  }
  .badge-kode {
    background: #eef4ff;
    color: #2563eb;
    font-weight: 600;
    border-radius: 10px;
    padding: 6px 10px;
    font-size: .8rem;
  }
  .diagnosa-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 14px;
    border-radius: 12px;
    background: #f8fafc;
    margin-bottom: 10px;
  }
  .diagnosa-nomor {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #eef4ff;
    color: #2563eb;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    margin-right: 10px;
  }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <div class="text-uppercase text-secondary small fw-semibold">Sistem Informasi Klinik</div>
    <h2 class="fw-bold mb-0">Dashboard</h2>
  </div>
  <div class="d-flex align-items-center gap-3">
    <span class="text-success small">● Sistem Aktif</span>
    <span class="badge text-bg-light px-3 py-2"><?= e(tgl_indo(tanggal_acuan())) ?></span>
  </div>
</div>

<div class="hero-dashboard mb-4">
  <div class="row align-items-center">
    <div class="col-md-8">
      <div class="text-uppercase small fw-semibold mb-2">
        <?= strtoupper(e(hari_indo(tanggal_acuan()) . ', ' . tgl_indo_panjang(tanggal_acuan()))) ?>
      </div>
      <h3 class="fw-bold mb-2">Selamat datang di SiKlinik 👋</h3>
      <p class="mb-0">Pantau aktivitas dan informasi klinik dalam satu tempat.</p>
    </div>
    <div class="col-md-4">
      <form method="GET" class="d-flex gap-2 justify-content-md-end mt-3 mt-md-0">
        <input type="hidden" name="page" value="dashboard">
        <input type="month" name="bulan" class="form-control" value="<?= e($bulan) ?>">
        <button type="submit" class="btn btn-light text-primary fw-semibold">Terapkan</button>
      </form>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card mini-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="text-muted">Total Pasien</div>
          <div class="mini-icon">👥</div>
        </div>
        <h2 class="fw-bold"><?= $totalPasien ?></h2>
        <div class="text-muted small">Pasien terdaftar</div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card mini-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="text-muted">Total Dokter</div>
          <div class="mini-icon">🩺</div>
        </div>
        <h2 class="fw-bold"><?= $totalDokter ?></h2>
        <div class="text-muted small">Dokter terdaftar</div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card mini-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="text-muted">Kunjungan Bulan Ini</div>
          <div class="mini-icon">📋</div>
        </div>
        <h2 class="fw-bold"><?= $totalKunjungan ?></h2>
        <div class="text-muted small">Periode <?= e($bulan) ?></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card mini-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="text-muted">Pendapatan Bulan Ini</div>
          <div class="mini-icon">↗</div>
        </div>
        <h4 class="fw-bold"><?= e(rupiah($totalPendapatan)) ?></h4>
        <div class="text-muted small">Total biaya kunjungan</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-7">
    <div class="card card-dashboard h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="section-title">Kinerja Dokter</h5>
            <div class="section-subtitle">Jumlah kunjungan dan pendapatan per dokter</div>
          </div>
          <span class="badge-kode">4c</span>
        </div>

        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Dokter</th>
                <th>Kunjungan</th>
                <th>Pendapatan</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($kinerjaDokter as $row): ?>
                <tr>
                  <td><?= e($row['nama_dokter']) ?></td>
                  <td><?= (int)$row['jumlah_kunjungan'] ?></td>
                  <td><?= e(rupiah($row['total_pendapatan'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card card-dashboard h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="section-title">Komposisi Pasien</h5>
            <div class="section-subtitle">Berdasarkan jenis kelamin</div>
          </div>
          <span class="badge-kode">4f</span>
        </div>

        <div style="max-width: 280px; margin: 0 auto;">
          <canvas id="chartGender"></canvas>
        </div>

        <div class="text-center mt-3 small text-muted">
          <span class="me-3">● Laki-laki: <?= $laki ?></span>
          <span>● Perempuan: <?= $perempuan ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card card-dashboard h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="section-title">5 Diagnosis Terbanyak</h5>
            <div class="section-subtitle">Rekap seluruh data kunjungan</div>
          </div>
          <span class="badge-kode">4g</span>
        </div>

        <?php if (!$diagnosisTerbanyak): ?>
          <p class="text-muted">Belum ada data diagnosis.</p>
        <?php else: ?>
          <?php foreach ($diagnosisTerbanyak as $i => $row): ?>
            <div class="diagnosa-item">
              <div class="d-flex align-items-center">
                <span class="diagnosa-nomor"><?= $i + 1 ?></span>
                <strong><?= e($row['diagnosa']) ?></strong>
              </div>
              <span class="text-muted small"><?= (int)$row['jumlah'] ?> kunjungan</span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card card-dashboard h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="section-title">Rata-rata Biaya per Spesialis</h5>
            <div class="section-subtitle">Nilai rata-rata pemeriksaan</div>
          </div>
          <span class="badge-kode">4h</span>
        </div>

        <?php if (!$rataBiayaSpesialis): ?>
          <p class="text-muted">Belum ada data biaya.</p>
        <?php else: ?>
          <table class="table align-middle">
            <tbody>
              <?php foreach ($rataBiayaSpesialis as $row): ?>
                <tr>
                  <td class="fw-semibold"><?= e($row['spesialis']) ?></td>
                  <td class="text-end"><?= e(rupiah($row['rata_biaya'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxGender = document.getElementById('chartGender');
if (ctxGender) {
  new Chart(ctxGender, {
    type: 'doughnut',
    data: {
      labels: ['Laki-laki', 'Perempuan'],
      datasets: [{
        data: [<?= $laki ?>, <?= $perempuan ?>],
        backgroundColor: ['#2563eb', '#6ee7b7'],
        borderWidth: 0
      }]
    },
    options: {
      cutout: '68%',
      plugins: {
        legend: { display: false }
      }
    }
  });
}
</script>