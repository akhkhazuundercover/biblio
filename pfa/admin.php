<?php
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
$docs = $pdo->query("SELECT * FROM documents")->fetchAll();
$users = $pdo->query("SELECT id, name, email, role FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link rel="stylesheet" href="assets/css/styleo.css">
<button id="theme-toggle" class="theme-btn">🌙</button> <script src="assets/js/silmokh.js"></script> <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Admin Dashboard</h1>
        <div>Admin: <?= htmlspecialchars($_SESSION['user_name']) ?> | <a href="logout.php">Logout</a></div>
    </header>
    <div class="admin-menu">
        <a href="manage_users.php" class="btn" >Users</a>
        <a href="manage_loans.php" class="btn">Loans</a>
    </div>
    <?php foreach ($docs as $doc): ?>
        <div class="doc-card">
            <h3><?= htmlspecialchars($doc['title']) ?></h3>
            <p><?= htmlspecialchars($doc['author']) ?> | <?= htmlspecialchars($doc['category']) ?> | <?= htmlspecialchars($doc['added_by']) ?></p>
            <a href="uploads/<?= urlencode($doc['file_path'] ?? '') ?>"target="_blank" class="btn btn-secondary"> Read PDF</a>
            <a href="download.php?file=<?= urlencode($doc['file_path'] ?? '') ?>" class="btn"> Download</a>
            <a href="upload.php" class="btn">+ Upload New Document</a>
            <a href="delete.php?id=<?= $doc['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete document?')">Delete</a>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>