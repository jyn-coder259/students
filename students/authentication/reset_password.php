<?php
session_start();

include '../includes/database.php';

if(!isset($_SESSION['otp_verified']) || !isset($_SESSION['email'])){
    header("location: forgot_password.php");
    exit();
}

$email = $_SESSION['email'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $New_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // password validation
    if($New_password !== $confirm_password){
        $error = "Passwords do not match.";
    }
    else{
        // hash the password
        $hashed_password = password_hash($New_password, PASSWORD_DEFAULT);

        // update the users password in the database
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);
        
        // execute function 
        if($stmt->execute()){
            // Pass a message to the login page via session
            $_SESSION['success_message'] = "Password reset successful! You can now log in.";
            
            // Clean up reset authorization variables
            unset($_SESSION['otp_verified']);
            unset($_SESSION['email']);

            // FIXED: Clean redirection path with no echo statements before it
            header("location: ../users/login.php");
            exit();
        }
        else{
            $error = "Failed to reset password. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center mb-4">Reset Password</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
                    </div>
                    <div class="form-group mt-3">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
