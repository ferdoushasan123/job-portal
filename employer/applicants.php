<?php
session_start();
include('../config/db.php');

$company_id = $_SESSION['user_id'];

$sql = "SELECT users.name, jobs.title, applications.status
        FROM applications
        JOIN jobs ON jobs.id = applications.job_id
        JOIN users ON users.id = applications.user_id
        WHERE jobs.company_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$company_id]);

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Applicants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Applicants</h2>

<table class="table">
<tr>
    <th>Candidate</th>
    <th>Job</th>
    <th>Status</th>
</tr>

<?php foreach($data as $row): ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>