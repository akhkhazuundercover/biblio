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
    <link rel="stylesheet" href="assets/css/styliso.css">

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