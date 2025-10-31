<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'CI4 Dashboard'; ?></title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-custom navbar-dark">
    <div class="container-fluid">
      <a href="/" class="navbar-brand">
        <i class="bi bi-speedometer2"></i> CRUD Dashboard
      </a>
      <div class="d-flex align-items-center">
        <span class="text-white me-3"><i class="bi bi-person-circle"></i> Sendi Ivanov</span>
      </div>
    </div>
  </nav>

  <div class="container-fluid p-0">
    <div class="row g-0">