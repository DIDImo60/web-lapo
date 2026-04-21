<?php $pageTitle = 'Courses'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3"><?php include __DIR__ . '/_sidebar.php'; ?></div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-book me-2"></i>Courses</h4>

    <div class="card shadow-sm mb-4">
      <div class="card-header fw-semibold" id="formTitle">Add Course</div>
      <div class="card-body">
        <form method="POST" action="index.php?page=admin.courses&action=save_course" class="row g-2">
          <input type="hidden" name="id" id="courseId">
          <div class="col-md-4">
            <input type="text" name="name" id="courseName" class="form-control" placeholder="Course name" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="credits" id="courseCredits" class="form-control" placeholder="Credits" min="1" required>
          </div>
          <div class="col-md-3">
            <select name="semester_id" id="courseSem" class="form-select" required>
              <option value="">-- Semester --</option>
              <?php foreach ($semesters as $s): ?>
                <option value="<?= h($s['id']) ?>"><?= h($s['label'] . ' ' . $s['academic_year']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100">Save</button>
          </div>
          <div class="col-md-1">
            <button type="button" class="btn btn-secondary w-100" onclick="resetForm()">✕</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Course</th><th>Credits</th><th>Semester</th><th class="text-end">Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach ($courses as $c): ?>
            <tr>
              <td><?= h($c['name']) ?></td>
              <td><?= h($c['credits']) ?></td>
              <td><?= h($c['sem_label'] . ' ' . $c['academic_year']) ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary"
                  onclick="editCourse(<?= h($c['id']) ?>,'<?= h(addslashes($c['name'])) ?>',<?= h($c['credits']) ?>,<?= h($c['semester_id']) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" action="index.php?page=admin.courses&action=delete_course" class="d-inline"
                      onsubmit="return confirm('Delete this course?')">
                  <input type="hidden" name="id" value="<?= h($c['id']) ?>">
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($courses)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No courses yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
function editCourse(id, name, credits, semId) {
  document.getElementById('courseId').value = id;
  document.getElementById('courseName').value = name;
  document.getElementById('courseCredits').value = credits;
  document.getElementById('courseSem').value = semId;
  document.getElementById('formTitle').textContent = 'Edit Course';
}
function resetForm() {
  document.getElementById('courseId').value = '';
  document.getElementById('courseName').value = '';
  document.getElementById('courseCredits').value = '';
  document.getElementById('courseSem').value = '';
  document.getElementById('formTitle').textContent = 'Add Course';
}
</script>
<?php include __DIR__ . '/../_footer.php'; ?>
