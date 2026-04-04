$(document).ready(function () {

  // إضافة صف مادة جديدة
  $('#addCourse').click(function () {
    var row = $('.course-row').first().clone();
    row.find('input').val('');
    row.append(
      '<div class="col-auto">' +
      '<button type="button" class="btn btn-danger remove-row">X</button>' +
      '</div>'
    );
    $('#courses').append(row);
  });

  // حذف صف
  $(document).on('click', '.remove-row', function () {
    if ($('.course-row').length > 1) {
      $(this).closest('.course-row').remove();
    }
  });

  // إرسال عبر AJAX
  $('#gpaForm').submit(function (e) {
    e.preventDefault();

    // التحقق من جانب العميل
    var valid = true;
    $('[name="course[]"]').each(function () {
      if ($(this).val().trim() === '') valid = false;
    });
    $('[name="credits[]"]').each(function () {
      if (isNaN($(this).val()) || parseFloat($(this).val()) <= 0) {
        valid = false;
      }
    });

    if (!valid) {
      $('#result').html(
        '<div class="alert alert-warning">Please enter valid values in all fields.</div>'
      );
      $('#progress').html('');
      return;
    }

    $.ajax({
      url: 'calculate.php',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (response) {
        if (response.success) {
          // تحديد لون الـ alert حسب الـ GPA
          var alertClass = 'alert-info';
          var barColor   = 'bg-info';
          if (response.gpa >= 3.7) {
            alertClass = 'alert-success';
            barColor   = 'bg-success';
          } else if (response.gpa >= 3.0) {
            alertClass = 'alert-info';
            barColor   = 'bg-info';
          } else if (response.gpa >= 2.0) {
            alertClass = 'alert-warning';
            barColor   = 'bg-warning';
          } else {
            alertClass = 'alert-danger';
            barColor   = 'bg-danger';
          }

          $('#result').html(
            '<div class="alert ' + alertClass + '">' +
            response.message + '</div>' +
            response.tableHtml
          );

          // Progress bar (0–4 scale)
          var pct = ((response.gpa / 4) * 100).toFixed(1);
          $('#progress').html(
            '<div class="progress" style="height:24px;">' +
            '<div class="progress-bar ' + barColor + '" role="progressbar" ' +
            'style="width:' + pct + '%" aria-valuenow="' + response.gpa + '" ' +
            'aria-valuemin="0" aria-valuemax="4">' +
            response.gpa.toFixed(2) + ' / 4.0' +
            '</div></div>'
          );
        } else {
          $('#result').html(
            '<div class="alert alert-danger">' + response.message + '</div>'
          );
          $('#progress').html('');
        }
      },
      error: function () {
        $('#result').html(
          '<div class="alert alert-danger">Server error occurred.</div>'
        );
        $('#progress').html('');
      }
    });
  });
});
