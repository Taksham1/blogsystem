<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Fetch image to delete from server if needed
    $stmt = $pdo->prepare("SELECT image FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();
    
    if ($blog) {
        if (!empty($blog['image']) && !str_starts_with($blog['image'], 'default_')) {
            $img_path = '../uploads/' . $blog['image'];
            if (file_exists($img_path)) {
                unlink($img_path);
            }
        }
        
        $del = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        if ($del->execute([$id])) {
            $_SESSION['msg'] = "Blog deleted successfully.";
        }
    }
}

header("Location: index.php");
exit;
