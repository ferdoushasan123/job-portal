<?php
session_start();
include('../config/db.php');

// Security check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'employer'){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['post_job'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $salary = $_POST['salary'];
    $location = $_POST['location'];
    $type = $_POST['job_type'];
    $company_id = $_SESSION['user_id'];

    // ✅ SQL
    $sql = "INSERT INTO jobs (company_id,title,description,salary,location,job_type,status)
            VALUES (?,?,?,?,?,?,?)";

    // ✅ PREPARE (IMPORTANT)
    $stmt = $conn->prepare($sql);

    // ✅ EXECUTE
    if($stmt->execute([$company_id,$title,$desc,$salary,$location,$type,'pending'])){
        echo "<div class='alert alert-success'>Job Posted Successfully! Waiting for admin approval.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error posting job!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Post a Job</h2>

<form method="POST">
    <input type="text" name="title" class="form-control mb-2" placeholder="Job Title" required>

    <textarea name="description" class="form-control mb-2" placeholder="Job Description" required></textarea>

    <input type="text" name="salary" class="form-control mb-2" placeholder="Salary">

    <input type="text" name="location" class="form-control mb-2" placeholder="Location">

    <select name="job_type" class="form-control mb-2">
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
    </select>

    <button name="post_job" class="btn btn-success">Post Job</button>
</form>

</body>
</html>