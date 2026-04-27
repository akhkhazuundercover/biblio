<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? null;
    $document_id = $_POST['document_id'] ?? null;
    $loan_date = $_POST['loan_date'] ?? null;
    $return_date = $_POST['return_date'] ?? null;

    if ($user_id && $document_id && $loan_date) {
        $stmt = $pdo->prepare("INSERT INTO loans (user_id, document_id, loan_date, return_date) 
                               VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $document_id, $loan_date, $return_date ?: null]);

        header('Location: manage_loans.php?success=1'); 
        exit;
    }
}

header('Location: manage_loans.php?error=1');
exit;