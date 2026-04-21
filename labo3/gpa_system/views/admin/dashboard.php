<?php $pageTitle = 'Admin Dashboard'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3">
    <?php include __DIR__ . '/_sidebar.php'; ?>
  </div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 bg-primary text-white shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <i class="bi bi-people-fill fs-2"></i>
            <div>
              <div class="fs-3 fw-bold"><?= h($totalStudents) ?></div>
              <div class="small">Students</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 bg-success text-white shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <i class="bi bi-person-badge-fill fs-2"></i>
            <div>
              <div class="fs-3 fw-bold"><?= h($totalProfessors) ?></div>
              <div class="small">Professors</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 bg-info text-white shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <i class="bi bi-calendar3 fs-2"></i>
            <div>
              <div class="fs-3 fw-bold"><?= h($totalSemesters) ?></div>
              <div class="small">Semesters</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Average GPA per Semester Chart -->
    <?php if (!empty($avgPerSemester)): ?>
    <div class="card shadow-sm">
      <div class="card-header fw-semibold"><i class="bi bi-bar-chart-fill me-2"></i>Average GPA per Semester</div>
      <div class="card-body">
        <canvas id="avgGpaChart" height="100"></canvas>
      </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      const ctx = document.getElementById('avgGpaChart').getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: <?= json_encode(array_map(fn($r) => $r['label'] . ' ' . $r['academic_year'], $avgPerSemester)) ?>,
          datasets: [{
            label: 'Avg GPA',
            data: <?= json_encode(array_column($avgPerSemester, 'avg_gpa')) ?>,
            backgroundColor: 'rgba(13,110,253,0.7)',
            borderRadius: 6,
          }]
        },
        options: {
          scales: { y: { min: 0, max: 4, ticks: { stepSize: 0.5 } } },
          plugins: { legend: { display: false } }
        }
      });
    });
    </script>
    <?php else: ?>
    <div class="alert alert-secondary">No GPA data yet. Add students, enroll them, and have professors enter grades.</div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>
