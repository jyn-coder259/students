<?php
session_start();
$role = $_SESSION['role'] ?? "";
//condition
if(!isset($_SESSION['role'])){
    header("location: users/login.php");
    exit();
}

include 'includes/database.php';

$sql = "SELECT * FROM student";
$run = mysqli_query($conn, $sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Elites Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="mb-3"style="padding:20px;margin:20px;">
        <a href="register.php" class="btn btn-primary">Register New Student</a>
        <br><br>
        <a href="users/logout.php" class="btn btn-danger">Logout</a>
    </div>
    <div class="card mt-5 w-50"style="font-family:Times new Roman;text-align:center;padding:30px;margin:20px;justify-content:center;">
     <h1>Future Elites Student List</h1>
      <p>welcome to the student list page</p>
       <div class="card-body">
        <div class="card-header">
            <h3>Student List</h3>
            <table class="table table-bordered">
                <thead>
                    <tr> 
                        <th>id</th>
                        <th>Studentname</th>
                        <th>Studentid</th>
                        <th>class</th>
                        <th>gender</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row = mysqli_fetch_assoc($run)){
                        ?>
                        <tr>
                            <td><?php echo $row['id']?></td>
                            <td><?php echo $row['Studentname']?></td>
                            <td><?php echo $row['Studentid']?></td>
                            <td><?php echo $row['class']?></td>
                            <td><?php echo $row['gender']?></td>
                            <td>
                                <?php if($role == 'admin'){ ?>
                                  <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Edit</a>
                                  <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                                   <?php } else { ?>
                                    No actions available
                                 <?php } ?>

                                 <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">View</a>
                            </td>
                            
                        </tr>
                        <?php
                        }
                        ?>
                    
             </tbody> 
          </table>    
         </div>
       </div>
    </div>       
</body>
</html>