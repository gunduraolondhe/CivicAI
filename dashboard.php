<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

include 'config/database.php';

$user_id = $_SESSION['user_id'];
$user = $_SESSION['fullname'];

// ===============================
// Dashboard Statistics
// ===============================

// Total Complaints
$totalQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE user_id='$user_id'"
);

$total = mysqli_fetch_assoc($totalQuery)['total'];

// Pending
$pendingQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE user_id='$user_id'
     AND status='Pending'"
);

$pending = mysqli_fetch_assoc($pendingQuery)['total'];

// Resolved
$resolvedQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE user_id='$user_id'
     AND status='Resolved'"
);

$resolved = mysqli_fetch_assoc($resolvedQuery)['total'];

// AI Processed
$aiQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM complaints
     WHERE user_id='$user_id'
     AND category IS NOT NULL
     AND category<>''"
);

$aiProcessed = mysqli_fetch_assoc($aiQuery)['total'];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>User Dashboard</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
href="assets/css/style.css">

<link rel="stylesheet"
href="assets/css/dashboard.css">

</head>

<body>

<div class="dashboard">

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">

<div class="topbar">

<h2>

Welcome,

<?php echo htmlspecialchars($user); ?>

👋

</h2>

<div class="profile">

<i class="fas fa-user-circle"></i>

</div>

</div>

<!-- Statistics Cards -->

<div class="cards">

<div class="card">

<i class="fas fa-file-circle-check"></i>

<h3><?php echo $total; ?></h3>

<p>Total Complaints</p>

</div>

<div class="card">

<i class="fas fa-spinner"></i>

<h3><?php echo $pending; ?></h3>

<p>Pending</p>

</div>

<div class="card">

<i class="fas fa-circle-check"></i>

<h3><?php echo $resolved; ?></h3>

<p>Resolved</p>

</div>

<div class="card">

<i class="fas fa-robot"></i>

<h3><?php echo $aiProcessed; ?></h3>

<p>AI Processed</p>

</div>

</div>

<div class="recent">

<h2>

Recent Complaints

</h2>

<table>

<tr>

<th>Complaint ID</th>

<th>Title</th>

<th>Category</th>

<th>Severity</th>

<th>Status</th>

<th>Action</th>

</tr>
<?php

// ===============================
// Recent Complaints
// ===============================
$complaints = mysqli_query(
    $conn,
    "SELECT *
     FROM complaints
     WHERE user_id='$user_id'
     ORDER BY created_at DESC
     LIMIT 10"
);

if(mysqli_num_rows($complaints) > 0){

while($row = mysqli_fetch_assoc($complaints)){

// Badge Color for Severity
$severityClass = "medium";

switch(strtolower($row['severity'])){

    case "critical":
        $severityClass = "critical";
        break;

    case "high":
        $severityClass = "high";
        break;

    case "medium":
        $severityClass = "medium";
        break;

    case "low":
        $severityClass = "low";
        break;
}

// Badge Color for Status
$statusClass = "pending";

switch(strtolower($row['status'])){

    case "resolved":
        $statusClass = "resolved";
        break;

    case "in progress":
        $statusClass = "progress";
        break;

    case "pending":
        $statusClass = "pending";
        break;
}

?>

<tr>

<td>

<?php echo htmlspecialchars($row['complaint_id']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['title']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['category']); ?>

</td>

<td>

<span class="<?php echo $severityClass; ?>">

<?php echo htmlspecialchars($row['severity']); ?>

</span>

</td>

<td>

<span class="<?php echo $statusClass; ?>">

<?php echo htmlspecialchars($row['status']); ?>

</span>

</td>

<td>

<a
href="view_complaint.php?id=<?php echo $row['id']; ?>"
class="view-btn">

<i class="fas fa-eye"></i>

View

</a>

</td>

</tr>

<?php

}

}
else{

?>

<tr>

<td colspan="6" style="text-align:center;padding:25px;">

No complaints found.

</td>

</tr>

<?php

}

?>
</table>

</div>

</div>

</div>

<style>

/* ===============================
   View Button
================================ */

.view-btn{

display:inline-block;

padding:8px 15px;

background:#0d6efd;

color:#fff;

text-decoration:none;

border-radius:6px;

font-size:14px;

transition:.3s;

}

.view-btn:hover{

background:#0b5ed7;

transform:translateY(-2px);

}

/* ===============================
   Status Badges
================================ */

.pending{

background:#fff3cd;

color:#856404;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

.progress{

background:#d1ecf1;

color:#0c5460;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

.resolved{

background:#d4edda;

color:#155724;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

/* ===============================
   Severity Badges
================================ */

.low{

background:#d4edda;

color:#155724;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

.medium{

background:#fff3cd;

color:#856404;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

.high{

background:#ffe5b4;

color:#d35400;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

.critical{

background:#f8d7da;

color:#721c24;

padding:6px 12px;

border-radius:20px;

font-weight:bold;

}

/* ===============================
   Responsive Table
================================ */

table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}

table th{

background:#0d6efd;

color:#fff;

padding:15px;

}

table td{

padding:14px;

border-bottom:1px solid #ddd;

text-align:center;

}

table tr:hover{

background:#f5f7fa;

}

</style>

</body>

</html>