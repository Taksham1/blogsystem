<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    $short_description = trim($_POST['short_description']);
    $content = trim($_POST['content']);
    
    $image = $blog['image']; // retain old image by default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        } else {
            $error = "Invalid image format.";
        }
    }
    
    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE blogs SET title=?, short_description=?, content=?, image=?, category_id=? WHERE id=?");
        if ($stmt->execute([$title, $short_description, $content, $image, $category_id, $id])) {
            $_SESSION['msg'] = "Blog updated successfully!";
            header("Location: index.php");
            exit;
        } else {
            $error = "Failed to update blog.";
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog - EduBlog Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
</head>
<body>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Edu<span>Blog</span> Admin</h2>
        <ul>
            <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="add.php"><i class="fas fa-plus"></i> Add Blog</a></li>
            <li><a href="../index.php" target="_blank"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php" style="color: #F87171;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>
    
    <main class="admin-main">
        <div class="admin-header">
            <h1>Edit Blog</h1>
            <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <div style="background: var(--white); padding: 30px; border-radius: var(--radius); box-shadow: var(--shadow);">
            <form method="POST" enctype="multipart/form-data">
                <div class="filter-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($blog['title']) ?>" required>
                </div>
                
                <div class="filter-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $blog['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>Current Image</label>
                    <?php if(!empty($blog['image']) && !str_starts_with($blog['image'], 'default_')): ?>
                        <div><img src="../uploads/<?= $blog['image'] ?>" width="150" style="border-radius:8px; margin-bottom: 10px;"></div>
                    <?php else: ?>
                        <p>No custom image uploaded.</p>
                    <?php endif; ?>
                    <label>Upload New Image (Leave empty to keep current)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <div class="filter-group">
                    <label>Short Description (Excerpt)</label>
                    <textarea name="short_description" class="form-control" rows="3" required><?= htmlspecialchars($blog['short_description']) ?></textarea>
                </div>
                
                <div class="filter-group">
                    <label>Content</label>
                    <textarea name="content" id="editor" class="form-control" rows="10" required><?= htmlspecialchars($blog['content']) ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Blog</button>
            </form>
        </div>
    </main>
</div>

<script>
    CKEDITOR.replace('editor');
</script>
</body>
</html>
