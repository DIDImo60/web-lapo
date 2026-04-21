<?php $cur = $_GET['page'] ?? ''; ?>
<div class="list-group mb-4">
  <?php $links = [
    'admin.dashboard'   => ['bi-speedometer2',   'Dashboard'],
    'admin.semesters'   => ['bi-calendar3',       'Semesters'],
    'admin.courses'     => ['bi-book',            'Courses'],
    'admin.professors'  => ['bi-person-badge',    'Professors'],
    'admin.assignments' => ['bi-link-45deg',      'Assignments'],
    'admin.students'    => ['bi-people',          'Students'],
    'admin.enrollments' => ['bi-card-checklist',  'Enrollments'],
  ]; foreach ($links as $p => [$icon, $label]): ?>
  <a href="index.php?page=<?= $p ?>"
     class="list-group-item list-group-item-action <?= $cur === $p ? 'active' : '' ?>">
    <i class="bi <?= $icon ?> me-2"></i><?= $label ?>
  </a>
  <?php endforeach; ?>
</div>
