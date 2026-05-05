<?php
require_once 'config/database.php';

header('Content-Type: application/json');

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$date = isset($_GET['date']) ? $_GET['date'] : '';

$query = "SELECT b.*, c.name as category_name FROM blogs b 
          LEFT JOIN categories c ON b.category_id = c.id 
          WHERE 1=1";
$params = [];

if ($search !== '') {
    $query .= " AND (b.title LIKE ? OR b.short_description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category > 0) {
    $query .= " AND b.category_id = ?";
    $params[] = $category;
}

if ($date === 'today') {
    $query .= " AND DATE(b.created_at) = CURDATE()";
} elseif ($date === 'week') {
    $query .= " AND YEARWEEK(b.created_at, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($date === 'month') {
    $query .= " AND MONTH(b.created_at) = MONTH(CURDATE()) AND YEAR(b.created_at) = YEAR(CURDATE())";
}

$query .= " ORDER BY b.created_at DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $blogs = $stmt->fetchAll();
    
    // Format dates and image paths
    foreach ($blogs as &$blog) {
        $blog['formatted_date'] = date('M d, Y', strtotime($blog['created_at']));
        // Assume default image if none or empty
        if (empty($blog['image'])) {
            $blog['image_url'] = 'https://via.placeholder.com/800x400?text=No+Image';
        } else {
            $blog['image_url'] = 'uploads/' . htmlspecialchars($blog['image']);
        }
    }
    
    echo json_encode(['status' => 'success', 'data' => $blogs]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
}
?>
