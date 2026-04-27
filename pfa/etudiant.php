<?php
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header('Location: login.php');
    exit;
}
$docs = $pdo->query("SELECT * FROM documents")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Panel</title>
<link rel="stylesheet" href="assets/css/styleens.css">
<button id="theme-toggle" class="theme-btn">🌙</button> <script src="assets/js/silmokh.js"></script> <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
<div class="container">
    <header>
        <h1>Student Area</h1>
        <div>Welcome <?= htmlspecialchars($_SESSION['user_name']) ?> | <a href="logout.php">Logout</a></div>
    </header>
    <h2>Browse Documents</h2>
    <?php foreach ($docs as $doc): ?>
        <div class="doc-card">
            <h3><?= htmlspecialchars($doc['title']) ?></h3>
            <p>Author: <?= htmlspecialchars($doc['author']) ?> | Category: <?= htmlspecialchars($doc['category']) ?></p>
            <a href="download.php?file=<?= urlencode($doc['file_path'] ?? '') ?>" class="btn"> Download</a>
            <a href="uploads/<?= urlencode($doc['file_path'] ?? '') ?>"target="_blank" class="btn btn-secondary"> Read PDF</a>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>