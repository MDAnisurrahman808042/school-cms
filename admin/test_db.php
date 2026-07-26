<?php
// admin/test_db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Database Connection Test</h2>";

// ============================================
// METHOD 1: Using config files
// ============================================
echo "<h3>Method 1: Using config files</h3>";

if (file_exists(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
    echo "<p style='color:green;'>✅ database.php loaded!</p>";
} else {
    echo "<p style='color:red;'>❌ database.php not found!</p>";
}

if (file_exists(__DIR__ . '/../config/functions.php')) {
    require_once __DIR__ . '/../config/functions.php';
    echo "<p style='color:green;'>✅ functions.php loaded!</p>";
} else {
    echo "<p style='color:red;'>❌ functions.php not found!</p>";
}

echo "<hr>";

// ============================================
// METHOD 2: Direct connection test
// ============================================
echo "<h3>Method 2: Direct connection</h3>";

$host = 'localhost';
$dbname = 'school_cms';
$username = 'root';
$password = '';

try {
    $test_pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $test_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color:green;'>✅ Connected to database: <strong>$dbname</strong></p>";
    
    // Check tables
    $tables = $test_pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>📊 Tables found: " . count($tables) . "</p>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>✅ " . $table . "</li>";
    }
    echo "</ul>";
    
    // Check admin user
    $stmt = $test_pdo->query("SELECT * FROM users WHERE username = 'admin'");
    $user = $stmt->fetch();
    if ($user) {
        echo "<p style='color:green;'>✅ Admin user found: <strong>" . $user['username'] . "</strong></p>";
        echo "<p>🔑 Login: <strong>admin</strong> / <strong>admin123</strong></p>";
    } else {
        echo "<p style='color:red;'>❌ Admin user not found!</p>";
        echo "<p>Run this SQL in phpMyAdmin:</p>";
        echo "<pre style='background:#f4f4f4;padding:10px;border-radius:5px;'>";
        echo "INSERT INTO users (username, password, full_name, email, role) \n";
        echo "VALUES ('admin', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@school.com', 'admin');";
        echo "</pre>";
    }
    
    echo "<br><a href='login.php' style='display:inline-block;padding:10px 20px;background:#007bff;color:#fff;text-decoration:none;border-radius:5px;'>Go to Login</a>";
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>❌ Connection failed: " . $e->getMessage() . "</p>";
    echo "<p>💡 Possible solutions:</p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP is running (Apache + MySQL)</li>";
    echo "<li>Check if database 'school_cms' exists in phpMyAdmin</li>";
    echo "<li>If not, create it and run the SQL</li>";
    echo "</ul>";
    
    echo "<p><a href='install.php' style='display:inline-block;padding:10px 20px;background:#28a745;color:#fff;text-decoration:none;border-radius:5px;'>Run Installer</a></p>";
}

// ============================================
// Show file paths
// ============================================
echo "<hr>";
echo "<h3>📁 File Locations</h3>";
echo "<ul>";
echo "<li>Config: " . __DIR__ . '/../config/' . "</li>";
echo "<li>Admin: " . __DIR__ . "/</li>";
echo "<li>Root: " . __DIR__ . '/../' . "</li>";
echo "</ul>";
?>