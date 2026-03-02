<?php
session_start();
include('../config/db.php');

if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// Approve
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE jobs SET status='approved' WHERE id=$id");
}

// Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM jobs WHERE id=$id");
}

$jobs = $conn->query("SELECT * FROM jobs")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>All Jobs (Admin Control)</h2>

<table class="table table-bordered">
<tr>
    <th>Title</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php foreach($jobs as $job): ?>
<tr>
    <td><?= $job['title'] ?></td>
    <td><?= $job['status'] ?></td>
    <td>
        <a href="?approve=<?= $job['id'] ?>" class="btn btn-success btn-sm">Approve</a>
        <a href="?delete=<?= $job['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>