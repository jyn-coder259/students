<?php
include 'includes/database.php';

//condition statement

if(isset($_POST['Register'])){

//declare the variable inputs
 $Studentname = $_POST['Studentname'] ?? "";
 $Studentid = $_POST['Studentid'] ?? "";
 $class = $_POST['class'] ?? "";
 $gender = $_POST['gender'] ?? "";

 //conditional statement to test whether the inputs are empty

 if(!empty($Studentname) && !empty($Studentid) && !empty($class) && !empty($gender)){

   //write an sql query
   
    $sql = "INSERT INTO student
    (Studentname , Studentid , class , gender)
    VALUES('$Studentname' , '$Studentid' , '$class' , '$gender')";

    $run = mysqli_query($conn , $sql);

    //condition statement to check whether the query was successful or not
    if($run){
        echo "record inserted sucessfully";
    }
     else{
        echo "failed to insert: " . mysqli_query_error();
     }
 }
     else{
        echo "fill in all the fields";
     }
}
?>