<?php
require 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';
require 'blade.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.CategoryID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.*, cat.CategoryName, cat.Level'
     . ' FROM Course c LEFT JOIN Category cat ON c.CategoryID = cat.CategoryID'
     . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$featuredCourses = $stmt->fetchAll();

$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

$cat_stmt = $pdo->prepare('SELECT CategoryID, CategoryName FROM Category');
$cat_stmt->execute();
$allCategories = $cat_stmt->fetchAll();

echo $blade->run('index', [
    'search' => $search,
    'filter' => $filter,
    'page' => $page,
    'totalPages' => $totalPages,
    'featuredCourses' => $featuredCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks,
    'allCategories' => $allCategories,
]);