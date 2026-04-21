<?php $pageTitle = 'Students'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3"><?php include __DIR__ . '/_sidebar.php'; ?></div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-people me-2"></i>Students</h4>

    <div class="card shadow-sm mb-4">
      <div class="card-header fw-semibold" id="formTitle">Add Student</div>
      <div class="card-body">
        <form method="POST" action="index.php?page=admin.students&action=save_student" class="row g-2">
          <input type="hidden" name="id" id="stuId">
          <div class="col-md-3">
            <input type="text" name="name" id="stuName" class="form-control" placeholder="Full name" required>
          </div>
          <div class="col-md-4">
            <input type="email" name="email" id="stuEmail" class="form-control" placeholder="Email" required>
          </div>
          <div class="col-md-3">
            <input type="password" name="password" id="stuPass" class="form-control" placeholder="Password">
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100">Save</button>
          </div>
        </form>
        <small class="text-muted">Leave password blank when editing to keep current password.</small>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Name</th><th>Email</th><th>Created</th><th class="text-end">Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach ($students as $st): ?>
            <tr>
              <td><?= h($st['name']) ?></td>
              <td><?= h($st['email']) ?></td>
              <td><?= h(date('d/m/Y', strtotime($st['created_at']))) ?></td>
              <td class="text-end">
                <a href="index.php?page=admin.enrollments&student_id=<?= h($st['id']) ?>"
                   class="btn btn-sm btn-outline-info" title="Manage Enrollments">
                  <i class="bi bi-card-checklist"></i>
                </a>
                <button class="btn btn-sm btn-outline-primary"
                  onclick="editStu(<?= h($st['id']) ?>,'<?= h(addslashes($st['name'])) ?>','<?= h($st['email']) ?>')">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" action="index.php?page=admin.students&action=delete_student" class="d-inline"
                      onsubmit="return confirm('Delete student and ALL their grades/GPA records?')">
                  <input type="hidden" name="id" value="<?= h($st['id']) ?>">
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($students)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No students yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
function editStu(id, name, email) {
  document.getElementById('stuId').value = id;
  document.getElementById('stuName').value = name;
  document.getElementById('stuEmail').value = email;
  document.getElementById('stuPass').value = '';
  document.getElementById('formTitle').textContent = 'Edit Student';
}
</script>
<?php include __DIR__ . '/../_footer.php'; ?>
