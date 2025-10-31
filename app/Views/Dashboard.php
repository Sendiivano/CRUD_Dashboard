<?php 
// Data untuk header
$title = 'Dashboard';
$active_menu = 'dashboard';
?>

<?= view('layout/header'); ?>
<?= view('layout/sidebar'); ?>

<!-- Konten Utama -->
<div class="col-lg-10 col-md-9">
  <div class="content-area">
    <!-- Welcome Banner -->
    <div class="mb-4">
      <h2 class="fw-bold text-dark">Selamat Datang! 👋</h2>
      <p class="text-muted">Berikut rincian data anda hari ini.</p>
    </div>

    <!-- Stats Cards Row -->
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="stats-card">
          <div class="stats-icon purple">
            <i class="bi bi-people"></i>
          </div>
          <h3>Total Konsumen</h3>
          <p class="number"><?= $totalKonsumen; ?></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="stats-card">
          <div class="stats-icon pink">
            <i class="bi bi-box-seam"></i>
          </div>
          <h3>Total Barang</h3>
          <p class="number"><?= $totalBarang; ?></p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="stats-card">
          <div class="stats-icon blue">
            <i class="bi bi-receipt"></i>
          </div>
          <h3>Total Transaksi</h3>
          <p class="number"><?= $totalTransaksi; ?></p>
        </div>
      </div>
    </div>

  </div>
</div>

<?= view('layout/footer'); ?>