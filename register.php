<?php

include 'config/database.php';

$message="";

if(isset($_POST['register'])){

    $fullname=mysqli_real_escape_string($conn,$_POST['fullname']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $phone=mysqli_real_escape_string($conn,$_POST['phone']);

    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);

    $check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check)>0){

        $message="Email already exists.";

    }else{

        mysqli_query($conn,"INSERT INTO users(fullname,email,phone,password)
        VALUES('$fullname','$email','$phone','$password')");

        $message="Registration Successful.";

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Register | CivicAI</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="form-container">

    <form method="POST" class="form-box">

        <h2>Create Account</h2>

        <p><?php echo $message; ?></p>

        <input type="text" name="fullname" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="register">

            Register

        </button>

        <p>

            Already have an account?

            <a href="login.php">Login</a>

        </p>

    </form>

</div>

</body>

</html>