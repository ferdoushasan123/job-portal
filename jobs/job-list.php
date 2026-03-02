<?php
include('../config/db.php');

$keyword = $_GET['keyword'] ?? '';

$sql = "SELECT * FROM jobs 
        WHERE status='approved' 
        AND title LIKE ? 
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute(["%$keyword%"]);

$jobs = $stmt->fetchAll();
?>

<form method="GET" class="mb-3">
    <input type="text" name="keyword" class="form-control" placeholder="Search job..." value="<?= htmlspecialchars($keyword) ?>">
</form>