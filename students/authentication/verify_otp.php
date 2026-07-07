<?php
session_start();
 //if function statement

 if(!isset($_SESSION['email'])){
    header("location: forgot_password.php");
    exit();
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center mb-4">Verify OTP</h2>
                <p class="text-center">Enter the OTP sent to your email address.</p>
                <form action="process_otp.php" method="POST">
                    <div class="form-group">
                        <label for="otp">OTP</label>
                        <input type="text" class="form-control" id="otp" name="otp" placeholder="Enter OTP">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block mt-3">Verify OTP</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>