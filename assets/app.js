// app.js - Student Management System
document.addEventListener('DOMContentLoaded', function () {

  // Auto-dismiss alerts after 4 seconds
  document.querySelectorAll('.alert-custom').forEach(function (a) {
    setTimeout(function () {
      a.style.transition = 'opacity .5s ease, transform .5s ease';
      a.style.opacity = '0'; a.style.transform = 'translateY(-10px)';
      setTimeout(function () { a.remove(); }, 500);
    }, 4000);
  });

  // Live table search
  var si = document.getElementById('searchInput');
  if (si) {
    si.addEventListener('input', function () {
      var q = this.value.toLowerCase().trim(), vis = 0;
      document.querySelectorAll('#studentsTable tbody tr.student-row').forEach(function (r) {
        var m = r.textContent.toLowerCase().includes(q);
        r.style.display = m ? '' : 'none';
        if (m) vis++;
      });
      var nr = document.getElementById('noSearchResult');
      if (nr) nr.style.display = vis === 0 ? '' : 'none';
    });
  }

  // Delete modal
  var dm = document.getElementById('deleteModal');
  if (dm) {
    dm.addEventListener('show.bs.modal', function (e) {
      var b = e.relatedTarget;
      document.getElementById('deleteStudentName').textContent = b.getAttribute('data-student-name');
      document.getElementById('deleteConfirmBtn').href = 'delete_student.php?id=' + b.getAttribute('data-student-id');
    });
  }

  // Form validation
  document.querySelectorAll('.needs-validation').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
      f.classList.add('was-validated');
    });
  });
});