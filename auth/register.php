<?php
session_start();
include('../config/db.php');

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // password hash (secure)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // check email exists
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        echo "❌ Email already exists!";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
        $stmt->execute([$name,$email,$hashed_password,$role]);

        echo "✅ Registration Successful! <a href='login.php'>Login Now</a>";
    }
}
?>

<!-- HTML FORM -->
<form method="POST">
    <h2>Register</h2>

    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="jobseeker">Job Seeker</option>
        <option value="employer">Employer</option>
    </select><br>

    <button type="submit" name="register">Register</button>
</form>