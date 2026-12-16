<?php
require 'auth_check.php'; 
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, Image FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['Image'])) {
            $path = __DIR__ . '/uploads/' . basename($record['Image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It might be linked to other data.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course - LearnNest</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .confirm-container { max-width: 500px; margin: 80px auto; background: white; padding: 40px; border-radius: 11px; border: 1px solid #e2ebe6; text-align: center; }
        .confirm-container h2 { margin-bottom: 20px; color: #c62828; }
        .confirm-container p { margin-bottom: 25px; font-size: 16px; }
        .error { background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .btn-group { display: flex; justify-content: center; gap: 15px; }
        .btn-delete { background-color: #c62828; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        .btn-delete:hover { background-color: #b71c1c; }
        .btn-cancel { background-color: #e2ebe6; color: #263b35; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .btn-cancel:hover { background-color: #d1deda; }
    </style>
</head>
<body>
    <header>
        <div class="logo">LearnNest</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="confirm-container">
        <h2>⚠️ Confirm Deletion</h2>
        
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to permanently delete <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>
        
        <form method="post" class="btn-group">
            <button type="submit" class="btn-delete">Yes, delete it</button>
            <a href="index.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>