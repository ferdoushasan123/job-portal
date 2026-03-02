<?php
session_start();
include('../config/db.php');

if(isset($_POST['schedule'])){
    $job_id = $_POST['job_id'];
    $user_id = $_POST['user_id'];
    $time = $_POST['time'];
    $employer_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO interviews (job_id,user_id,employer_id,interview_time) VALUES (?,?,?,?)");
    $stmt->execute([$job_id,$user_id,$employer_id,$time]);

    // Email notification
    $user_email = $conn->query("SELECT email FROM users WHERE id=$user_id")->fetch()['email'];
    sendEmail($user_email, "Interview Scheduled", "Your interview is scheduled at $time");
}
?>