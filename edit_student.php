<?php
// edit_student.php - Edit Student (UPDATE)
require_once 'config.php';
session_start();
$pageTitle='Edit Student - Student Management System';
$id=isset($_GET['id'])?(int)$_GET['id']:0;
if($id<=0){$_SESSION['flash_message']='Invalid student ID.';$_SESSION['flash_type']='error';header('Location: index.php');exit;}

$fs=mysqli_prepare($conn,"SELECT * FROM students WHERE id=?");
mysqli_stmt_bind_param($fs,'i',$id);mysqli_stmt_execute($fs);
$student=mysqli_fetch_assoc(mysqli_stmt_get_result($fs));mysqli_stmt_close($fs);
if(!$student){$_SESSION['flash_message']='Student not found.';$_SESSION['flash_type']='error';header('Location: index.php');exit;}

$name=$student['name'];$email=$student['email'];$department=$student['department'];
$nameErr=$emailErr=$deptErr=$dbError='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim(htmlspecialchars($_POST['name']??''));
  $email=trim(htmlspecialchars($_POST['email']??''));
  $department=trim(htmlspecialchars($_POST['department']??''));
  $valid=true;
  if(empty($name)){$nameErr='Student name is required.';$valid=false;}
  elseif(strlen($name)<3){$nameErr='Name must be at least 3 characters.';$valid=false;}
  if(empty($email)){$emailErr='Email address is required.';$valid=false;}
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$emailErr='Enter a valid email address.';$valid=false;}
  if(empty($department)){$deptErr='Please select a department.';$valid=false;}
  if($valid){
    $c=mysqli_prepare($conn,"SELECT id FROM students WHERE email=? AND id!=?");
    mysqli_stmt_bind_param($c,'si',$email,$id);mysqli_stmt_execute($c);mysqli_stmt_store_result($c);
    if(mysqli_stmt_num_rows($c)>0){$emailErr='Email already used by another student.';$valid=false;}
    mysqli_stmt_close($c);
  }
  if($valid){
    $u=mysqli_prepare($conn,"UPDATE students SET name=?,email=?,department=? WHERE id=?");
    mysqli_stmt_bind_param($u,'sssi',$name,$email,$department,$id);
    if(mysqli_stmt_execute($u)){
      $_SESSION['flash_message']="Student \"$name\" updated successfully!";
      $_SESSION['flash_type']='success';header('Location: index.php');exit;
    }else{$dbError='Database error. Please try again.';}
    mysqli_stmt_close($u);
  }
}
$deptOptions=['Computer Science','Software Engineering','Information Technology','Cybersecurity','Data Science','Artificial Intelligence','Electrical Engineering','Mechanical Engineering'];
include 'includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1><i class="bi bi-pencil-square me-2"></i>Edit Student Record</h1>
    <p>Update the details for <strong><?= htmlspecialchars($student['name']) ?></strong>.</p>
  </div>
</div>
<div class="container">
  <div class="breadcrumb-custom">
    <a href="index.php"><i class="bi bi-house-door me-1"></i>Dashboard</a>
    <span><i class="bi bi-chevron-right" style="font-size:.75rem;"></i></span><span>Edit Student</span>
  </div>
  <?php if($dbError): ?><div class="alert-custom error mb-4"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($dbError) ?></div><?php endif; ?>
  <div class="form-card mb-4">
    <div class="form-card-header">
      <h4><i class="bi bi-person-gear text-primary-custom"></i> Update Information <span style="font-size:.8rem;font-weight:500;color:var(--text-muted);margin-left:.5rem;">ID #<?= $id ?></span></h4>
      <p>Fields marked with <span style="color:var(--danger);">*</span> are required.</p>
    </div>
    <div class="form-card-body">
      <form method="POST" action="edit_student.php?id=<?= $id ?>" class="needs-validation" novalidate>
        <div class="mb-4">
          <label for="name" class="form-label">Student Name <span style="color:var(--danger);">*</span></label>
          <div class="input-group-icon">
            <i class="bi bi-person field-icon"></i>
            <input type="text" id="name" name="name" class="form-control <?= $nameErr?'is-invalid':'' ?>"
              value="<?= htmlspecialchars($name) ?>" maxlength="100" required/>
          </div>
          <?php if($nameErr): ?><div class="text-danger" style="font-size:.82rem;margin-top:.3rem;"><?= $nameErr ?></div><?php endif; ?>
        </div>
        <div class="mb-4">
          <label for="email" class="form-label">Email Address <span style="color:var(--danger);">*</span></label>
          <div class="input-group-icon">
            <i class="bi bi-envelope field-icon"></i>
            <input type="email" id="email" name="email" class="form-control <?= $emailErr?'is-invalid':'' ?>"
              value="<?= htmlspecialchars($email) ?>" maxlength="150" required/>
          </div>
          <?php if($emailErr): ?><div class="text-danger" style="font-size:.82rem;margin-top:.3rem;"><?= $emailErr ?></div><?php endif; ?>
        </div>
        <div class="mb-4">
          <label for="department" class="form-label">Department <span style="color:var(--danger);">*</span></label>
          <div class="input-group-icon">
            <i class="bi bi-building field-icon"></i>
            <select id="department" name="department" class="form-select <?= $deptErr?'is-invalid':'' ?>" required>
              <option value="" disabled>- Select Department -</option>
              <?php foreach($deptOptions as $opt): ?>
              <option value="<?= $opt ?>" <?= ($department===$opt)?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php if($deptErr): ?><div class="text-danger" style="font-size:.82rem;margin-top:.3rem;"><?= $deptErr ?></div><?php endif; ?>
        </div>
        <div class="mb-4 p-3 rounded" style="background:#f8f7ff;border:1px solid var(--border);">
          <p class="mb-0" style="font-size:.82rem;color:var(--text-muted);">
            <i class="bi bi-info-circle me-1"></i><strong>Record ID:</strong> <?= $id ?>
            &nbsp;<strong>Registered:</strong> <?= date('d M Y, h:i A',strtotime($student['created_at'])) ?>
          </p>
        </div>
        <div class="d-flex align-items-center gap-3 pt-1">
          <button type="submit" class="btn-primary-custom"><i class="bi bi-floppy2-fill"></i> Update Student</button>
          <a href="index.php" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>