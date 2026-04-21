<?php $pageTitle = 'Enrollments'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3"><?php include __DIR__ . '/_sidebar.php'; ?></div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-card-checklist me-2"></i>Enrollments</h4>

    <!-- Student picker -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form method="GET" action="index.php" class="row g-2 align-items-end">
          <input type="hidden" name="page" value="admin.enrollments">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Select Student</label>
            <select name="student_id" class="form-select" onchange="this.form.submit()">
              <option value="">-- Choose a student --</option>
              <?php foreach ($students as $st): ?>
                <option value="<?= h($st['id']) ?>" <?= $studentId == $st['id'] ? 'selected' : '' ?>>
                  <?= h($st['name']) ?> (<?= h($st['email']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </form>
      </div>
    </div>

    <?php if ($studentId > 0): ?>
    <?php $chosenStudent = array_filter($students, fn($s) => $s['id'] == $studentId);
          $chosenStudent = reset($chosenStudent); ?>
    <div class="card shadow-sm">
      <div class="card-header fw-semibold">
        Semesters for <strong><?= h($chosenStudent['name']) ?></strong>
      </div>
      <div class="card-body">
        <form method="POST" action="index.php?page=admin.enrollments&action=save_enrollments">
          <input type="hidden" name="student_id" value="<?= h($studentId) ?>">
          <div class="row g-2 mb-3">
            <?php foreach ($semesters as $sem): ?>
              <div class="col-md-4">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox"
                         name="semester_ids[]" value="<?= h($sem['id']) ?>"
                         id="sem<?= h($sem['id']) ?>"
                         <?= in_array($sem['id'], $enrolled) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="sem<?= h($sem['id']) ?>">
                    <?= h($sem['label'] . ' ' . $sem['academic_year']) ?>
                    <?php if ($sem['is_active']): ?><span class="badge bg-success ms-1">Active</span><?php endif; ?>
                  </label>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Enrollments</button>
        </form>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>
