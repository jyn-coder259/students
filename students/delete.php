<?php
include 'includes/database.php';

$id = $_GET['id'];

//sql query
$sql = "DELETE FROM student WHERE id = '$id'";

$run = mysqli_query($conn , $sql);

//if condition

if($run){
    header("location: index.php");
    exit();
}
else{
    echo "failed to delete: " . mysqli_error($conn);
}
?>