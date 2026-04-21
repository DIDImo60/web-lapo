$(document).ready(function () {

  // Step 1: semester selected → load courses
  $('#semesterSelect').change(function () {
    var semId = $(this).val();
    $('#courseSelect').prop('disabled', true).html('<option value="">-- Loading... --</option>');
    $('#gradeTable').hide();
    $('#saveBtn').prop('disabled', true);
    $('#feedback').html('');

    if (!semId) return;

    $.get('api/grades.php', { action: 'courses', semester_id: semId }, function (data) {
      var opts = '<option value="">-- Select course --</option>';
      $.each(data, function (i, c) {
        opts += '<option value="' + c.id + '">' + escHtml(c.name) + ' (' + c.credits + ' cr)</option>';
      });
      $('#courseSelect').html(opts).prop('disabled', false);
    }, 'json').fail(function () {
      $('#courseSelect').html('<option value="">-- Error loading --</option>');
    });
  });

  // Step 2: course selected → load students
  $('#courseSelect').change(function () {
    var semId    = $('#semesterSelect').val();
    var courseId = $(this).val();
    $('#gradeTable').hide();
    $('#saveBtn').prop('disabled', true);
    $('#feedback').html('');

    if (!courseId) return;

    $.get('api/grades.php',
      { action: 'students', semester_id: semId, course_id: courseId },
      function (students) {
        if (students.error) {
          $('#feedback').html('<div class="alert alert-danger">' + escHtml(students.error) + '</div>');
          return;
        }
        if (students.length === 0) {
          $('#feedback').html('<div class="alert alert-warning">No students enrolled in this semester.</div>');
          return;
        }
        var html = '<tbody>';
        $.each(students, function (i, s) {
          html += '<tr>'
            + '<td>' + escHtml(s.name) + '</td>'
            + '<td><span class="text-muted">' + escHtml(String(s.id)) + '</span></td>'
            + '<td><select class="form-select form-select-sm grade-input" '
            + 'data-student="' + s.id + '">'
            + buildOptions(s.grade)
            + '</select></td>'
            + '</tr>';
        });
        html += '</tbody>';
        $('#gradeTable').find('tbody').replaceWith(html);
        $('#gradeTable').show();
        $('#saveBtn').prop('disabled', false);
      }, 'json'
    ).fail(function () {
      $('#feedback').html('<div class="alert alert-danger">Failed to load students.</div>');
    });
  });

  // Step 3: save grades
  $('#saveBtn').click(function () {
    var semId    = $('#semesterSelect').val();
    var courseId = $('#courseSelect').val();
    var grades   = [];
    $('.grade-input').each(function () {
      grades.push({ student_id: $(this).data('student'), grade: $(this).val() });
    });

    $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving…');
    var btn = this;

    $.post('api/grades.php',
      { action: 'save', semester_id: semId, course_id: courseId, grades: grades },
      function (res) {
        var cls = res.success ? 'alert-success' : 'alert-danger';
        var msg = res.success
          ? '<i class="bi bi-check-circle me-1"></i>' + res.saved + ' grade(s) saved successfully.'
          : '<i class="bi bi-exclamation-triangle me-1"></i>' + escHtml(res.error || 'Error');
        $('#feedback').html('<div class="alert ' + cls + ' alert-dismissible fade show">' + msg +
          '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
        $(btn).prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Grades');
      }, 'json'
    ).fail(function () {
      $('#feedback').html('<div class="alert alert-danger">Server error. Please try again.</div>');
      $(btn).prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Grades');
    });
  });

  // ── Helpers ────────────────────────────────────────────────────────────────

  function buildOptions(selected) {
    var opts = [['', '-- Grade --'], ['4.0', 'A (4.0)'], ['3.0', 'B (3.0)'],
                ['2.0', 'C (2.0)'], ['1.0', 'D (1.0)'], ['0.0', 'F (0.0)']];
    return opts.map(function (o) {
      var sel = (selected !== null && selected !== undefined && String(parseFloat(selected)) === String(parseFloat(o[0]))) ? ' selected' : '';
      return '<option value="' + o[0] + '"' + sel + '>' + o[1] + '</option>';
    }).join('');
  }

  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
});
