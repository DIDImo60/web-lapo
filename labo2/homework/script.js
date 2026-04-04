$(document).ready(function () {

  var lastFormData = null; // نحفظ بيانات الفورم للـ CSV export

  // ── إضافة صف ───────────────────────────────────────────────
  $('#addCourse').click(function () {
    var row = $('.course-row').first().clone();
    row.find('input').val('');
    row.append(
      '<div class="col-auto">' +
      '<button type="button" class="btn btn-danger btn-sm remove-row">✕</button>' +
      '</div>'
    );
    $('#courses').append(row);
  });

  // ── حذف صف ─────────────────────────────────────────────────
  $(document).on('click', '.remove-row', function () {
    if ($('.course-row').length > 1) {
      $(this).closest('.course-row').remove();
    }
  });

  // ── إرسال الفورم ────────────────────────────────────────────
  $('#gpaForm').submit(function (e) {
    e.preventDefault();

    // جمع أسماء المواد للتحقق من التكرار
    var names      = [];
    var totalCr    = 0;
    var valid      = true;
    var dupFound   = '';

    $('[name="course[]"]').each(function () {
      var n = $(this).val().trim().toLowerCase();
      if (n === '') { valid = false; return; }
      if (names.includes(n)) { dupFound = $(this).val().trim(); valid = false; return; }
      names.push(n);
    });

    $('[name="credits[]"]').each(function () {
      var v = parseFloat($(this).val());
      if (isNaN(v) || v <= 0) { valid = false; return; }
      totalCr += v;
    });

    if (!valid) {
      var msg = dupFound
        ? 'Duplicate course name detected: <strong>' + dupFound + '</strong>'
        : 'Please fill in all fields correctly.';
      $('#result').html('<div class="alert alert-warning">' + msg + '</div>');
      $('#progress').html('');
      return;
    }

    if (totalCr > 30) {
      $('#result').html(
        '<div class="alert alert-danger">Total credits cannot exceed 30 (current: ' + totalCr + ').</div>'
      );
      return;
    }

    lastFormData = $(this).serialize(); // حفظ للـ CSV

    $.ajax({
      url: 'calculate.php',
      type: 'POST',
      data: lastFormData + '&student_name=' + encodeURIComponent($('#studentName').val())
                         + '&semester=' + encodeURIComponent($('#semester').val()),
      dataType: 'json',
      success: function (response) {
        if (response.success) {
          var alertClass = 'alert-danger';
          var barColor   = 'bg-danger';
          if      (response.gpa >= 3.7) { alertClass = 'alert-success'; barColor = 'bg-success'; }
          else if (response.gpa >= 3.0) { alertClass = 'alert-info';    barColor = 'bg-info'; }
          else if (response.gpa >= 2.0) { alertClass = 'alert-warning'; barColor = 'bg-warning'; }

          $('#result').html(
            '<div class="alert ' + alertClass + ' d-flex justify-content-between align-items-center">' +
            '<span>' + response.message + '</span>' +
            '</div>' +
            response.tableHtml
          );

          // Progress bar (0–4 scale)
          var pct = ((response.gpa / 4) * 100).toFixed(1);
          $('#progress').html(
            '<small class="text-muted">GPA Scale: 0 ─────────────────── 4</small>' +
            '<div class="progress mt-1" style="height:28px; border-radius:14px;">' +
            '<div class="progress-bar ' + barColor + '" role="progressbar" ' +
            'style="width:' + pct + '%; font-weight:600;" ' +
            'aria-valuenow="' + response.gpa + '" aria-valuemin="0" aria-valuemax="4">' +
            response.gpa.toFixed(2) + ' / 4.0' +
            '</div></div>'
          );

          // إظهار زر CSV
          $('#exportCSV').show();

          // عرض في التاريخ
          if (response.saved) {
            loadHistory();
            $('#saveModalBody').html(
              'Result saved for <strong>' + response.student + '</strong>' +
              ' — Semester: ' + response.semester +
              ' — GPA: <strong>' + response.gpa.toFixed(2) + '</strong>'
            );
            $('#saveModal').modal('show');
          }

        } else {
          $('#result').html('<div class="alert alert-danger">' + response.message + '</div>');
          $('#progress').html('');
          $('#exportCSV').hide();
        }
      },
      error: function () {
        $('#result').html('<div class="alert alert-danger">Server error occurred.</div>');
      }
    });
  });

  // ── تصدير CSV ───────────────────────────────────────────────
  $('#exportCSV').click(function () {
    if (!lastFormData) return;
    var form = $('<form>', { method: 'POST', action: 'export.php' });
    // نحوّل الـ serialized string إلى hidden inputs
    $.each(lastFormData.split('&'), function (_, pair) {
      var kv = pair.split('=');
      form.append($('<input>', {
        type: 'hidden',
        name: decodeURIComponent(kv[0]),
        value: decodeURIComponent((kv[1] || '').replace(/\+/g, ' '))
      }));
    });
    $('body').append(form);
    form.submit();
    form.remove();
  });

  // ── تحميل التاريخ من الخادم ─────────────────────────────────
  function loadHistory() {
    $.get('history.php', function (data) {
      if (data && data.length > 0) {
        $('#history-section').show();
        var html = '<div class="list-group">';
        $.each(data, function (_, r) {
          var badgeClass = r.gpa >= 3.7 ? 'success' :
                           r.gpa >= 3.0 ? 'info'    :
                           r.gpa >= 2.0 ? 'warning' : 'danger';
          html += '<div class="list-group-item d-flex justify-content-between">' +
                  '<span><strong>' + r.student_name + '</strong> — ' + r.semester + '</span>' +
                  '<span class="badge badge-' + badgeClass + ' badge-pill">' +
                  parseFloat(r.gpa).toFixed(2) + '</span>' +
                  '</div>';
        });
        html += '</div>';
        $('#history-list').html(html);
      }
    }, 'json');
  }

  loadHistory();
});
