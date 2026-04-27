<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['enseignant', 'admin'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        die("Erreur lors de l'upload du fichier");
    }

    if (!isset($_POST['titre'], $_POST['categorie'], $_POST['author'])) {
        die("Champs manquants");
    }

    $file = $_FILES['file'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
        die("Seuls les fichiers PDF sont autorisés");
    }

    $fileName = time() . '_' . basename($file['name']);
    $target = __DIR__ . '/uploads/' . $fileName;

    if (move_uploaded_file($file['tmp_name'], $target)) {

        $stmt = $pdo->prepare("
            INSERT INTO documents (title, author, category, file_path, added_by)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $_POST['titre'],
            $_POST['author'],          
            $_POST['categorie'],
            $fileName,
            $_SESSION['user_id']
        ]);

        $role = $_SESSION['role'] ?? 'login';
        header("Location: " . $role . ".php");
        exit;

    } else {
        die("Erreur lors du déplacement du fichier");
    }
}
?>

<div class="upload-container">
    <style>
        .upload-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 60px;
        }

        .upload-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.08);
            border: 1px solid #eef2f7;
            transition: all 0.25s ease;
        }

        .upload-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 45px rgba(0,0,0,0.12);
        }

        .upload-card h2 {
            margin-bottom: 25px;
            font-size: 22px;
            font-weight: 600;
            color: #1f2937;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 13px;
            margin-bottom: 6px;
            color: #6b7280;
            font-weight: 500;
        }

        .form-group input {
            padding: 11px 13px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
        }

        .file-input input {
            padding: 8px;
            background: #f9fafb;
            cursor: pointer;
        }

        .btn {
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: none;
            font-size: 15px;
            font-weight: 500;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79,70,229,0.3);
        }
    </style>

    <form method="POST" enctype="multipart/form-data" class="upload-card">

        <h2>Upload Document</h2>

        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="titre" placeholder="Ex: Algorithm Notes" required>
        </div>

        <div class="form-group">
            <label>Auteur</label>
            <input type="text" name="author" 
                   value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" 
                   placeholder="Nom de l'auteur " required>
        </div>

        <div class="form-group">
            <label>Catégorie</label>
            <input type="text" name="categorie" placeholder="Ex: Informatique" required>
        </div>

        <div class="form-group file-input">
            <label>Fichier PDF</label>
            <input type="file" name="file" accept=".pdf" required>
        </div>

        <button type="submit" class="btn">Upload Document</button>

    </form>
</div>