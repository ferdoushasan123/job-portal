<?php
session_start();
include('../config/db.php');

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // redirect by role
        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        }
        elseif($user['role'] == 'employer'){
            header("Location: ../employer/dashboard.php");
        }
        else{
            header("Location: ../jobseeker/dashboard.php");
        }
        exit();

    } else {
        echo "❌ Invalid email or password";
    }
}
?>

<!-- HTML FORM -->
<form method="POST">
    <h2>Login</h2>

    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <button type="submit" name="login">Login</button>
</form>