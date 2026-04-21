<?php $pageTitle = 'Grade Entry'; $extraJs = 'public/js/professor.js'; include __DIR__ . '/../_header.php'; ?>
<h4 class="fw-bold mb-4"><i class="bi bi-pencil-square me-2"></i>Grade Entry</h4>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold">Semester</label>
        <select id="semesterSelect" class="form-select">
          <option value="">-- Select semester --</option>
          <?php foreach ($semesters as $s): ?>
            <option value="<?= h($s['id']) ?>"><?= h($s['label'] . ' ' . $s['academic_year']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold">Course</label>
        <select id="courseSelect" class="form-select" disabled>
          <option value="">-- Select course --</option>
        </select>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <button id="saveBtn" class="btn btn-success w-100" disabled>
          <i class="bi bi-save me-1"></i>Save Grades
        </button>
      </div>
    </div>
  </div>
</div>

<div id="feedback"></div>

<div class="card shadow-sm" id="gradeTable" style="display:none">
  <div class="card-header fw-semibold"><i class="bi bi-people me-2"></i>Students</div>
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>Student</th><th>ID</th><th style="width:160px">Grade</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<?php if (empty($semesters)): ?>
<div class="alert alert-info mt-3">
  <i class="bi bi-info-circle me-1"></i>You have no semester assignments yet. Contact the administrator.
</div>
<?php endif; ?>

<?php include __DIR__ . '/../_footer.php'; ?>
