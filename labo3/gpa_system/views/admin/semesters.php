<?php $pageTitle = 'Semesters'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3"><?php include __DIR__ . '/_sidebar.php'; ?></div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-calendar3 me-2"></i>Semesters</h4>

    <!-- Add / Edit Form -->
    <div class="card shadow-sm mb-4">
      <div class="card-header fw-semibold" id="formTitle">Add Semester</div>
      <div class="card-body">
        <form method="POST" action="index.php?page=admin.semesters&action=save_semester" class="row g-2">
          <input type="hidden" name="id" id="semId">
          <div class="col-md-4">
            <input type="text" name="label" id="semLabel" class="form-control" placeholder="Label e.g. S1" required>
          </div>
          <div class="col-md-4">
            <input type="text" name="academic_year" id="semYear" class="form-control" placeholder="Year e.g. 2024/2025" required>
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100">Save</button>
          </div>
          <div class="col-md-2">
            <button type="button" class="btn btn-secondary w-100" onclick="resetForm()">Clear</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Label</th><th>Academic Year</th><th>Status</th><th class="text-end">Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach ($semesters as $sem): ?>
            <tr>
              <td><?= h($sem['label']) ?></td>
              <td><?= h($sem['academic_year']) ?></td>
              <td>
                <?php if ($sem['is_active']): ?>
                  <span class="badge bg-success">Active</span>
                <?php else: ?>
                  <form method="POST" action="index.php?page=admin.semesters&action=toggle_semester" class="d-inline">
                    <input type="hidden" name="id" value="<?= h($sem['id']) ?>">
                    <button class="btn btn-sm btn-outline-secondary">Set Active</button>
                  </form>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary"
                  onclick="editSem(<?= h($sem['id']) ?>,'<?= h($sem['label']) ?>','<?= h($sem['academic_year']) ?>')">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" action="index.php?page=admin.semesters&action=delete_semester" class="d-inline"
                      onsubmit="return confirm('Delete this semester?')">
                  <input type="hidden" name="id" value="<?= h($sem['id']) ?>">
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($semesters)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No semesters yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
function editSem(id, label, year) {
  document.getElementById('semId').value = id;
  document.getElementById('semLabel').value = label;
  document.getElementById('semYear').value = year;
  document.getElementById('formTitle').textContent = 'Edit Semester';
}
function resetForm() {
  document.getElementById('semId').value = '';
  document.getElementById('semLabel').value = '';
  document.getElementById('semYear').value = '';
  document.getElementById('formTitle').textContent = 'Add Semester';
}
</script>
<?php include __DIR__ . '/../_footer.php'; ?>
