<?php
require_once __DIR__ . '/config/database.php';

try {
    // Check admin password hash
    $stmt = $pdo->prepare("SELECT username, password, full_name FROM admins WHERE username = :username");
    $stmt->execute(['username' => 'admin']);
    $row = $stmt->fetch();
    
    if ($row) {
        echo "Admin found: " . $row['username'] . " (" . $row['full_name'] . ")\n";
        echo "Hash: " . $row['password'] . "\n";
        
        $verify = password_verify('admin123', $row['password']);
        echo "password_verify('admin123'): " . ($verify ? 'TRUE' : 'FALSE') . "\n";
        
        if (!$verify) {
            // Fix it
            $newHash = password_hash('admin123', PASSWORD_BCRYPT);
            echo "Generating new hash: $newHash\n";
            $stmt = $pdo->prepare("UPDATE admins SET password = :hash WHERE username = 'admin'");
            $stmt->execute(['hash' => $newHash]);
            echo "Updated.\n";
            
            // Verify again
            $stmt = $pdo->prepare("SELECT password FROM admins WHERE username = 'admin'");
            $stmt->execute();
            $row = $stmt->fetch();
            $verify = password_verify('admin123', $row['password']);
            echo "Re-verify: " . ($verify ? 'TRUE' : 'FALSE') . "\n";
        }
    } else {
        echo "Admin user not found! You need to import database.sql or database_pgsql.sql first.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "\nPossible causes:\n";
    echo "1. Database not created yet\n";
    echo "2. config/database.php uses PostgreSQL (pgsql) - if you use MySQL, change DSN to mysql\n";
    echo "3. DB credentials wrong (host, port, user, password)\n";
}