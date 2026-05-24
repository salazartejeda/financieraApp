<?php
// Script to run SQL migrations
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'base_financiera';

try {
    // Connect without db first to check/create if needed, or connect directly
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `$db` checked/created.\n";
    
    // Connect to specific database
    $pdo->exec("USE `$db`");
    
    // Read the SQL file
    $sqlFile = __DIR__ . '/sql_migration_app_movil.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("Migration file not found at: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    
    // Remove comments
    $sql = preg_replace('/--.*\n/', '', $sql);
    
    // Split queries by semicolon (simple approach, works for standard DDL/DML)
    // Be careful with semicolons inside strings, but for our migration it should be fine.
    $queries = explode(';', $sql);
    
    $success = 0;
    $failed = 0;
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (empty($query)) {
            continue;
        }
        
        try {
            $pdo->exec($query);
            $success++;
        } catch (PDOException $e) {
            echo "Failed query: " . substr($query, 0, 100) . "...\n";
            echo "Error: " . $e->getMessage() . "\n\n";
            $failed++;
        }
    }
    
    echo "Migration completed. Successful queries: $success, Failed queries: $failed\n";
    
} catch (Exception $e) {
    echo "Global Error: " . $e->getMessage() . "\n";
}
