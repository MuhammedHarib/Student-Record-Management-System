<?php
// delete_student.php - Delete Student (DELETE)
require_once 'config.php';
session_start();
$id=isset($_GET['id'])?(int)$_GET['id']:0;
if($id<=0){$_SESSION['flash_message']='Invalid student ID.';$_SESSION['flash_type']='error';header('Location: index.php');exit;}

$c=mysqli_prepare($conn,"SELECT name FROM students WHERE id=?");
mysqli_stmt_bind_param($c,'i',$id);mysqli_stmt_execute($c);
$student=mysqli_fetch_assoc(mysqli_stmt_get_result($c));mysqli_stmt_close($c);
if(!$student){$_SESSION['flash_message']='Student not found.';$_SESSION['flash_type']='error';header('Location: index.php');exit;}

$d=mysqli_prepare($conn,"DELETE FROM students WHERE id=?");
mysqli_stmt_bind_param($d,'i',$id);
if(mysqli_stmt_execute($d)){
  $_SESSION['flash_message']='Student "'.htmlspecialchars($student['name']).'" deleted successfully.';
  $_SESSION['flash_type']='success';
}else{
  $_SESSION['flash_message']='Failed to delete. Please try again.';
  $_SESSION['flash_type']='error';
}
mysqli_stmt_close($d);
header('Location: index.php');exit;
?>