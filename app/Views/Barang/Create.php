<!-- Include layout header -->
<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Konten Utama -->
<div class="col-lg-10 col-md-9">
  <div class="content-area">
    
    <!-- Page Header -->
    <div class="mb-4">
      <h2 class="fw-bold text-dark mb-1">
        <i class="bi bi-box-seam text-primary"></i> Tambah Barang
      </h2>
      <p class="text-muted mb-0">Isi form di bawah untuk menambahkan barang baru</p>
    </div>

    <!-- Pesan error -->
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="content-card">
      <form action="<?= base_url('barang/store'); ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="row">
          <!-- Nama Barang -->
          <div class="col-md-6 mb-4">
            <label for="nama_barang" class="form-label fw-semibold">
              <i class="bi bi-tag text-primary"></i> Nama Barang
            </label>
            <input type="text" 
                   name="nama_barang" 
                   id="nama_barang"
                   class="form-control form-control-modern" 
                   placeholder="Masukkan nama barang"
                   value="<?= old('nama_barang') ?>"
                   required>
          </div>

          <!-- Kategori -->
          <div class="col-md-6 mb-4">
            <label for="kategori" class="form-label fw-semibold">
              <i class="bi bi-grid text-primary"></i> Kategori
            </label>
            <input type="text" 
                   name="kategori" 
                   id="kategori"
                   class="form-control form-control-modern" 
                   placeholder="Contoh: Elektronik, Fashion, dll"
                   value="<?= old('kategori') ?>"
                   required>
          </div>

          <!-- Stok -->
          <div class="col-md-6 mb-4">
            <label for="stok" class="form-label fw-semibold">
              <i class="bi bi-boxes text-primary"></i> Stok
            </label>
            <input type="number" 
                   name="stok" 
                   id="stok"
                   class="form-control form-control-modern" 
                   placeholder="Jumlah stok"
                   value="<?= old('stok') ?>"
                   min="0"
                   required>
          </div>

          <!-- Harga -->
          <div class="col-md-6 mb-4">
            <label for="harga" class="form-label fw-semibold">
              <i class="bi bi-currency-dollar text-primary"></i> Harga
            </label>
            <input type="number" 
                   name="harga" 
                   id="harga"
                   class="form-control form-control-modern" 
                   placeholder="Harga dalam Rupiah"
                   value="<?= old('harga') ?>"
                   min="0"
                   required>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Data
          </button>
          <a href="<?= base_url('barang'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>

  </div>
</div>

<!-- Include layout footer -->
<?= $this->include('layout/footer') ?>