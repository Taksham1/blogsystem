<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=blog_system', 'root', '');
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $stmt->execute([$hash]);
    echo "Password updated successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
