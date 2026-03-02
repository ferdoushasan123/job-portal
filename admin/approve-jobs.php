<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

// Approve or Reject
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $conn->query("UPDATE jobs SET status='approved' WHERE id=$id");
}

if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    $conn->query("UPDATE jobs SET status='rejected' WHERE id=$id");
}

// Fetch pending jobs
$jobs = $conn->query("SELECT jobs.*, users.name AS company_name 
                      FROM jobs 
                      JOIN users ON users.id=jobs.company_id 
                      WHERE status='pending'")->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Approve Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Pending Jobs Approval</h2>

<table class="table table-bordered">
<tr>
    <th>Job Title</th>
    <th>Company</th>
    <th>Location</th>
    <th>Action</th>
</tr>

<?php foreach($jobs as $job): ?>
<tr>
    <td><?= htmlspecialchars($job['title']) ?></td>
    <td><?= htmlspecialchars($job['company_name']) ?></td>
    <td><?= htmlspecialchars($job['location']) ?></td>
    <td>
        <a href="?approve=<?= $job['id'] ?>" class="btn btn-success btn-sm">Approve</a>
        <a href="?reject=<?= $job['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>