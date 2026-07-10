<?php
session_start();
include 'config/database.php';

$message = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if($user['role']=="admin"){

                header("Location: admin/dashboard.php");

            }else{

                header("Location: dashboard.php");

            }

            exit();

        }else{

            $message="Invalid Password.";

        }

    }else{

        $message="Email Not Registered.";

    }

}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | CivicAI</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="form-container">

    <form method="POST" class="form-box">

        <h2>Welcome Back</h2>

        <p style="color:red;text-align:center;">
            <?php echo $message; ?>
        </p>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">
            Login
        </button>

        <p>

            Don't have an account?

            <a href="register.php">Register</a>

        </p>

    </form>

</div>

</body>

</html>