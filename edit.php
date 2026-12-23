<?php
require 'auth_check.php';
require 'connect.php';
require 'blade.php';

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

echo $blade->run('edit', [
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'alttext' => $alttext,
    'length' => $length,
    'categoryid' => $categoryid,
    'categories' => $categories,
    'record' => $record,
]);