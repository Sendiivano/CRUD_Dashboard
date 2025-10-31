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
          <i class="bi bi-people-fill text-primary"></i> Data Konsumen
        </h2>
        <p class="text-muted mb-0">Kelola data konsumen Anda</p>
      </div>
      <a href="<?= base_url('konsumen/create'); ?>" class="btn btn-primary btn-add">
        <i class="bi bi-plus-circle"></i> Tambah Konsumen
      </a>
    </div>
    <?php
      // Capture flashdata for SweetAlert and inline alerts
      $flashSuccess = session()->getFlashdata('success');
      $flashError   = session()->getFlashdata('error');
    ?>

    <!-- Alert -->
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
            <input type="text" id="searchInput" class="form-control" placeholder="Cari konsumen...">
          </div>
        </div>
        <div class="col-md-6 text-end">
          <span class="badge bg-light text-dark fs-6">
            <i class="bi bi-people"></i> Total: <strong><?= count($konsumens); ?></strong> konsumen
          </span>
        </div>
      </div>

      <!-- Tabel data konsumen -->
      <div class="table-responsive">
        <table class="table table-hover align-middle" id="konsumenTable">
          <thead class="table-header">
            <tr>
              <th style="width: 60px;">ID</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No HP</th>
              <th>Email</th>
              <th>Tanggal Daftar</th>
              <th style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($konsumens)): ?>
            <tr>
              <td colspan="7" class="text-center py-4">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada data konsumen</p>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($konsumens as $k): ?>
            <tr>
              <td><span class="badge bg-light text-dark">#<?= $k['id'] ?></span></td>
              <td class="fw-semibold"><?= $k['nama'] ?></td>
              <td><?= $k['alamat'] ?></td>
              <td><i class="bi bi-telephone text-primary"></i> <?= $k['no_hp'] ?></td>
              <td><i class="bi bi-envelope text-primary"></i> <?= $k['email'] ?></td>
              <td><?= date('d M Y', strtotime($k['tanggal_daftar'])) ?></td>
              <td>
                <div class="btn-group" role="group">
                  <a href="<?= base_url('konsumen/edit/' . $k['id']); ?>" 
                     class="btn btn-sm btn-warning" 
                     title="Edit">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="<?= base_url('konsumen/delete/' . $k['id']); ?>" 
                     class="btn btn-sm btn-danger"
                     title="Hapus"
                     onclick="return confirm('Yakin ingin menghapus data konsumen: <?= $k['nama'] ?>?')">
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
  const tableRows = document.querySelectorAll('#konsumenTable tbody tr');
  
  tableRows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(searchValue) ? '' : 'none';
  });
});
</script>
<script>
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