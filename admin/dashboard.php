<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Admin Dashboard</h2>

<a href="manage-users.php" class="btn btn-primary">Manage Users</a>
<a href="manage-jobs.php" class="btn btn-success">Manage Jobs</a>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>

</body>
</html>