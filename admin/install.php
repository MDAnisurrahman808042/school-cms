<?php
// admin/install.php
echo "<h2>🚀 School CMS Installer</h2>";

$host = 'localhost';
$dbname = 'school_cms';
$username = 'root';
$password = '';

try {
    // Connect without database
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "<p style='color:green;'>✅ Database '$dbname' created!</p>";
    
    // Select database
    $pdo->exec("USE `$dbname`");
    
    // SQL to create tables
    $sql = "
    CREATE TABLE IF NOT EXISTS `users` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `username` varchar(100) NOT NULL,
      `password` varchar(255) NOT NULL,
      `full_name` varchar(200) NOT NULL,
      `email` varchar(200) NOT NULL,
      `role` enum('admin','editor','author','subscriber') DEFAULT 'subscriber',
      `avatar` varchar(255) DEFAULT NULL,
      `last_login` datetime DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `username` (`username`),
      UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `role`) 
    VALUES ('admin', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@school.com', 'admin');
    
    CREATE TABLE IF NOT EXISTS `settings` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `key` varchar(100) NOT NULL,
      `value` text,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `key` (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    INSERT INTO `settings` (`key`, `value`) VALUES 
    ('site_name', 'School CMS'),
    ('site_logo', 'logo.svg'),
    ('site_email', 'info@school.com'),
    ('site_phone', '+880123456789'),
    ('site_address', 'Dhaka, Bangladesh');
    
    CREATE TABLE IF NOT EXISTS `teachers` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(200) NOT NULL,
      `designation` varchar(200) DEFAULT NULL,
      `bio` text,
      `image` varchar(255) DEFAULT NULL,
      `phone` varchar(50) DEFAULT NULL,
      `email` varchar(200) DEFAULT NULL,
      `facebook` varchar(255) DEFAULT NULL,
      `linkedin` varchar(255) DEFAULT NULL,
      `status` enum('active','inactive') DEFAULT 'active',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `students` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(200) NOT NULL,
      `class` varchar(50) NOT NULL,
      `roll` varchar(50) DEFAULT NULL,
      `image` varchar(255) DEFAULT NULL,
      `year` varchar(20) DEFAULT NULL,
      `status` enum('active','inactive') DEFAULT 'active',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `notices` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `description` text,
      `file` varchar(255) DEFAULT NULL,
      `status` enum('active','inactive') DEFAULT 'active',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `blogs` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `content` text,
      `image` varchar(255) DEFAULT NULL,
      `author` varchar(100) DEFAULT NULL,
      `status` enum('published','draft') DEFAULT 'published',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `gallery` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) DEFAULT NULL,
      `image` varchar(255) NOT NULL,
      `type` enum('image','video') DEFAULT 'image',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `sliders` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) DEFAULT NULL,
      `image` varchar(255) NOT NULL,
      `link` varchar(255) DEFAULT NULL,
      `status` enum('active','inactive') DEFAULT 'active',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `committee_members` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(200) NOT NULL,
      `designation` varchar(200) DEFAULT NULL,
      `image` varchar(255) DEFAULT NULL,
      `phone` varchar(50) DEFAULT NULL,
      `email` varchar(200) DEFAULT NULL,
      `facebook` varchar(255) DEFAULT NULL,
      `linkedin` varchar(255) DEFAULT NULL,
      `join_date` date DEFAULT NULL,
      `tenure_end` date DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `messages` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(200) NOT NULL,
      `email` varchar(200) NOT NULL,
      `phone` varchar(50) DEFAULT NULL,
      `message` text NOT NULL,
      `status` enum('read','unread') DEFAULT 'unread',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    
    CREATE TABLE IF NOT EXISTS `activity_logs` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `user_id` int(11) DEFAULT NULL,
      `username` varchar(100) DEFAULT NULL,
      `action` varchar(255) NOT NULL,
      `ip_address` varchar(50) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    
    // Execute SQL
    $pdo->exec($sql);
    echo "<p style='color:green;'>✅ All tables created successfully!</p>";
    
    echo "<div style='padding:20px;background:#d4edda;border-radius:8px;margin-top:20px;'>";
    echo "<h3 style='color:#155724;'>✅ Installation Complete!</h3>";
    echo "<p><strong>Default Admin Login:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<a href='login.php' style='display:inline-block;padding:10px 20px;background:#28a745;color:#fff;text-decoration:none;border-radius:5px;'>Go to Login</a>";
    echo "</div>";
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>