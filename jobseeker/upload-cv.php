<?php
session_start();
include('../config/db.php');

if(isset($_POST['upload'])){

    $file = $_FILES['cv']['name'];
    $tmp = $_FILES['cv']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$file);

    $sql = "UPDATE users SET cv=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$file,$_SESSION['user_id']]);

    echo "CV Uploaded!";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="cv" required>
    <button name="upload">Upload CV</button>
</form>