<?php
session_start();
if($_SESSION['role'] != 'seeker'){
    header("Location: ../auth/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Seeker Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Job Seeker Dashboard</h2>

<a href="../jobs/job-list.php" class="btn btn-primary">Browse Jobs</a>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>

</body>
</html>