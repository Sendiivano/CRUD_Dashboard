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
          <i class="bi bi-cash-coin text-primary"></i> Data Transaksi
        </h2>
        <p class="text-muted mb-0">Kelola data transaksi Anda</p>
      </div>
      <a href="<?= base_url('transaksi/create'); ?>" class="btn btn-primary btn-add">
        <i class="bi bi-plus-circle"></i> Tambah Transaksi
      </a>
    </div>

    <!-- Content Card -->
    <div class="content-card">
      
      <!-- Search & Filter Bar -->
      <div class="row mb-3">
        <div class="col-md-6">
          <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari transaksi...">
          </div>
        </div>
        <div class="col-md-6 text-end">
          <span class="badge bg-light text-dark fs-6">
            <i class="bi bi-receipt"></i> Total: <strong><?= count($transaksis); ?></strong> transaksi
          </span>
        </div>
      </div>

      <!-- Tabel data transaksi -->
      <div class="table-responsive">
        <table class="table table-hover align-middle" id="transaksiTable">
          <thead class="table-header">
            <tr>
              <th style="width: 50px;">No</th>
              <th>Konsumen</th>
              <th>Barang</th>
              <th style="width: 100px;">Jumlah</th>
              <th>Total Harga</th>
              <th>Tanggal</th>
              <th style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($transaksis)): ?>
            <tr>
              <td colspan="7" class="text-center py-4">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada data transaksi</p>
              </td>
            </tr>
          <?php else: ?>
            <?php $no = 1; foreach($transaksis as $t): ?>
            <tr>
              <td><span class="badge bg-light text-dark"><?= $no++; ?></span></td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="bi bi-person-circle fs-5 text-primary me-2"></i>
                  <span class="fw-semibold"><?= $t['nama_konsumen']; ?></span>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="bi bi-box-seam fs-5 text-info me-2"></i>
                  <span><?= $t['nama_barang']; ?></span>
                </div>
              </td>
              <td>
                <span class="badge bg-primary"><?= $t['jumlah']; ?> pcs</span>
              </td>
              <td class="fw-bold text-success">Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
              <td>
                <i class="bi bi-calendar3 text-muted"></i> 
                <?= date('d M Y', strtotime($t['tanggal_transaksi'])); ?>
              </td>
              <td>
                <div class="btn-group" role="group">
                  <a href="<?= base_url('transaksi/edit/' . $t['id']); ?>" 
                     class="btn btn-sm btn-warning" 
                     title="Edit">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="<?= base_url('transaksi/delete/' . $t['id']); ?>" 
                     class="btn btn-sm btn-danger"
                     title="Hapus"
                     onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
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
  const tableRows = document.querySelectorAll('#transaksiTable tbody tr');
  
  tableRows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(searchValue) ? '' : 'none';
  });
});
</script>