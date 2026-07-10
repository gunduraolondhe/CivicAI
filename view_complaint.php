<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "config/database.php";

$user_id = $_SESSION['user_id'];

// ===============================
// Check Complaint ID
// ===============================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    die("Invalid Complaint ID.");

}

$id = intval($_GET['id']);

// ===============================
// Fetch Complaint
// ===============================
$sql = "SELECT * FROM complaints
        WHERE id = ?
        AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $id,
    $user_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    die("Complaint not found.");

}

$row = mysqli_fetch_assoc($result);

// ===============================
// Badge Colors
// ===============================
$statusClass = "pending";

switch(strtolower($row['status'])){

    case "resolved":
        $statusClass = "resolved";
        break;

    case "in progress":
        $statusClass = "progress";
        break;

    default:
        $statusClass = "pending";
}

$severityClass = "medium";

switch(strtolower($row['severity'])){

    case "critical":
        $severityClass = "critical";
        break;

    case "high":
        $severityClass = "high";
        break;

    case "low":
        $severityClass = "low";
        break;

    default:
        $severityClass = "medium";
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Complaint Details</title>

<link rel="stylesheet"
href="assets/css/style.css">

<link rel="stylesheet"
href="assets/css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

.container{

max-width:1000px;

margin:40px auto;

background:#fff;

padding:30px;

border-radius:12px;

box-shadow:0 5px 20px rgba(0,0,0,.1);

}

.title{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:30px;

}

.details{

display:grid;

grid-template-columns:1fr 1fr;

gap:20px;

}

.card{

background:#f8f9fa;

padding:18px;

border-radius:10px;

}

.card h4{

margin-bottom:10px;

color:#0d6efd;

}

.full{

grid-column:1/3;

}

.badge{

padding:6px 12px;

border-radius:20px;

font-weight:bold;

color:white;

}

.pending{

background:#ffc107;

color:#000;

}

.progress{

background:#17a2b8;

}

.resolved{

background:#28a745;

}

.low{

background:#28a745;

}

.medium{

background:#ffc107;

color:#000;

}

.high{

background:#fd7e14;

}

.critical{

background:#dc3545;

}

img{

max-width:100%;

border-radius:10px;

margin-top:15px;

}

.back-btn{

display:inline-block;

margin-top:30px;

padding:12px 25px;

background:#0d6efd;

color:#fff;

text-decoration:none;

border-radius:8px;

transition:.3s;

}

.back-btn:hover{

background:#0b5ed7;

}

</style>

</head>

<body>

<div class="container">

<div class="title">

<h2>

<i class="fas fa-file-alt"></i>

Complaint Details

</h2>

<span>

<strong>ID:</strong>

<?php echo htmlspecialchars($row['complaint_id']); ?>

</span>

</div>

<div class="details">
    <div class="card">

<h4>Complaint Title</h4>

<p>

<?php echo htmlspecialchars($row['title']); ?>

</p>

</div>

<div class="card">

<h4>Current Status</h4>

<p>

<span class="badge <?php echo $statusClass; ?>">

<?php echo htmlspecialchars($row['status']); ?>

</span>

</p>

</div>

<div class="card full">

<h4>Description</h4>

<p>

<?php echo nl2br(htmlspecialchars($row['description'])); ?>

</p>

</div>

<div class="card">

<h4>Location</h4>

<p>

<?php echo htmlspecialchars($row['location']); ?>

</p>

</div>

<div class="card">

<h4>Department</h4>

<p>

<?php echo htmlspecialchars($row['department']); ?>

</p>

</div>

<div class="card">

<h4>Category</h4>

<p>

<?php echo htmlspecialchars($row['category']); ?>

</p>

</div>

<div class="card">

<h4>Severity</h4>

<p>

<span class="badge <?php echo $severityClass; ?>">

<?php echo htmlspecialchars($row['severity']); ?>

</span>

</p>

</div>

<div class="card">

<h4>AI Confidence</h4>

<p>

<?php

if(isset($row['confidence']) && $row['confidence'] != ""){

    echo htmlspecialchars($row['confidence']) . "%";

}else{

    echo "N/A";

}

?>

</p>

</div>

<div class="card">

<h4>Processing Time</h4>

<p>

<?php

if(isset($row['processing_time']) && $row['processing_time'] != ""){

    echo htmlspecialchars($row['processing_time']) . " sec";

}else{

    echo "N/A";

}

?>

</p>

</div>

<div class="card full">

<h4>AI Analysis Report</h4>

<p>

<?php echo nl2br(htmlspecialchars($row['ai_report'])); ?>

</p>

</div>

<?php

if(!empty($row['image'])){

?>

<div class="card full">

<h4>Uploaded Image</h4>

<img
src="<?php echo htmlspecialchars($row['image']); ?>"
alt="Complaint Image">

</div>

<?php

}

?>

<div class="card">

<h4>Latitude</h4>

<p>

<?php

echo !empty($row['latitude'])
? htmlspecialchars($row['latitude'])
: "N/A";

?>

</p>

</div>

<div class="card">

<h4>Longitude</h4>

<p>

<?php

echo !empty($row['longitude'])
? htmlspecialchars($row['longitude'])
: "N/A";

?>

</p>

</div>

<div class="card full">

<h4>Date Submitted</h4>

<p>

<?php echo htmlspecialchars($row['created_at']); ?>

</p>

</div>

</div>

<a
href="dashboard.php"
class="back-btn">

<i class="fas fa-arrow-left"></i>

Back to Dashboard

</a>

</div>

</body>

</html>