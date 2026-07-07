<?php
include "../includes/database.php";

$sql = "SELECT * FROM users";
$run = mysqli_query($conn , $sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users list</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
   <div class="container mt-5 w-50"style="font-family:Times New Roman;">
    <div class="card mb-3">
     <h1 style="text-align:center;">Users list</h1>
     <div class="card-body">
     <div class="card-header">
      <table class="table table-bordered">
       <thead>
        <tr>
            <th>id</th>
            <th>username</th>
            <th>role</th>
            <th>email</th>
        </tr>
       </thead>
       <tbody>
        <?php
        while($row = mysqli_fetch_assoc($run)){
          ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['role']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>
        <?php
        }
        ?>
       </tbody>
      </table>
     </div>
     </div>
    </div>
   </div> 
</body>
</html>