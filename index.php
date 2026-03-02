<?php
session_start();
include('config/db.php');

// Redirect logged-in users (NO LOOP)
if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: admin/dashboard.php");
        exit();
    }
    elseif($_SESSION['role'] == 'employer'){
        header("Location: employer/dashboard.php");
        exit();
    }
    elseif($_SESSION['role'] == 'jobseeker'){
        header("Location: jobseeker/dashboard.php");
        exit();
    }
}

// Fetch latest approved jobs
$stmt = $conn->prepare("SELECT jobs.*, users.name as company 
                        FROM jobs 
                        JOIN users ON jobs.employer_id = users.id
                        WHERE jobs.status='approved'
                        ORDER BY jobs.created_at DESC 
                        LIMIT 6");
$stmt->execute();
$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>BD Job Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<!-- NAVBAR -->
<nav>
    <h2>🇧🇩 BD Job Portal</h2>
    <div>
        <a href="auth/login.php">Login</a>
        <a href="auth/register.php">Register</a>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Find Your Dream Job in Bangladesh</h1>

    <form action="search.php" method="GET">
        <input type="text" name="keyword" placeholder="Job title or keyword">
        <input type="text" name="location" placeholder="Location (Dhaka, Rajshahi...)">
        <button type="submit">Search</button>
    </form>
</section>

<!-- LATEST JOBS -->
<section class="jobs">
    <h2>Latest Jobs</h2>

    <?php if(count($jobs) > 0): ?>
        <?php foreach($jobs as $job): ?>
            <div class="job-card">
                <h3><?= htmlspecialchars($job['title']) ?></h3>
                <p><b>Company:</b> <?= htmlspecialchars($job['company']) ?></p>
                <p><b>Location:</b> <?= htmlspecialchars($job['location']) ?></p>
                <p><b>Salary:</b> <?= htmlspecialchars($job['salary']) ?></p>
                <a href="job-details.php?id=<?= $job['id'] ?>">View Details</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No jobs available right now.</p>
    <?php endif; ?>

</section>

<!-- FOOTER -->
<footer>
    <p>© <?= date('Y') ?> BD Job Portal | All Rights Reserved</p>
</footer>

</body>
</html>