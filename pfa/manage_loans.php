<?php
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
$loans = $pdo->query("SELECT loans.*, users.name as user_name, documents.title as doc_title 
                      FROM loans 
                      JOIN users ON loans.user_id = users.id 
                      JOIN documents ON loans.document_id = documents.id
                      ORDER BY loan_date DESC")->fetchAll();
?>
<div class="container">
    <style>
        
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.page-header h1 {
    font-size: 24px;
    font-weight: 600;
}

.back-link {
    text-decoration: none;
    font-size: 14px;
    color: #4f46e5;
    font-weight: 500;
}

.back-link:hover {
    text-decoration: underline;
}

.table-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #eef2f7;
    overflow-x: auto;
}
.styled-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}


.styled-table thead {
    background: #f9fafb;
}

.styled-table th {
    text-align: left;
    padding: 12px;
    font-weight: 600;
    color: #374151;
}


.styled-table td {
    padding: 12px;
    border-top: 1px solid #f1f5f9;
    color: #4b5563;
}

.styled-table tbody tr:hover {
    background: #f9fafb;
}


.badge {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}


.badge.pending {
    background: #fee2e2;
    color: #b91c1c;
}
    </style>
    <header class="page-header">
        <h1>Loan Monitoring</h1>
        <a href="admin.php" class="back-link">← Admin Panel</a>
    </header>

    <div class="table-card">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Document</th>
                    <th>Loan Date</th>
                    <th>Return Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($loans as $loan): ?>
                <tr>
                    <td><?= htmlspecialchars($loan['user_name']) ?></td>
                    <td><?= htmlspecialchars($loan['doc_title']) ?></td>
                    <td><?= $loan['loan_date'] ?></td>
                    <td>
                        <?= $loan['return_date'] 
                            ? htmlspecialchars($loan['return_date']) 
                            : '<span class="badge pending">Not returned</span>' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>