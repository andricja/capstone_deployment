<?php
$host = 'localhost';
$dbname = 'laravel_clone';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== EQUIPMENT TABLE STRUCTURE ===\n\n";
    
    $stmt = $pdo->query("SHOW COLUMNS FROM equipment");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $col) {
        echo "{$col['Field']} - {$col['Type']}\n";
    }
    
    echo "\n=== SAMPLE EQUIPMENT RECORD ===\n\n";
    $stmt = $pdo->query("SELECT * FROM equipment LIMIT 1");
    $sample = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($sample);
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
