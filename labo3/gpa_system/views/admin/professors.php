<?php $pageTitle = 'Professors'; include __DIR__ . '/../_header.php'; ?>
<div class="row">
  <div class="col-md-3"><?php include __DIR__ . '/_sidebar.php'; ?></div>
  <div class="col-md-9">
    <h4 class="fw-bold mb-4"><i class="bi bi-person-badge me-2"></i>Professors</h4>

    <div class="card shadow-sm mb-4">
      <div class="card-header fw-semibold" id="formTitle">Add Professor</div>
      <div class="card-body">
        <form method="POST" action="index.php?page=admin.professors&action=save_professor" class="row g-2">
          <input type="hidden" name="id" id="profId">
          <div class="col-md-3">
            <input type="text" name="name" id="profName" class="form-control" placeholder="Full name" required>
          </div>
          <div class="col-md-4">
            <input type="email" name="email" id="profEmail" class="form-control" placeholder="Email" required>
          </div>
          <div class="col-md-3">
            <input type="password" name="password" id="profPass" class="form-control" placeholder="Password">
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
          <?php foreach ($professors as $p): ?>
            <tr>
              <td><?= h($p['name']) ?></td>
              <td><?= h($p['email']) ?></td>
              <td><?= h(date('d/m/Y', strtotime($p['created_at']))) ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-primary"
                  onclick="editProf(<?= h($p['id']) ?>,'<?= h(addslashes($p['name'])) ?>','<?= h($p['email']) ?>')">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" action="index.php?page=admin.professors&action=delete_professor" class="d-inline"
                      onsubmit="return confirm('Delete this professor?')">
                  <input type="hidden" name="id" value="<?= h($p['id']) ?>">
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($professors)): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">No professors yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
function editProf(id, name, email) {
  document.getElementById('profId').value = id;
  document.getElementById('profName').value = name;
  document.getElementById('profEmail').value = email;
  document.getElementById('profPass').value = '';
  document.getElementById('formTitle').textContent = 'Edit Professor';
}
</script>
<?php include __DIR__ . '/../_footer.php'; ?>
