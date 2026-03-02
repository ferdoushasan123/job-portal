<?php
session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];

$sql = "SELECT jobs.title, applications.status
        FROM applications
        JOIN jobs ON jobs.id = applications.job_id
        WHERE applications.user_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>My Applications</h2>

<table class="table">
<tr>
    <th>Job Title</th>
    <th>Status</th>
</tr>

<?php foreach($data as $row): ?>
<tr>
    <td><?= $row['title'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>