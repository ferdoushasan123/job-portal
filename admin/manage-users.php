<?php
session_start();
include('../config/db.php');

if($_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}

$users = $conn->query("SELECT * FROM users")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>All Users</h2>

<table class="table table-bordered">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['role'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>