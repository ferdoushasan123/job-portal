<?php
session_start();
if($_SESSION['role'] != 'employer'){
    header("Location: ../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Employer Dashboard</h2>

<a href="post-job.php" class="btn btn-success">Post Job</a>
<a href="manage-jobs.php" class="btn btn-primary">Manage Jobs</a>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>

</body>
</html>