<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
    echo "MYSQL_CONNECTED\n";
    
    // Read the SQL file
    $sql = file_get_contents('database.sql');
    
    // Execute the SQL
    $pdo->exec($sql);
    echo "DATABASE_SETUP_SUCCESS\n";
    
} catch (PDOException $e) {
    echo "MYSQL_ERROR: " . $e->getMessage() . "\n";
}
