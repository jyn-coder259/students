<?php
session_start();
include '../includes/database.php';

if(isset($_POST['login'])){
    //declare variable inputs
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    //sql query
    $sql = "SELECT * FROM users
    WHERE username = ?";
   
   //mysql statements

    $stmt = mysqli_stmt_init($conn);
    //condition
    if(!mysqli_stmt_prepare($stmt , $sql)){
        echo "sql statement failed";
    }
    else{
        mysqli_stmt_bind_param($stmt , "s" , $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
    //test whether the query runs
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            //initialise sessions
        $_SESSION['temp_user_id']=$row['id'];
        $_SESSION['temp_username']=$row['username'];
        $_SESSION['temp_role']=$row['role'];
        $_SESSION['temp_email']=$row['email'];

        //header location
        header("location: ../2fa/login_otp.php");
        exit();
        }
        else{
            echo "incorrect password";
        }
    }
    else{
        $error ="user not found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>users login form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5 w-50"style="font-family:Times New Roman;justify-content:center;text-align:center;padding:30px;margin:20px;">
        <?php if(isset($error)){ ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
        <?php } ?>
    <div class="card">
        <h1>Login</h1>
     <form action="" method="post">
        <div class="mb-3">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username">
        </div>
        <div class="mb-3">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>
        <button class="btn btn-primary" name="login" type="submit">Login</button>
     </form>
     <div class="container mt-4">
       <a href="../authentication/forgot_password.php"style="font-weight:bold;text-decoration:none;">Forgot password</a>
     </div>
    </div>
    </div>
</div>
</body>
</html>