<?php
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] == 'etudiant') {
    die('Access denied');
}
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM documents WHERE id = ?");
$stmt->execute([$id]);
header('Location: admin.php');
exit;