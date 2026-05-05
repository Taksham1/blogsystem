<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id WHERE b.id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    header("Location: index.php");
    exit;
}

$imgUrl = '';
if (empty($blog['image'])) {
    $imgUrl = 'https://via.placeholder.com/800x400?text=' . urlencode('No Image');
} else {
    if (strpos($blog['image'], 'default_') === 0) {
        $imgUrl = 'https://via.placeholder.com/800x400?text=' . urlencode($blog['category_name']);
    } else {
        $imgUrl = 'uploads/' . htmlspecialchars($blog['image']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($blog['title']) ?> - EduBlog</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">Edu<span>Blog</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="admin/login.php" class="btn btn-outline">Admin Panel</a></li>
        </ul>
    </div>
</nav>

<header class="detail-header">
    <div class="container">
        <div class="category-badge" style="display:inline-block; margin-bottom:15px;"><?= htmlspecialchars($blog['category_name']) ?></div>
        <h1 class="detail-title"><?= htmlspecialchars($blog['title']) ?></h1>
        <div class="detail-meta">
            <span><i class="far fa-calendar-alt"></i> <?= date('F d, Y', strtotime($blog['created_at'])) ?></span>
        </div>
    </div>
</header>

<main class="container">
    <div class="detail-content">
        <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($blog['title']) ?>" class="detail-image">
        
        <div class="blog-body">
            <!-- Output raw content as it may contain HTML from rich text editor -->
            <?= $blog['content'] ?>
        </div>
        
        <div style="margin-top: 50px; border-top: 1px solid var(--gray-light); padding-top: 20px;">
            <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Blogs</a>
        </div>
    </div>
</main>

<footer>
    <div class="container text-center">
        <p>&copy; <?= date('Y') ?> EduBlog. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
