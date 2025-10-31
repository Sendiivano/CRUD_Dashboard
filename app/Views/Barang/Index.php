<!-- Include layout header -->
<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Konten Utama -->
<div class="col-lg-10 col-md-9">
  <div class="content-area">
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold text-dark mb-1">
          <i class="bi bi-box-seam-fill text-primary"></i> Data Barang
        </h2>
        <p class="text-muted mb-0">Kelola data barang Anda</p>
      </div>
      <a href="<?= base_url('barang/create'); ?>" class="btn btn-primary btn-add">
        <i class="bi bi-plus-circle"></i> Tambah Barang
      </a>
    </div>

    <!-- Alert -->
    <?php
      // Capture flashdata once so we can both show inline alerts and pass to JS for SweetAlert
      $flashSuccess = session()->getFlashdata('success');
      $flashError   = session()->getFlashdata('error');
    ?>

    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= $flashSuccess ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= $flashError ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Content Card -->
    <div class="content-card">
      
      <!-- Search & Filter Bar -->
      <div class="row mb-3">
        <div class="col-md-6">
          <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari barang...">
          </div>
        </div>
        <div class="col-md-6 text-end">
          <span class="badge bg-light text-dark fs-6">
            <i class="bi bi-box-seam"></i> Total: <strong><?= count($barangs); ?></strong> barang
          </span>
        </div>
      </div>

      <!-- Tabel data barang -->
      <div class="table-responsive">
        <table class="table table-hover align-middle" id="barangTable">
          <thead class="table-header">
            <tr>
              <th style="width: 60px;">ID</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th>Stok</th>
              <th>Harga</th>
              <th style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($barangs)): ?>
            <tr>
              <td colspan="6" class="text-center py-4">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada data barang</p>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($barangs as $b): ?>
            <tr>
              <td><span class="badge bg-light text-dark">#<?= $b['id'] ?></span></td>
              <td class="fw-semibold"><?= $b['nama_barang'] ?></td>
              <td><span class="badge bg-info"><?= $b['kategori'] ?></span></td>
              <td>
                <?php if ($b['stok'] < 10): ?>
                  <span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> <?= $b['stok'] ?></span>
                <?php else: ?>
                  <span class="badge bg-success"><?= $b['stok'] ?></span>
                <?php endif; ?>
              </td>
              <td class="fw-bold text-success">Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
              <td>
                <div class="btn-group" role="group">
                  <a href="<?= base_url('barang/edit/' . $b['id']); ?>" 
                     class="btn btn-sm btn-warning" 
                     title="Edit">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="<?= base_url('barang/delete/' . $b['id']); ?>" 
                     class="btn btn-sm btn-danger"
                     title="Hapus"
                     onclick="return confirm('Yakin ingin menghapus barang: <?= $b['nama_barang'] ?>?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>

  </div>
</div>

<!-- Include layout footer -->
<?= $this->include('layout/footer') ?>

<script>
// Simple search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase();
  const tableRows = document.querySelectorAll('#barangTable tbody tr');
  
  tableRows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(searchValue) ? '' : 'none';
  });
});
</script>
<script>
// Show SweetAlert2 popup for flash messages (if present)
document.addEventListener('DOMContentLoaded', function () {
  const flashSuccess = <?= json_encode($flashSuccess ?? null) ?>;
  const flashError = <?= json_encode($flashError ?? null) ?>;

  if (flashSuccess) {
    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: flashSuccess,
      timer: 3000,
      showConfirmButton: false,
      timerProgressBar: true
    });
  }

  if (flashError) {
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: flashError,
      showConfirmButton: true
    });
  }
});
</script>