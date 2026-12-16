<?php
require 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';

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

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

$cat_stmt = $pdo->prepare('SELECT CategoryID, CategoryName FROM Category');
$cat_stmt->execute();
$allCategories = $cat_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnNest - Online Learning Platform</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .search-bar { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
        .search-bar input, .search-bar select { padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        .search-bar button { padding: 8px 15px; background: #21856b; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .pagination { margin-top: 30px; text-align: center; }
        .pagination a { display: inline-block; padding: 8px 12px; margin: 0 5px; background: white; border: 1px solid #e2ebe6; border-radius: 5px; text-decoration: none; color: #263b35; font-weight: bold; }
        .pagination a.active { background: #21856b; color: white; border-color: #21856b; }
        .pagination a:hover { background: #dcefe8; }
    </style>
</head>
<body>

    <header>
        <div class="logo">LearnNest</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="font-size: 14px; color: #21856b; font-weight: bold;">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="page-container">
        <main>
            <section class="section" id="courses">
                <h2>Explore Our Courses</h2>
                
                <form method="get" action="index.php" class="search-bar">
                    <input type="search" name="q" placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
                    <select name="filter">
                        <option value="">All Categories</option>
                        <?php foreach ($allCategories as $cat): ?>
                            <option value="<?= $cat['CategoryID'] ?>" <?= $filter == $cat['CategoryID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['CategoryName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php" style="font-size: 14px; color: #21856b; margin-left: 10px;">Reset</a>
                </form>

                <div class="course-container">
                    <?php if (!$featuredCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card">
                            <?php if (!empty($course["Image"])): ?>
                                <?php 
                                    $imgSrc = $course["Image"];
                                    if (strpos($imgSrc, 'http') !== 0) {
                                        $imgSrc = 'uploads/' . $imgSrc;
                                    }
                                ?>
                                <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($course["AltText"] ?? '') ?>">
                            <?php endif; ?>
                            <div class="card-info">
                                <h3><?= htmlspecialchars($course["Title"]) ?></h3>
                                <p><?= htmlspecialchars($course["Description"]) ?></p>
                                <p>
                                    Category: <?= htmlspecialchars($course["CategoryName"] ?? 'None') ?><br>
                                    Level: <?= htmlspecialchars($course["Level"] ?? 'None') ?><br>
                                    Length: <?= formatDuration($course["Length"]) ?>
                                </p>
                                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a> | 
                                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php
                        for ($i = 1; $i <= $totalPages; $i++) {
                            $linkParams = ['page' => $i];
                            if ($search !== '') $linkParams['q'] = $search;
                            if ($filter !== '') $linkParams['filter'] = $filter;
                            $url = 'index.php?' . http_build_query($linkParams);
                            $activeClass = ($i === $page) ? 'active' : '';
                            echo '<a href="' . htmlspecialchars($url) . '" class="' . $activeClass . '">' . $i . '</a> ';
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="section">
                <h2>Course at a Glance</h2>
                <p class="description">A quick list of all available courses.</p>
                <div class="resource-card">
                    <ul>
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Total study time: <?= $totalWeeks ?> weeks</strong></p>
                </div>
            </section>

            <section class="section" id="resources">
                <h2>Study Resources</h2>
                <p class="description">
                    Find useful materials to make learning easier.
                </p>

                <div class="resource-container">
                    <article class="resource-card">
                        <h3>📘 Study Materials</h3>
                        <p>Find helpful notes and learning materials for different subjects.</p>
                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">View Materials →</a>
                    </article>

                    <article class="resource-card">
                        <h3>📚 Digital Library</h3>
                        <p>Explore free online textbooks and educational reading materials.</p>
                        <a href="https://openstax.org/" target="_blank" rel="noopener noreferrer">Visit Library →</a>
                    </article>

                    <article class="resource-card">
                        <h3>💻 Coding Practice</h3>
                        <p>Improve your programming skills through practical coding exercises.</p>
                        <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">Start Learning →</a>
                    </article>

                    <article class="resource-card">
                        <h3>📝 Exam Preparation</h3>
                        <p>Use revision guides and practice materials to prepare for examinations.</p>
                        <a href="https://www.bbc.co.uk/bitesize" target="_blank" rel="noopener noreferrer">Explore Guides →</a>
                    </article>
                </div>
            </section>

        </main>

        <aside>
            <section class="side-card">
                <h3>📣 Latest Updates</h3>
                <article>
                    <h4>Welcome to LearnNest</h4>
                    <p>Start exploring our courses and learning materials.</p>
                </article>
                <article>
                    <h4>New Resources Added</h4>
                    <p>Check out the latest study resources available.</p>
                </article>
            </section>

            <section class="side-card">
                <h3>⭐ Learning Tips</h3>
                <ul>
                    <li>Create a study timetable.</li>
                    <li>Set achievable goals.</li>
                    <li>Take short breaks.</li>
                    <li>Review your notes.</li>
                    <li>Practise every day.</li>
                </ul>
            </section>

            <section class="side-card">
                <h3>Helpful Websites</h3>
                <ul>
                    <li><a href="https://www.coursera.org/" target="_blank" rel="noopener noreferrer">Coursera</a></li>
                    <li><a href="https://www.edx.org/" target="_blank" rel="noopener noreferrer">edX</a></li>
                    <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a></li>
                    <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a></li>
                </ul>
            </section>

            <figure class="side-image">
                <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500" alt="Books and study materials on a desk">
                <figcaption>Make time for learning every day.</figcaption>
            </figure>
        </aside>
    </div>

    <footer id="about">
        <div class="footer-container">
            <div>
                <h2>LearnNest</h2>
                <p>A place to explore knowledge, develop skills and achieve learning goals.</p>
            </div>
            <div>
                <h3>Navigation</h3>
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#media">Media</a>
            </div>
            <div>
                <h3>Contact Us</h3>
                <p>Email: hello@learnnest.com</p>
                <p>Keep learning and growing!</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 LearnNest. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>