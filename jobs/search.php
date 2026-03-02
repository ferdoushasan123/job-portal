<?php
include('config/db.php');

$keyword = $_GET['keyword'] ?? '';
$location = $_GET['location'] ?? '';
$min_salary = $_GET['min_salary'] ?? '';
$max_salary = $_GET['max_salary'] ?? '';

$query = "SELECT * FROM jobs WHERE status='approved'";
$params = [];

// Keyword filter
if(!empty($keyword)){
    $query .= " AND title LIKE ?";
    $params[] = "%$keyword%";
}

// Location filter
if(!empty($location)){
    $query .= " AND location LIKE ?";
    $params[] = "%$location%";
}

// Salary range
if(!empty($min_salary)){
    $query .= " AND salary >= ?";
    $params[] = $min_salary;
}

if(!empty($max_salary)){
    $query .= " AND salary <= ?";
    $params[] = $max_salary;
}

// Sort latest
$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Jobs</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav>
    <h2>Search Jobs</h2>
    <a href="index.php">Home</a>
</nav>

<section class="hero">
    <h1>Search Results</h1>

    <!-- ADVANCED FILTER FORM -->
    <form method="GET">
        <input type="text" name="keyword" placeholder="Keyword" value="<?= htmlspecialchars($keyword) ?>">
        <input type="text" name="location" placeholder="Location" value="<?= htmlspecialchars($location) ?>">
        <input type="number" name="min_salary" placeholder="Min Salary">
        <input type="number" name="max_salary" placeholder="Max Salary">
        <button type="submit">Filter</button>
    </form>
</section>

<section class="jobs">

<?php if(count($jobs) > 0): ?>
    <?php foreach($jobs as $job): ?>
        <div class="job-card">
            <h3><?= htmlspecialchars($job['title']) ?></h3>
            <p><b>Location:</b> <?= htmlspecialchars($job['location']) ?></p>
            <p><b>Salary:</b> <?= htmlspecialchars($job['salary']) ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No jobs found</p>
<?php endif; ?>

</section>

</body>
</html>