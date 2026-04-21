<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle ?? 'GPA System') ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-3">
  <a class="navbar-brand fw-bold" href="index.php?page=<?= h($_SESSION['role'] ?? 'login') ?>.dashboard">
    <i class="bi bi-mortarboard-fill me-2"></i>GPA System
  </a>
  <div class="ms-auto d-flex align-items-center gap-3">
    <span class="text-white"><i class="bi bi-person-circle me-1"></i><?= h($_SESSION['name'] ?? '') ?></span>
    <span class="badge bg-light text-primary text-uppercase"><?= h($_SESSION['role'] ?? '') ?></span>
    <a href="index.php?page=logout" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<?php if ($flash = getFlash()): ?>
<div class="container mt-3">
  <div class="alert alert-<?= h($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= h($flash['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
<?php endif; ?>

<div class="container my-4">
