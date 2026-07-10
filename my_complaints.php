<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "civicai");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>My Complaints</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            min-height: 100vh;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .25);
            animation: fade .5s;
        }

        @keyframes fade {

            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        h2 {
            text-align: center;
            color: #2563eb;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        thead {
            background: #2563eb;
            color: white;
        }

        th,
        td {
            padding: 15px;
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background: #f5f7fb;
        }

        tbody tr:hover {
            background: #e6efff;
            transition: .3s;
        }

        .status {
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .pending {
            background: orange;
        }

        .progress {
            background: #3498db;
        }

        .resolved {
            background: #2ecc71;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 24px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: .3s;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .empty {
            text-align: center;
            color: #777;
            font-size: 18px;
            padding: 40px;
        }

        @media(max-width:768px) {

            body {
                padding: 15px;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .card {
                padding: 20px;
            }

        }
    </style>

</head>

<body>

<div class="container">

<div class="card">

<h2>📋 My Complaints</h2>

<?php
if ($result->num_rows > 0) {
?>

<table>

<thead>

<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Status</th>
<th>Date</th>
</tr>

</thead>

<tbody>

<?php
while($row = $result->fetch_assoc())
{

$status = strtolower($row['status']);

$class = "pending";

if($status=="resolved")
    $class="resolved";

elseif($status=="in progress")
    $class="progress";
?>

<tr>

<td><?= htmlspecialchars($row['id']) ?></td>

<td><?= htmlspecialchars($row['title']) ?></td>

<td><?= htmlspecialchars($row['category']) ?></td>

<td>
<span class="status <?= $class ?>">
<?= htmlspecialchars($row['status']) ?>
</span>
</td>

<td><?= htmlspecialchars($row['created_at']) ?></td>

</tr>

<?php
}
?>

</tbody>

</table>

<?php
}
else
{
?>

<div class="empty">
📭 No complaints submitted yet.
</div>

<?php
}
?>

<a href="dashboard.php" class="btn">
⬅ Back to Dashboard
</a>

</div>

</div>

</body>
</html>