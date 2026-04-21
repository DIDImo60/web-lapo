<?php $pageTitle = 'Assignments'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3"><?php include __DIR__ . '/_sidebar.php'; ?></div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-link-45deg me-2"></i>Professor Assignments</h4>

    <div class="card shadow-sm mb-4">
      <div class="card-header fw-semibold">Assign Professor to Course</div>
      <div class="card-body">
        <form method="POST" action="index.php?page=admin.assignments&action=save_assignment" class="row g-2">
          <div class="col-md-3">
            <select name="professor_id" class="form-select" required>
              <option value="">-- Professor --</option>
              <?php foreach ($professors as $p): ?>
                <option value="<?= h($p['id']) ?>"><?= h($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <select name="course_id" class="form-select" required>
              <option value="">-- Course --</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?= h($c['id']) ?>"><?= h($c['name'] . ' (' . $c['sem_label'] . ' ' . $c['academic_year'] . ')') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <select name="semester_id" class="form-select" required>
              <option value="">-- Semester --</option>
              <?php foreach ($semesters as $s): ?>
                <option value="<?= h($s['id']) ?>"><?= h($s['label'] . ' ' . $s['academic_year']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100">Assign</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Professor</th><th>Course</th><th>Credits</th><th>Semester</th><th class="text-end">Remove</th></tr>
          </thead>
          <tbody>
          <?php foreach ($assignments as $a): ?>
            <tr>
              <td><?= h($a['professor_name']) ?></td>
              <td><?= h($a['course_name']) ?></td>
              <td><?= h($a['credits']) ?></td>
              <td><?= h($a['sem_label'] . ' ' . $a['academic_year']) ?></td>
              <td class="text-end">
                <form method="POST" action="index.php?page=admin.assignments&action=delete_assignment"
                      onsubmit="return confirm('Remove this assignment?')" class="d-inline">
                  <input type="hidden" name="id" value="<?= h($a['id']) ?>">
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($assignments)): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">No assignments yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>
