<?php
require_once 'config.php';

if (!isset($_SESSION)) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? '';

    $allowedRoles = ['admin', 'enseignant', 'etudiant'];

    if (in_array($role, $allowedRoles)) {
        header('Location: ' . $role . '.php');
        exit;
    } else {
        session_destroy();
        header('Location: login.php');
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        $role = $user['role'];

        $allowedRoles = ['admin', 'enseignant', 'etudiant'];

        if (!in_array($role, $allowedRoles)) {
            die("Invalid role in database");
        }

        $_SESSION['role'] = $role;

        header('Location: ' . $role . '.php');
        exit;

    } else {
        $error = 'Invalid email or password';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <button id="theme-toggle" class="theme-btn">🌙</button>
    <script src="assets/js/silmokh.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-box">
    <h2>📘 Bibliothèque Universitaire en Ligne Login</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn hover" type="submit">Login</button>
    </form>

</body>
</html>