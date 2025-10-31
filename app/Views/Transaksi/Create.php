<!-- Include layout header -->
<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Konten Utama -->
<div class="col-lg-10 col-md-9">
  <div class="content-area">
    
    <!-- Page Header -->
    <div class="mb-4">
      <h2 class="fw-bold text-dark mb-1">
        <i class="bi bi-receipt text-primary"></i> Tambah Transaksi
      </h2>
      <p class="text-muted mb-0">Isi form di bawah untuk menambahkan transaksi baru</p>
    </div>

    <!-- Form Card -->
    <div class="content-card">
      <form action="<?= base_url('transaksi/store'); ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="row">
          <!-- Konsumen -->
          <div class="col-md-6 mb-4">
            <label for="id_konsumen" class="form-label fw-semibold">
              <i class="bi bi-person text-primary"></i> Konsumen
            </label>
            <select name="id_konsumen" 
                    id="id_konsumen" 
                    class="form-select form-control-modern" 
                    required>
              <option value="">-- Pilih Konsumen --</option>
              <?php foreach ($konsumens as $k): ?>
                <option value="<?= $k['id']; ?>"><?= $k['nama']; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Barang -->
          <div class="col-md-6 mb-4">
            <label for="id_barang" class="form-label fw-semibold">
              <i class="bi bi-box-seam text-primary"></i> Barang
            </label>
            <select name="id_barang" 
                    id="id_barang" 
                    class="form-select form-control-modern" 
                    required>
              <option value="">-- Pilih Barang --</option>
              <?php foreach ($barangs as $b): ?>
                <option value="<?= $b['id']; ?>" data-harga="<?= $b['harga']; ?>">
                  <?= $b['nama_barang']; ?> (Rp <?= number_format($b['harga'], 0, ',', '.'); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Jumlah -->
          <div class="col-md-6 mb-4">
            <label for="jumlah" class="form-label fw-semibold">
              <i class="bi bi-hash text-primary"></i> Jumlah
            </label>
            <input type="number" 
                   name="jumlah" 
                   id="jumlah"
                   class="form-control form-control-modern" 
                   placeholder="Masukkan jumlah"
                   min="1"
                   required>
          </div>

          <!-- Total Harga -->
          <div class="col-md-6 mb-4">
            <label for="total_harga" class="form-label fw-semibold">
              <i class="bi bi-currency-dollar text-primary"></i> Total Harga
            </label>
            <input type="number" 
                   name="total_harga" 
                   id="total_harga"
                   class="form-control form-control-modern" 
                   placeholder="Auto calculate"
                   readonly>
            <small class="text-muted">
              <i class="bi bi-info-circle"></i> Total dihitung otomatis
            </small>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Transaksi
          </button>
          <a href="<?= base_url('transaksi'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>

  </div>
</div>

<!-- Include layout footer -->
<?= $this->include('layout/footer') ?>

<script>
  const selectBarang = document.getElementById('id_barang');
  const inputJumlah = document.getElementById('jumlah');
  const inputTotal = document.getElementById('total_harga');

  function hitungTotal() {
    const harga = selectBarang.options[selectBarang.selectedIndex]?.getAttribute('data-harga') || 0;
    const jumlah = inputJumlah.value || 0;
    inputTotal.value = harga * jumlah;
  }

  selectBarang.addEventListener('change', hitungTotal);
  inputJumlah.addEventListener('input', hitungTotal);
</script>