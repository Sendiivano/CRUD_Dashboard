<!-- Sidebar -->
<div class="col-lg-2 col-md-3">
  <div class="sidebar">
    <a href="<?= base_url('/'); ?>" class="sidebar-link <?= ($active_menu == 'Dashboard') ? 'active' : ''; ?>">
      <i class="bi bi-house-door-fill"></i>
      <span>Dashboard</span>
    </a>
    <a href="<?= base_url('/konsumen'); ?>" class="sidebar-link <?= ($active_menu == 'Konsumen') ? 'active' : ''; ?>">
      <i class="bi bi-people-fill"></i>
      <span>Data Konsumen</span>
    </a>
    <a href="<?= base_url('/barang'); ?>" class="sidebar-link <?= ($active_menu == 'Barang') ? 'active' : ''; ?>">
      <i class="bi bi-box-seam-fill"></i>
      <span>Data Barang</span>
    </a>
    <a href="<?= base_url('/transaksi'); ?>" class="sidebar-link <?= ($active_menu == 'Transaksi') ? 'active' : ''; ?>">
      <i class="bi bi-cash-coin"></i>
      <span>Data Transaksi</span>
    </a>
  </div>
</div>