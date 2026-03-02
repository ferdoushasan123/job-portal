<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

// Fetch user CV
$user_id = $_SESSION['user_id'];
$user = $conn->prepare("SELECT cv FROM users WHERE id=?");
$user->execute([$user_id]);
$cv_file = $user->fetch()['cv'];

$keywords = [];

if($cv_file && file_exists("../uploads/$cv_file")){
    $text = file_get_contents("../uploads/$cv_file");

    // Simple keyword extraction
    $words = str_word_count(strtolower($text),1);
    $common_words = ['the','and','or','with','a','an','of','for','in','to','on']; // ignore common words

    foreach($words as $w){
        if(!in_array($w,$common_words)) $keywords[] = $w;
    }

    $keywords = array_unique($keywords);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Analyze CV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>CV Analysis</h2>

<?php if(!$cv_file): ?>
    <p class="text-danger">Please upload your CV first.</p>
<?php else: ?>
    <p><strong>Extracted Keywords from CV:</strong></p>
    <?php foreach($keywords as $kw): ?>
        <span class="badge bg-primary mb-1"><?= htmlspecialchars($kw) ?></span>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>