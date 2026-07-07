<?php
include '../includes/database.php';

//if condition to check whether the login button is clicked

if(isset($_POST['Register'])){
  $username = $_POST['username'] ?? "";
  $password = $_POST['password'] ?? "";  
  $role = $_POST['role'] ?? "";
  $email = $_POST['email'] ?? "";

  //hash password
  $password = password_hash($password , PASSWORD_DEFAULT);

  //check whether the fields are empty or not

  if(!empty($username) && !empty($password) && !empty($role) && !empty($email)){
    $sql = "INSERT INTO users(username , password , role , email)VALUES('$username' , '$password' , '$role' , '$email')";
    $run = mysqli_query($conn , $sql);

    if(!$run){
        echo "failed to connect: " . mysqli_error($conn);
    }
    else{
        echo "record inserted successfully";
    }
  }
  else{
      echo "fill in all the fields";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register user</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container mt-5"style="font-family:Times New Roman;">
<div class="card mt-5 w-50"style="font-family:Times new Roman;text-align:center;padding:30px;margin:20px;">
     <h1>Register</h1>
         <form action="" method="post">
         <div class="mb-3">
           <label for="username">Username</label>
           <input type="text" class="form-control" id="username" name="username">
         </div>
         <div class="mb-3">
           <label for="email">email</label>
           <input type="text" class="form-control" id="email" name="email">
         </div>
        <div class="mb-3">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password">
          </div>
          <div class="mb-3">
            <label for="role">role</label>
            <input type="text" class="form-control" id="role" name="role">
          </div>
         <button class="btn btn-success" name="Register" type="submit">Register</button>
     </form>
</div>
</div>
</body>
</html>