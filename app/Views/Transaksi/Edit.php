<!-- Include layout header -->
<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Konten Utama -->
<div class="col-lg-10 col-md-9">
  <div class="content-area">
    
    <!-- Page Header -->
    <div class="mb-4">
      <h2 class="fw-bold text-dark mb-1">
        <i class="bi bi-pencil-square text-warning"></i> Edit Transaksi
      </h2>
      <p class="text-muted mb-0">Perbarui informasi transaksi</p>
    </div>

    <!-- Form Card -->
    <div class="content-card">
      <form action="<?= base_url('transaksi/update/' . $transaksi['id']); ?>" method="post">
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
              <?php foreach ($konsumens as $k): ?>
                <option value="<?= $k['id']; ?>" <?= $k['id'] == $transaksi['id_konsumen'] ? 'selected' : ''; ?>>
                  <?= $k['nama']; ?>
                </option>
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
              <?php foreach ($barangs as $b): ?>
                <option value="<?= $b['id']; ?>" 
                        data-harga="<?= $b['harga']; ?>"
                        <?= $b['id'] == $transaksi['id_barang'] ? 'selected' : ''; ?>>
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
                   value="<?= $transaksi['jumlah']; ?>"
                   min="1"
                   required>
          </div>

          <!-- Total Harga -->
          <div class="col-md-6 mb-4">
            <label for="total_harga_display" class="form-label fw-semibold">
              <i class="bi bi-currency-dollar text-primary"></i> Total Harga
            </label>
            <!-- Hidden raw value sent to the server (keeps numeric precision) -->
            <input type="hidden"
                   name="total_harga"
                   id="total_harga"
                   value="<?= $transaksi['total_harga']; ?>">

            <!-- Read-only display field formatted in IDR for the user -->
            <input type="text"
                   id="total_harga_display"
                   class="form-control form-control-modern"
                   value="Rp <?= number_format((float)$transaksi['total_harga'], 0, ',', '.'); ?>"
                   readonly>

            <small class="text-muted">
              <i class="bi bi-info-circle"></i> Total dihitung otomatis
            </small>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="btn btn-warning text-white">
            <i class="bi bi-save"></i> Simpan Perubahan
          </button>
          <a href="<?= base_url('transaksi'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const selectBarang = document.getElementById('id_barang');
  const inputJumlah = document.getElementById('jumlah');
  const inputTotal = document.getElementById('total_harga'); // hidden raw value
  const inputTotalDisplay = document.getElementById('total_harga_display'); // formatted text

  if (!selectBarang || !inputJumlah || !inputTotal) return;

  function hitungTotal() {
    const hargaRaw = selectBarang.options[selectBarang.selectedIndex]?.getAttribute('data-harga') || '0';
    // Ensure we parse as number (remove thousand separators if any)
    const harga = parseFloat(String(hargaRaw).replace(/[^0-9.-]+/g, '')) || 0;
    const jumlah = parseFloat(inputJumlah.value) || 0;
    const total = harga * jumlah;

    // Set raw numeric value (no formatting) so server receives a clean number
    inputTotal.value = total;

    // Format for IDR display (no decimals) - show thousands separator
    function formatIDR(n) {
      // Round to integer rupiah value
      const rounded = Math.round(n);
      return 'Rp ' + rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    if (inputTotalDisplay) {
      inputTotalDisplay.value = formatIDR(total);
    }
  }

  // Jalankan kalkulasi saat halaman pertama kali dibuka
  hitungTotal();

  selectBarang.addEventListener('change', hitungTotal);
  inputJumlah.addEventListener('input', hitungTotal);
});
</script>

<!-- Include layout footer -->
<?= $this->include('layout/footer') ?>