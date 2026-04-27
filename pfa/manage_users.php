<?php
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
$message = '';
// Add user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $email = $_POST['email'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $password = password_hash('password', PASSWORD_DEFAULT); // default pass
    $stmt = $pdo->prepare("INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$email, $password, $name, $role]);
        $message = "User added (password = 'password')";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    header('Location: manage_users.php');
    exit;
}
$users = $pdo->query("SELECT id, name, email, role FROM users")->fetchAll();
?>
<div class="container">
<style>

.grid {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 20px;
}


.card {
    background: #ffffff;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #eef2f7;
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.back-link {
    text-decoration: none;
    color: #4f46e5;
    font-weight: 500;
}
.alert {
    background: #e0f2fe;
    color: #0369a1;
    padding: 10px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}


.form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.form input,
.form select {
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

.form input:focus,
.form select:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
}
/* min yahbt citron ki tsalm 3la tonton ;} */
.btn {
    padding: 10px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: white;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    transition: 0.2s;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(79,70,229,0.3);
}

.btn.small {
    padding: 6px 10px;
    font-size: 12px;
}

/* Danger */
.btn-danger {
    background: #ef4444;
}

/* a Table - marie kalthoum  */
.table-wrapper {
    overflow-x: auto;
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.styled-table th,
.styled-table td {
    padding: 10px;
    border-top: 1px solid #f1f5f9;
}

.styled-table th {
    text-align: left;
    background: #f9fafb;
}

.role {
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
}

.role.admin {
    background: #fee2e2;
    color: #b91c1c;
}

.role.enseignant {
    background: #e0f2fe;
    color: #0369a1;
}

.role.etudiant {
    background: #dcfce7;
    color: #166534;
}

@media (max-width: 800px) {
    .grid {
        grid-template-columns: 1fr;
    }
}
    </style>
    <header class="page-header">
        <h1>Manage Users</h1>
        <a href="admin.php" class="back-link">← Admin Panel</a>
    </header>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="grid">

        <!-- Add User -->
        <div class="card">
            <h2>Add New User</h2>
            <form method="post" class="form">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>

                <select name="role">
                    <option value="etudiant">Student</option>
                    <option value="enseignant">Teacher</option>
                    <option value="admin">Admin</option>
                </select>

                <button type="submit" name="add_user" class="btn">Add User</button>
            </form>
        </div>

        <!-- User List -->
        <div class="card">
            <h2>Existing Users</h2>

            <div class="table-wrapper">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="role <?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                            <td>
                                <a href="?delete=<?= $u['id'] ?>" 
                                   class="btn btn-danger small"
                                   onclick="return confirm('Delete user?')">
                                   Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>