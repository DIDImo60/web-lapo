<?php $pageTitle = 'GPA History'; $extraJs = 'public/js/student.js'; include __DIR__ . '/../_header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>GPA History</h4>
  <div class="d-flex gap-2">
    <a href="api/gpa.php?action=export" class="btn btn-outline-success btn-sm">
      <i class="bi bi-download me-1"></i>Export CSV
    </a>
    <a href="index.php?page=student.dashboard" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-award me-1"></i>Current Semester
    </a>
  </div>
</div>

<!-- GPA Line Chart -->
<div class="card shadow-sm mb-4" id="chartCard" style="display:none">
  <div class="card-header fw-semibold"><i class="bi bi-graph-up me-2"></i>GPA Trend</div>
  <div class="card-body"><canvas id="gpaChart" height="80"></canvas></div>
</div>

<div id="historyContent">
  <div class="text-center py-5 text-muted">
    <div class="spinner-border text-primary mb-2" role="status"></div>
    <p>Loading history…</p>
  </div>
</div>

<?php include __DIR__ . '/../_footer.php'; ?>
