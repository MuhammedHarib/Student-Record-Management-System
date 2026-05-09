<?php // includes/header.php - Reusable Header ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title><?= htmlspecialchars($pageTitle ?? 'Student Management System') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="css/style.css" rel="stylesheet"/>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
      <span class="brand-text">StudentHub</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= (basename($_SERVER['PHP_SELF'])==='index.php')?'active':'' ?>" href="index.php">
            <i class="bi bi-house-door me-1"></i>Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (basename($_SERVER['PHP_SELF'])==='add_student.php')?'active':'' ?>" href="add_student.php">
            <i class="bi bi-person-plus me-1"></i>Add Student
          </a>
        </li>
      </ul>
      <a href="add_student.php" class="btn btn-light btn-sm ms-lg-3 fw-semibold add-btn-nav">
        <i class="bi bi-plus-circle me-1"></i>New Student
      </a>
    </div>
  </div>
</nav>
<main class="main-content">