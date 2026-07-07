<?php
include 'includes/database.php';

//if condition

if(isset($_POST['Edit'])){

  $id =$_POST['id'] ?? "";
  $Studentname =$_POST['Studentname'] ?? "";
  $Studentid =$_POST['Studentid'] ?? "";
  $class =$_POST['class'] ?? "";
  $gender =$_POST['gender'] ?? "";

  //sql query
  $sql = "UPDATE student
  SET Studentname = '$Studentname',
  Studentid = '$Studentid',
  class = '$class',
  gender = '$gender'
  WHERE id = '$id' ";

  //check whether the query runs
  $run = mysqli_query($conn , $sql);

  //condition
  if($run){
    header("location: index.php");
    exit();
  }
  else{
    echo "failed to update: " . mysqli_error($conn);
  }
}
?>