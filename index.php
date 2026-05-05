<?php
require_once 'config/database.php';

// Fetch categories for filter
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Management System</title>
    <!-- Use Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">Edu<span>Blog</span></a>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="admin/login.php" class="btn btn-outline">Admin Panel</a></li>
        </ul>
    </div>
</nav>

<header class="hero">
    <div class="hero-content">
        <h1>Discover Latest Updates & Insights</h1>
        <p>Stay updated with the newest admit cards, results, tech news, and more.</p>
        
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Search for blogs...">
            <button id="searchBtn"><i class="fas fa-search"></i></button>
        </div>
    </div>
</header>

<main class="container main-content">
    <aside class="sidebar">
        <div class="filter-card">
            <h3><i class="fas fa-filter"></i> Filters</h3>
            
            <div class="filter-group">
                <label>Category</label>
                <select id="categoryFilter" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['id']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Date Range</label>
                <select id="dateFilter" class="form-control">
                    <option value="">Any Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
        </div>
    </aside>

    <section class="blog-grid" id="blogContainer">
        <!-- Blogs will be loaded here via AJAX -->
        <div class="loader" id="loader">
            <div class="spinner"></div>
            <p>Loading blogs...</p>
        </div>
    </section>
</main>

<footer>
    <div class="container text-center">
        <p>&copy; <?= date('Y') ?> EduBlog. All Rights Reserved.</p>
    </div>
</footer>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/script.js"></script>
</body>
</html>
