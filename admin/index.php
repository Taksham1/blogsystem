<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT b.*, c.name as category_name FROM blogs b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.created_at DESC");
$blogs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - EduBlog</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Edu<span>Blog</span> Admin</h2>
        <ul>
            <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="add.php"><i class="fas fa-plus"></i> Add Blog</a></li>
            <li><a href="../index.php" target="_blank"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php" style="color: #F87171;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1>Manage Blogs</h1>
            <a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Blog</a>
        </div>
        
        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($blogs) > 0): ?>
                        <?php foreach($blogs as $blog): ?>
                            <tr>
                                <td><?= $blog['id'] ?></td>
                                <td>
                                    <?php 
                                        $img = !empty($blog['image']) && !str_starts_with($blog['image'], 'default_') 
                                            ? '../uploads/'.$blog['image'] 
                                            : 'https://via.placeholder.com/50x50';
                                    ?>
                                    <img src="<?= $img ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                </td>
                                <td><?= htmlspecialchars($blog['title']) ?></td>
                                <td><span class="category-badge" style="margin:0; padding: 3px 8px;"><?= htmlspecialchars($blog['category_name']) ?></span></td>
                                <td><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                                <td class="action-btns">
                                    <a href="edit.php?id=<?= $blog['id'] ?>" class="btn-outline" style="padding: 5px 10px; font-size: 14px;"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="delete.php?id=<?= $blog['id'] ?>" class="btn-danger" style="padding: 5px 10px; font-size: 14px;" onclick="return confirm('Are you sure you want to delete this blog?');"><i class="fas fa-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center;">No blogs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
