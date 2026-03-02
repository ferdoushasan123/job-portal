<?php
session_start();
include('../config/db.php');

$company_id = $_SESSION['user_id'];

$sql = "SELECT * FROM jobs WHERE company_id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$company_id]);

$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>My Jobs</h2>

<table class="table">
<tr>
    <th>Title</th>
    <th>Location</th>
    <th>Salary</th>
</tr>

<?php foreach($jobs as $job): ?>
<tr>
    <td><?= $job['title'] ?></td>
    <td><?= $job['location'] ?></td>
    <td><?= $job['salary'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>