<?php
// add_student.php - Add New Student (CREATE)
require_once 'config.php';
session_start();
$pageTitle='Add Student - Student Management System';
$name=$email=$department=$nameErr=$emailErr=$deptErr=$dbError='';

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
    $c=mysqli_prepare($conn,"SELECT id FROM students WHERE email=?");
    mysqli_stmt_bind_param($c,'s',$email);mysqli_stmt_execute($c);mysqli_stmt_store_result($c);
    if(mysqli_stmt_num_rows($c)>0){$emailErr='This email is already registered.';$valid=false;}
    mysqli_stmt_close($c);
  }
  if($valid){
    $s=mysqli_prepare($conn,"INSERT INTO students(name,email,department)VALUES(?,?,?)");
    mysqli_stmt_bind_param($s,'sss',$name,$email,$department);
    if(mysqli_stmt_execute($s)){
      $_SESSION['flash_message']="Student \"$name\" added successfully!";
      $_SESSION['flash_type']='success';header('Location: index.php');exit;
    }else{$dbError='Database error. Please try again.';}
    mysqli_stmt_close($s);
  }
}
$deptOptions=['Computer Science','Software Engineering','Information Technology','Cybersecurity','Data Science','Artificial Intelligence','Electrical Engineering','Mechanical Engineering'];
include 'includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1><i class="bi bi-person-plus-fill me-2"></i>Add New Student</h1>
    <p>Fill in the details below to register a new student.</p>
  </div>
</div>
<div class="container">
  <div class="breadcrumb-custom">
    <a href="index.php"><i class="bi bi-house-door me-1"></i>Dashboard</a>
    <span><i class="bi bi-chevron-right" style="font-size:.75rem;"></i></span><span>Add Student</span>
  </div>
  <?php if($dbError): ?><div class="alert-custom error mb-4"><i class="bi bi-exclamation-circle-fill"></i><?= htmlspecialchars($dbError) ?></div><?php endif; ?>
  <div class="form-card mb-4">
    <div class="form-card-header">
      <h4><i class="bi bi-person-badge text-primary-custom"></i> Student Information</h4>
      <p>All fields marked with <span style="color:var(--danger);">*</span> are required.</p>
    </div>
    <div class="form-card-body">
      <form method="POST" action="add_student.php" class="needs-validation" novalidate>
        <div class="mb-4">
          <label for="name" class="form-label">Student Name <span style="color:var(--danger);">*</span></label>
          <div class="input-group-icon">
            <i class="bi bi-person field-icon"></i>
            <input type="text" id="name" name="name" class="form-control <?= $nameErr?'is-invalid':'' ?>"
              placeholder="e.g. Ali Hassan" value="<?= htmlspecialchars($name) ?>" maxlength="100" required/>
          </div>
          <?php if($nameErr): ?><div class="text-danger" style="font-size:.82rem;margin-top:.3rem;"><i class="bi bi-exclamation-circle me-1"></i><?= $nameErr ?></div><?php endif; ?>
        </div>
        <div class="mb-4">
          <label for="email" class="form-label">Email Address <span style="color:var(--danger);">*</span></label>
          <div class="input-group-icon">
            <i class="bi bi-envelope field-icon"></i>
            <input type="email" id="email" name="email" class="form-control <?= $emailErr?'is-invalid':'' ?>"
              placeholder="e.g. student@university.edu" value="<?= htmlspecialchars($email) ?>" maxlength="150" required/>
          </div>
          <?php if($emailErr): ?><div class="text-danger" style="font-size:.82rem;margin-top:.3rem;"><i class="bi bi-exclamation-circle me-1"></i><?= $emailErr ?></div><?php endif; ?>
        </div>
        <div class="mb-4">
          <label for="department" class="form-label">Department <span style="color:var(--danger);">*</span></label>
          <div class="input-group-icon">
            <i class="bi bi-building field-icon"></i>
            <select id="department" name="department" class="form-select <?= $deptErr?'is-invalid':'' ?>" required>
              <option value="" disabled <?= !$department?'selected':'' ?>>- Select Department -</option>
              <?php foreach($deptOptions as $opt): ?>
              <option value="<?= $opt ?>" <?= ($department===$opt)?'selected':'' ?>><?= $opt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php if($deptErr): ?><div class="text-danger" style="font-size:.82rem;margin-top:.3rem;"><i class="bi bi-exclamation-circle me-1"></i><?= $deptErr ?></div><?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-3 pt-2">
          <button type="submit" class="btn-primary-custom"><i class="bi bi-floppy2-fill"></i> Save Student</button>
          <a href="index.php" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Back to List</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>