<?php
require 'auth_check.php'; 
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$cat_stmt = $pdo->prepare('SELECT CategoryID, CategoryName, Level FROM Category');
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll();

$errors = [];
$title = $record['Title'];
$description = $record['Description'];
$alttext = $record['AltText'];
$length = $record['Length'];
$categoryid = $record['CategoryID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alttext = trim($_POST['alttext'] ?? '');
    $length = trim($_POST['length'] ?? '');
    $categoryid = $_POST['categoryid'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (mb_strlen($description) > 1000) {
        $errors[] = 'Description must be 1000 characters or fewer.';
    }
    if (mb_strlen($alttext) > 150) {
        $errors[] = 'Alt text must be 150 characters or fewer.';
    }
    if ($length === '' || filter_var($length, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Length must be a valid whole number.';
    }
    if ($categoryid === '') {
        $errors[] = 'Please select a category.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course 
                 SET Title = :title, Description = :description, Image = COALESCE(:image, Image), AltText = :alttext, Length = :length, CategoryID = :categoryid 
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alttext' => $alttext,
                'length' => $length,
                'categoryid' => $categoryid,
                'id' => $id
            ]);
            
            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - LearnNest</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 11px; border: 1px solid #e2ebe6; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
        .errors { background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; margin-bottom: 20px; list-style-position: inside; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #21856b; font-weight: bold; }
        .current-image { display: block; max-width: 150px; margin-top: 10px; border-radius: 5px; }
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

    <div class="form-container">
        <a href="index.php" class="back-link">← Back to Courses</a>
        <h2>Edit Course</h2>

        <?php if ($errors): ?>
            <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Course Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <div class="form-group">
                <label for="categoryid">Category</label>
                <select id="categoryid" name="categoryid" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['CategoryID'] ?>" <?= $categoryid == $cat['CategoryID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['CategoryName']) ?> (<?= htmlspecialchars($cat['Level']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="length">Length (in weeks)</label>
                <input type="number" id="length" name="length" value="<?= htmlspecialchars($length) ?>" required>
            </div>

            <div class="form-group">
                <label for="alttext">Image Alt Text</label>
                <input type="text" id="alttext" name="alttext" value="<?= htmlspecialchars($alttext) ?>">
            </div>

            <div class="form-group">
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
                <?php if (!empty($record['Image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($record['Image']) ?>" alt="Current Image" class="current-image">
                <?php endif; ?>
            </div>

            <button type="submit" class="main-button">Save Changes</button>
        </form>
    </div>
</body>
</html>