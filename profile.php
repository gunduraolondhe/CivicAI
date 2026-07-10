<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "civicai");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");

if (!$result || $result->num_rows == 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>

    <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI',sans-serif;
    }

    body{
        background:linear-gradient(135deg,#4f46e5,#3b82f6);
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .card{
        width:420px;
        background:#fff;
        border-radius:15px;
        padding:35px;
        box-shadow:0 15px 35px rgba(0,0,0,.25);
    }

    h2{
        text-align:center;
        color:#2563eb;
        margin-bottom:30px;
    }

    .row{
        display:flex;
        justify-content:space-between;
        margin:18px 0;
        padding:15px;
        background:#f4f6fb;
        border-left:5px solid #2563eb;
        border-radius:8px;
    }

    .row strong{
        color:#555;
    }

    .btn{
        display:block;
        text-align:center;
        margin-top:30px;
        padding:12px;
        background:#2563eb;
        color:white;
        text-decoration:none;
        border-radius:8px;
    }

    .btn:hover{
        background:#1d4ed8;
    }
    </style>

</head>

<body>

<div class="card">

<h2>👤 My Profile</h2>

<div class="row">
<strong>Name</strong>
<span><?= htmlspecialchars($user['fullname']); ?></span>
</div>

<div class="row">
<strong>Email</strong>
<span><?= htmlspecialchars($user['email']); ?></span>
</div>

<div class="row">
<strong>Mobile</strong>
<span><?= htmlspecialchars($user['phone']); ?></span>
</div>

<a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>

</div>

</body>
</html>