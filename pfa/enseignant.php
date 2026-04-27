<?php
require_once 'config.php';

if (!isset($_SESSION)) {
    session_start();
}

$allowedRoles = ['enseignant']; 

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowedRoles)) {
    header('Location: login.php');
    exit;
}

$docs = $pdo->query("SELECT * FROM documents ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Panel</title>
    <link rel="stylesheet" href="assets/css/styleens.css">
    <button id="theme-toggle" class="theme-btn">🌙</button> <script src="assets/js/silmokh.js"></script> <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Teacher </h1>
        <div>
            Welcome <?= htmlspecialchars($_SESSION['user_name']) ?> |
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <div class="admin-bar">
        <a href="upload.php" class="btn">+ Upload New Document</a>
    </div>

    <h2>All Documents</h2>

    <?php foreach ($docs as $doc): ?>
        <div class="doc-card">
            <h3><?= htmlspecialchars($doc['title']) ?></h3>
            <p><?= htmlspecialchars($doc['author']) ?> | <?= htmlspecialchars($doc['category']) ?></p>
            <a href="download.php?file=<?= urlencode($doc['file_path'] ?? '') ?>" class="btn"> Download</a>
            <a href="uploads/<?= urlencode($doc['file_path'] ?? '') ?>"target="_blank" class="btn btn-secondary"> Read PDF</a>
            <a href="delete.php?id=<?= $doc['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete document?')"> Delete</a>
        </div>
    <?php endforeach; ?>

</div>

</body>
</html>