<?php
include 'includes/database.php';

//initialise thee variable first
$id = "";
$Studentname = "";
$Studentid = "";
$class = "";
$gender = "";

//if statementto check whether the id exist or not

if(isset($_GET['id'])){
    $id = $_GET['id'];

    //sql query  to get data from database

    $sql = "SELECT * FROM student WHERE id = $id";
    $run = mysqli_query($conn , $sql);

    //fetch data
    if( $row = mysqli_fetch_assoc($run)){

        $Studentname = $row['Studentname'] ?? "";
        $Studentid = $row['Studentid'] ?? "";
        $class= $row['class'] ?? "";
        $gender = $row['gender'] ?? "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 w-50"style="font-family:Times New Roman;">
     <h1>Edit Form</h1>
         <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?php echo $id;?>">
         <div class="mb-3">
           <label for="Studentname">Studentname</label>
           <input type="text" class="form-control" id="Studentname" name="Studentname" value="<?php echo $Studentname ?? "" ;?>">
         </div>
        <div class="mb-3">
            <label for="Studentid">Studentid</label>
            <input type="text" class="form-control" id="Studentid" name="Studentid" value="<?php echo $Studentid ?? "" ;?>">
          </div>
         <div class="mb-3">
            <label for="class">class</label>
            <input type="text" class="form-control" name="class" id="class" value="<?php echo $class ?? "" ;?>">
         </div> 
         <div class="mb-3">
          <label for="Gender">gender</label>
          <input type="radio" name="gender"id="female" value="female" <?php if(isset($gender) && $gender=="female") echo "checked"; ?>>female
          <input type="radio" name="gender"id="male" value="male" <?php if(isset($gender) && $gender=="male") echo "checked"; ?>>male
          <input type="radio" name="gender"id="other" value="other" <?php if(isset($gender) && $gender=="other") echo "checked"; ?>>other
         </div>
         <button class="btn btn-primary" name="Edit" type="submit">Edit</button>
</body>
</html>