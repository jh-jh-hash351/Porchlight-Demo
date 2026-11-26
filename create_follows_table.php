<?php
/**
 * One-time migration: creates the `follows` table if it doesn't exist.
 * Visit this page once at: http://localhost/porchlight/create_follows_table.php
 * Then delete this file.
 */
require_once __DIR__ . '/includes/db.php';

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS follows (
            follower_id  INT NOT NULL,
            following_id INT NOT NULL,
            created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (follower_id, following_id),
            FOREIGN KEY (follower_id)  REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    echo '<p style="color:green;font-size:18px;">✅ <strong>follows</strong> table created (or already existed). You can delete this file now.</p>';
} catch (PDOException $e) {
    echo '<p style="color:red;font-size:18px;">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>
