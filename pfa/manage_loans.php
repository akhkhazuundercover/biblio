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

$users = $pdo->query("SELECT id, name FROM users ORDER BY name")->fetchAll();
$documents = $pdo->query("SELECT id, title FROM documents ORDER BY title")->fetchAll();
?>

<div class="container">
   <link rel="stylesheet" href="assets/css/styliso.css">
    <header class="page-header">
        <h1>Loan Monitoring</h1>
        <div>
            <a href="admin.php" class="back-link">← Admin Panel </a>
            <button class="btn btn-primary" onclick="showAddLoanModal()"> Add New Loan </button>
        </div>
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
                <td><?= htmlspecialchars($loan['loan_date']) ?></td>
                <td><?= $loan['return_date'] ? htmlspecialchars($loan['return_date']) : 'Not set' ?></td>
                <td>
                    <form method="POST" action="delete_loan.php" style="display:inline;" 
                        onsubmit="return confirm('Are you sure you want to delete this loan? This action cannot be undone.');">
                        <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                        <button type="submit" style="background:#dc3545;color:white;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;">
                            Delete Loan
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div id="addLoanModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Loan</h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        
        <form id="addLoanForm" method="POST" action="add_loan.php">
            <div class="form-group">
                <label for="user_id">User</label>
                <select name="user_id" id="user_id" required>
                    <option value="">Select User</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="document_id">Document</label>
                <select name="document_id" id="document_id" required>
                    <option value="">Select Document</option>
                    <?php foreach ($documents as $doc): ?>
                        <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="loan_date">Loan Date</label>
                <input type="date" name="loan_date" id="loan_date" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="return_date">Expected Return Date (Optional)</label>
                <input type="date" name="return_date" id="return_date">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Add Loan</button>
        </form>
    </div>
</div>

<script>
function showAddLoanModal() {
    document.getElementById('addLoanModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('addLoanModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('addLoanModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}
</script>