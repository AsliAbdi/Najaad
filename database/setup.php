<?php
// INLAPMS Database Automount Setup Script

require_once __DIR__ . '/../app/config/config.php';

echo "=== INLAPMS System Auto-Installer ===\n";

try {
    // 1. Initial connection without database selection to create database if missing
    $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $options = [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
    ];
    $pdo = new \PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "[✔] Database '" . DB_NAME . "' verified/created successfully.\n";
    
    // Re-connect specifically to the database
    $pdo->exec("USE `" . DB_NAME . "`");

    // 2. Parse and execute schema.sql
    $schemaFile = __DIR__ . '/schema.sql';
    if (!file_exists($schemaFile)) {
        throw new \Exception("Schema file schema.sql not found at " . $schemaFile);
    }
    
    $sql = file_get_contents($schemaFile);
    
    // Execute SQL content
    $pdo->exec($sql);
    echo "[✔] Database schema tables & system settings seeded successfully.\n";

    // 3. Create default Super Admin user safely
    $adminUsername = 'admin';
    $adminPassword = 'Password123!';
    $adminEmail    = 'admin@inlapms.gov.so';
    $adminFullName = 'System Administrator';
    $adminRoleId   = 1; // Super Admin

    // Check if admin already exists
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $checkStmt->execute(['username' => $adminUsername, 'email' => $adminEmail]);
    $adminUser = $checkStmt->fetch();

    if (!$adminUser) {
        $hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $insertSql = "INSERT INTO users (role_id, username, password, email, full_name, status) 
                      VALUES (:role_id, :username, :password, :email, :full_name, 'active')";
        
        $insertStmt = $pdo->prepare($insertSql);
        $insertStmt->execute([
            'role_id'   => $adminRoleId,
            'username'  => $adminUsername,
            'password'  => $hashedPassword,
            'email'     => $adminEmail,
            'full_name' => $adminFullName
        ]);
        
        $newAdminId = $pdo->lastInsertId();
        
        // Log setup in audit logs
        $logSql = "INSERT INTO audit_logs (user_id, action, details, ip_address, user_agent) 
                   VALUES (:user_id, 'SYSTEM_INITIALIZATION', 'System initialized. Default administrator profile auto-seeded.', '127.0.0.1', 'CLI Installer')";
        $pdo->prepare($logSql)->execute(['user_id' => $newAdminId]);

        echo "\n=== ADMIN ACCOUNT CREATED ===\n";
        echo "Username: {$adminUsername}\n";
        echo "Password: {$adminPassword}\n";
        echo "Email:    {$adminEmail}\n";
        echo "=============================\n";
        echo "[✔] Setup completed successfully!\n";
    } else {
        echo "[!] Admin account already exists. Skipping administrator seed.\n";
        echo "[✔] Setup completed successfully!\n";
    }

} catch (\Exception $e) {
    echo "[✘] INSTALLATION ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
