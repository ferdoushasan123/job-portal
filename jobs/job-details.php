<?php
session_start();
include('../config/db.php');

$id = $_GET['id'];

// Job Data
$sql = "SELECT * FROM jobs WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$job = $stmt->fetch();

// Apply Logic
if(isset($_POST['apply'])){
    if(!isset($_SESSION['user_id'])){
        header("Location: ../auth/login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];

    // Prevent duplicate apply
    $check = $conn->prepare("SELECT * FROM applications WHERE job_id=? AND user_id=?");
    $check->execute([$id,$user_id]);

    if($check->rowCount() > 0){
        $msg = "Already Applied!";
    } else {
        $insert = $conn->prepare("INSERT INTO applications (job_id,user_id) VALUES (?,?)");
        $insert->execute([$id,$user_id]);
        $msg = "Application Submitted!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2><?= $job['title'] ?></h2>
<p><strong>Location:</strong> <?= $job['location'] ?></p>
<p><strong>Salary:</strong> <?= $job['salary'] ?></p>
<p><?= $job['description'] ?></p>

<?php if(isset($msg)) echo "<p class='text-success'>$msg</p>"; ?>

<form method="POST">
    <button name="apply" class="btn btn-success">Apply Now</button>
</form>

</body>
</html>