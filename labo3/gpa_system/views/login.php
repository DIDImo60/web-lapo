<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — GPA System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">

<?php if ($flash = getFlash()): ?>
<div class="position-fixed top-0 start-0 end-0 p-3" style="z-index:9999">
  <div class="alert alert-<?= h($flash['type']) ?> alert-dismissible fade show shadow" role="alert">
    <?= h($flash['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
<?php endif; ?>

<div class="card shadow-lg" style="width:380px">
  <div class="card-body p-5">
    <div class="text-center mb-4">
      <i class="bi bi-mortarboard-fill text-primary" style="font-size:3rem"></i>
      <h4 class="mt-2 fw-bold">Academic GPA System</h4>
      <p class="text-muted small">Sign in to continue</p>
    </div>
    <form method="POST" action="index.php?page=login">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Sign In</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
