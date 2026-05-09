<?php
// index.php - Dashboard / Student List (READ)
require_once 'config.php';
session_start();
$pageTitle = 'Dashboard - Student Management System';
$flashMsg  = $_SESSION['flash_message'] ?? '';
$flashType = $_SESSION['flash_type']    ?? '';
unset($_SESSION['flash_message'], $_SESSION['flash_type']);

$totalStudents = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS t FROM students"))['t'];
$result        = mysqli_query($conn,"SELECT * FROM students ORDER BY created_at DESC");
$deptRes       = mysqli_query($conn,"SELECT department,COUNT(*) AS cnt FROM students GROUP BY department ORDER BY cnt DESC");
$departments   = [];
while($d = mysqli_fetch_assoc($deptRes)) $departments[] = $d;
include 'includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
    <p>Manage and view all student records in one place.</p>
  </div>
</div>
<div class="container">
  <div class="row g-3 stats-row mb-4">
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon purple"><i class="bi bi-people-fill"></i></div>
        <div><div class="stat-label">Total Students</div><div class="stat-value"><?= $totalStudents ?></div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-building"></i></div>
        <div><div class="stat-label">Departments</div><div class="stat-value"><?= count($departments) ?></div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon orange"><i class="bi bi-calendar-check"></i></div>
        <?php $td = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM students WHERE DATE(created_at)=CURDATE()")); ?>
        <div><div class="stat-label">Added Today</div><div class="stat-value"><?= $td['c'] ?></div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="bi bi-bar-chart-fill"></i></div>
        <div><div class="stat-label">Top Department</div>
          <div class="stat-value" style="font-size:1rem;line-height:1.3;"><?= $departments ? htmlspecialchars($departments[0]['department']) : '-' ?></div>
        </div>
      </div>
    </div>
  </div>
  <?php if($flashMsg): ?>
  <div class="alert-custom <?= $flashType==='success'?'success':'error' ?> mb-4">
    <i class="bi <?= $flashType==='success'?'bi-check-circle-fill':'bi-exclamation-circle-fill' ?>"></i>
    <?= htmlspecialchars($flashMsg) ?>
  </div>
  <?php endif; ?>
  <div class="section-card mb-4">
    <div class="section-card-header">
      <h5><i class="bi bi-table text-primary-custom"></i> All Students</h5>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="search-wrap">
          <i class="bi bi-search"></i>
          <input type="text" id="searchInput" class="form-control" placeholder="Search students..."/>
        </div>
        <a href="add_student.php" class="btn-primary-custom"><i class="bi bi-plus-lg"></i> Add Student</a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table students-table" id="studentsTable">
        <thead>
          <tr><th style="width:52px;">#</th><th>Student Name</th><th>Email Address</th><th>Department</th><th style="width:140px;">Actions</th></tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result)>0): $sn=1; while($row=mysqli_fetch_assoc($result)): ?>
          <tr class="student-row">
            <td><span class="sn-badge"><?= $sn++ ?></span></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span style="width:32px;height:32px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:inline-flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;"><?= strtoupper(substr($row['name'],0,2)) ?></span>
                <?= htmlspecialchars($row['name']) ?>
              </div>
            </td>
            <td class="text-muted" style="font-size:.875rem;"><?= htmlspecialchars($row['email']) ?></td>
            <td><span class="badge-dept"><?= htmlspecialchars($row['department']) ?></span></td>
            <td>
              <div class="d-flex gap-1">
                <a href="edit_student.php?id=<?= (int)$row['id'] ?>" class="btn-action btn-edit"><i class="bi bi-pencil-fill"></i><span>Edit</span></a>
                <button type="button" class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal"
                  data-student-id="<?= (int)$row['id'] ?>" data-student-name="<?= htmlspecialchars($row['name'],ENT_QUOTES) ?>">
                  <i class="bi bi-trash3-fill"></i><span>Delete</span>
                </button>
              </div>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="5" class="p-0">
            <div class="empty-state">
              <div class="empty-icon"><i class="bi bi-person-x"></i></div>
              <h5>No Students Found</h5><p>Add the first student record.</p>
              <a href="add_student.php" class="btn-primary-custom"><i class="bi bi-plus-circle"></i> Add First Student</a>
            </div>
          </td></tr>
          <?php endif; ?>
          <tr id="noSearchResult" style="display:none;"><td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-search me-2"></i>No students match your search.</td></tr>
        </tbody>
      </table>
    </div>
    <div class="px-3 py-2 border-top" style="font-size:.8rem;color:var(--text-muted);background:#fafafe;">Showing <?= mysqli_num_rows($result) ?> of <?= $totalStudents ?> students</div>
  </div>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body text-center px-4 pt-2 pb-3">
        <div class="delete-icon-wrap"><i class="bi bi-trash3-fill"></i></div>
        <h6 class="fw-bold mb-1">Delete Student?</h6>
        <p class="text-muted mb-0" style="font-size:.875rem;">You are about to delete <strong id="deleteStudentName"></strong>. This cannot be undone.</p>
      </div>
      <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2">
        <button type="button" class="btn-secondary-custom" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Cancel</button>
        <a href="#" id="deleteConfirmBtn" class="btn-action btn-delete" style="padding:.55rem 1.1rem;"><i class="bi bi-trash3-fill"></i> Delete</a>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>