<?php
// Quick test to see if there's a database issue

$host = 'localhost';
$dbname = 'laravel_clone';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== DATABASE CONNECTION OK ===\n\n";
    
    // Check if users table exists and has data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total users: {$count['count']}\n\n";
    
    // Check audit_logs table structure
    echo "=== AUDIT_LOGS TABLE STRUCTURE ===\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM audit_logs");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $col) {
        echo "{$col['Field']} - {$col['Type']} - " . ($col['Null'] === 'YES' ? 'NULL' : 'NOT NULL') . "\n";
    }
    
    echo "\n=== SAMPLE AUDIT LOG ===\n";
    $stmt = $pdo->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 1");
    $sample = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($sample) {
        print_r($sample);
    } else {
        echo "No audit logs found\n";
    }
    
    // Try to insert a test audit log
    echo "\n=== TESTING AUDIT LOG INSERT ===\n";
    try {
        $stmt = $pdo->prepare("
            INSERT INTO audit_logs 
            (user_id, action, auditable_type, auditable_id, old_values, new_values, description, ip_address, user_agent, created_at, updated_at) 
            VALUES 
            (NULL, 'test', NULL, NULL, NULL, NULL, 'Test audit log', '127.0.0.1', 'Test Script', NOW(), NOW())
        ");
        $stmt->execute();
        echo "✓ Test audit log inserted successfully (ID: " . $pdo->lastInsertId() . ")\n";
        
        // Clean up
        $pdo->exec("DELETE FROM audit_logs WHERE description = 'Test audit log'");
        echo "✓ Test audit log cleaned up\n";
    } catch (PDOException $e) {
        echo "✗ Failed to insert audit log: " . $e->getMessage() . "\n";
    }
    
} catch(PDOException $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
