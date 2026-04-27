<?php
require 'config.php'; 

if (isset($_POST['loan_id'])) {
    $loan_id = (int)$_POST['loan_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM loans WHERE id = ?");
        $stmt->execute([$loan_id]);

        header("Location: manage_loans.php");
        exit;
    } catch (PDOException $e) {
        die("Delete failed: " . $e->getMessage());
    }
} else {
    die("Invalid request");
}
?>