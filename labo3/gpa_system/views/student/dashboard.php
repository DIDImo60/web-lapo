<?php $pageTitle = 'My Grades'; $extraJs = 'public/js/student.js'; include __DIR__ . '/../_header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold mb-0"><i class="bi bi-award me-2"></i>Current Semester Grades</h4>
  <a href="index.php?page=student.history" class="btn btn-outline-primary btn-sm">
    <i class="bi bi-clock-history me-1"></i>GPA History
  </a>
</div>

<div id="dashboardContent">
  <div class="text-center py-5 text-muted">
    <div class="spinner-border text-primary mb-2" role="status"></div>
    <p>Loading grades…</p>
  </div>
</div>

<?php include __DIR__ . '/../_footer.php'; ?>
