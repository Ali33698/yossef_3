<?php
require_once __DIR__ . '/../config/database.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        post_id INT NOT NULL,
        author_name VARCHAR(100) NOT NULL,
        author_email VARCHAR(100) NOT NULL,
        content TEXT NOT NULL,
        status ENUM('pending', 'approved') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sql);
    echo "Comments table created successfully!";
    
    // Add some test data
    $sql = "INSERT INTO comments (post_id, author_name, author_email, content, status) 
            SELECT 
                id as post_id,
                'Test User',
                'test@example.com',
                'This is a test comment for the post.',
                'pending'
            FROM posts 
            LIMIT 1";
    
    $pdo->exec($sql);
    echo "\nTest comment added successfully!";
    
} catch(PDOException $e) {
    die("Error creating table: " . $e->getMessage());
}
?>