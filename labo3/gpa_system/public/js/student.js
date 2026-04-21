$(document).ready(function () {

  var isHistory = ($('#historyContent').length > 0);

  if (isHistory) {
    loadHistory();
  } else {
    loadCurrent();
  }

  // ── Current semester dashboard ─────────────────────────────────────────────

  function loadCurrent() {
    $.get('api/gpa.php', { action: 'current' }, function (data) {
      if (data.error) {
        $('#dashboardContent').html(
          '<div class="alert alert-info"><i class="bi bi-info-circle me-1"></i>' + escHtml(data.error) + '</div>'
        );
        return;
      }
      var sem = data.semester;
      var courses = data.courses;
      var gpa = data.gpa;

      var html = '<div class="card shadow-sm">';
      html += '<div class="card-header fw-semibold">'
        + escHtml(sem.label + ' ' + sem.academic_year)
        + ' <span class="badge bg-success ms-2">Active</span></div>';
      html += '<div class="card-body p-0"><table class="table table-hover mb-0">';
      html += '<thead class="table-light"><tr><th>Course</th><th>Credits</th><th>Grade</th><th>Grade Points</th></tr></thead>';
      html += '<tbody>';

      $.each(courses, function (i, c) {
        var gradeDisplay = c.grade !== null ? gradeLabel(c.grade) : '<span class="text-muted">Pending</span>';
        var pointsDisplay = c.grade_points !== null ? c.grade_points : '—';
        html += '<tr><td>' + escHtml(c.name) + '</td>'
          + '<td>' + escHtml(String(c.credits)) + '</td>'
          + '<td>' + gradeDisplay + '</td>'
          + '<td>' + pointsDisplay + '</td></tr>';
      });
      html += '</tbody></table></div>';

      // GPA summary
      if (gpa !== null) {
        var gpaCls = gpaClass(gpa);
        var gpaLabel = gpaInterpretation(gpa);
        html += '<div class="card-footer">'
          + '<div class="alert ' + gpaCls + ' mb-0 d-flex align-items-center gap-3">'
          + '<span class="fs-4 fw-bold">GPA: ' + gpa + '</span>'
          + '<span>' + gpaLabel + '</span>'
          + '</div></div>';
      } else {
        html += '<div class="card-footer text-muted">GPA not yet computed — grades pending.</div>';
      }
      html += '</div>';

      $('#dashboardContent').html(html);
    }, 'json').fail(function () {
      $('#dashboardContent').html('<div class="alert alert-danger">Failed to load grades.</div>');
    });
  }

  // ── History page ───────────────────────────────────────────────────────────

  function loadHistory() {
    $.get('api/gpa.php', { action: 'history' }, function (semesters) {
      if (!semesters.length) {
        $('#historyContent').html('<div class="alert alert-info">No enrollment history found.</div>');
        return;
      }

      // Chart
      var chartLabels = [];
      var chartData   = [];
      semesters.forEach(function (s) {
        if (s.gpa !== null) {
          chartLabels.push(s.label + ' ' + s.academic_year);
          chartData.push(s.gpa);
        }
      });
      if (chartLabels.length > 1) {
        $('#chartCard').show();
        var ctx = document.getElementById('gpaChart').getContext('2d');
        new Chart(ctx, {
          type: 'line',
          data: {
            labels: chartLabels,
            datasets: [{
              label: 'GPA',
              data: chartData,
              borderColor: 'rgb(13,110,253)',
              backgroundColor: 'rgba(13,110,253,0.1)',
              tension: 0.3,
              fill: true,
              pointRadius: 5,
            }]
          },
          options: {
            scales: { y: { min: 0, max: 4, ticks: { stepSize: 0.5 } } },
            plugins: { legend: { display: false } }
          }
        });
      }

      // Semester tables
      var html = '';
      $.each(semesters, function (i, sem) {
        var gpaCls   = sem.gpa !== null ? gpaClass(sem.gpa) : '';
        var gpaText  = sem.gpa !== null ? 'GPA: ' + sem.gpa + ' — ' + gpaInterpretation(sem.gpa) : 'GPA pending';
        html += '<div class="card shadow-sm mb-3">';
        html += '<div class="card-header d-flex justify-content-between align-items-center">';
        html += '<span class="fw-semibold">' + escHtml(sem.label + ' ' + sem.academic_year) + '</span>';
        if (sem.gpa !== null) {
          html += '<span class="badge ' + gpaBadge(sem.gpa) + ' fs-6">GPA ' + sem.gpa + '</span>';
        }
        html += '</div>';
        html += '<div class="card-body p-0"><table class="table table-hover mb-0">';
        html += '<thead class="table-light"><tr><th>Course</th><th>Credits</th><th>Grade</th><th>Points</th></tr></thead><tbody>';
        $.each(sem.courses, function (j, c) {
          var gDisp = c.grade !== null ? gradeLabel(c.grade) : '<span class="text-muted">—</span>';
          html += '<tr><td>' + escHtml(c.name) + '</td><td>' + c.credits + '</td><td>' + gDisp + '</td><td>' + (c.grade_points !== null ? c.grade_points : '—') + '</td></tr>';
        });
        html += '</tbody></table></div>';
        if (sem.gpa !== null) {
          html += '<div class="card-footer"><div class="alert ' + gpaCls + ' mb-0 py-2">' + gpaText + '</div></div>';
        }
        html += '</div>';
      });
      $('#historyContent').html(html);
    }, 'json').fail(function () {
      $('#historyContent').html('<div class="alert alert-danger">Failed to load history.</div>');
    });
  }

  // ── Helpers ────────────────────────────────────────────────────────────────

  function gradeLabel(g) {
    g = parseFloat(g);
    var map = { 4.0: 'A', 3.0: 'B', 2.0: 'C', 1.0: 'D', 0.0: 'F' };
    var letter = map[g] !== undefined ? map[g] : '?';
    return '<strong>' + letter + '</strong> <span class="text-muted">(' + g.toFixed(1) + ')</span>';
  }

  function gpaClass(gpa) {
    gpa = parseFloat(gpa);
    if (gpa >= 3.7) return 'alert-success';
    if (gpa >= 3.0) return 'alert-info';
    if (gpa >= 2.0) return 'alert-warning';
    return 'alert-danger';
  }

  function gpaBadge(gpa) {
    gpa = parseFloat(gpa);
    if (gpa >= 3.7) return 'bg-success';
    if (gpa >= 3.0) return 'bg-info';
    if (gpa >= 2.0) return 'bg-warning text-dark';
    return 'bg-danger';
  }

  function gpaInterpretation(gpa) {
    gpa = parseFloat(gpa);
    if (gpa >= 3.7) return 'Distinction';
    if (gpa >= 3.0) return 'Merit';
    if (gpa >= 2.0) return 'Pass';
    return 'Fail';
  }

  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;')
      .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
});
