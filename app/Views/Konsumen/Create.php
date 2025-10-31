<!-- Include layout header -->
<?= $this->include('layout/header') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Konten Utama -->
<div class="col-lg-10 col-md-9">
  <div class="content-area">
    
    <!-- Page Header -->
    <div class="mb-4">
      <h2 class="fw-bold text-dark mb-1">
        <i class="bi bi-person-plus-fill text-primary"></i> Tambah Konsumen
      </h2>
      <p class="text-muted mb-0">Isi form di bawah untuk menambahkan konsumen baru</p>
    </div>

    <!-- Pesan error / sukses -->
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="content-card">
      <form action="<?= base_url('konsumen/store'); ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="row">
          <!-- Nama -->
          <div class="col-md-6 mb-4">
            <label for="nama" class="form-label fw-semibold">
              <i class="bi bi-person text-primary"></i> Nama Lengkap
            </label>
            <input type="text" 
                   name="nama" 
                   id="nama"
                   class="form-control form-control-modern" 
                   placeholder="Masukkan nama lengkap"
                   value="<?= old('nama') ?>"
                   required>
          </div>

          <!-- Email -->
          <div class="col-md-6 mb-4">
            <label for="email" class="form-label fw-semibold">
              <i class="bi bi-envelope text-primary"></i> Email
            </label>
            <input type="email" 
                   name="email" 
                   id="email"
                   class="form-control form-control-modern" 
                   placeholder="example@email.com"
                   value="<?= old('email') ?>"
                   required>
          </div>

          <!-- No HP -->
          <div class="col-md-6 mb-4">
            <label for="no_hp" class="form-label fw-semibold">
              <i class="bi bi-telephone text-primary"></i> No Handphone
            </label>
            <input type="text" 
                   name="no_hp" 
                   id="no_hp"
                   class="form-control form-control-modern" 
                   placeholder="08xxxxxxxxxx"
                   value="<?= old('no_hp') ?>"
                   required>
          </div>

          <!-- Alamat -->
          <div class="col-md-6 mb-4">
            <label for="alamat" class="form-label fw-semibold">
              <i class="bi bi-geo-alt text-primary"></i> Alamat
            </label>
            <textarea name="alamat" 
                      id="alamat"
                      class="form-control form-control-modern" 
                      rows="3"
                      placeholder="Masukkan alamat lengkap"
                      required><?= old('alamat') ?></textarea>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 mt-3">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Data
          </button>
          <a href="<?= base_url('konsumen'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </form>
    </div>

  </div>
</div>

<!-- Include layout footer -->
<?= $this->include('layout/footer') ?>