<?php
$host = 'localhost';
$dbname = 'laravel_clone';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$stmt = $pdo->query("DESCRIBE audit_logs");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== AUDIT_LOGS TABLE STRUCTURE ===\n\n";
foreach ($columns as $col) {
    echo "{$col['Field']} ({$col['Type']})\n";
}
