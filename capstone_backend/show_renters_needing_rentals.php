<?php
$host = 'localhost';
$dbname = 'laravel_clone';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== RENTERS WITHOUT RENTAL RECORDS ===\n\n";
    
    // Get renters without rentals
    $stmt = $pdo->query("
        SELECT u.id, u.name, u.email, u.account_status
        FROM users u
        WHERE u.role = 'renter'
        AND u.id NOT IN (SELECT DISTINCT renter_id FROM rental_requests)
        ORDER BY u.id
    ");
    
    $renters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Total renters without rentals: " . count($renters) . "\n\n";
    
    foreach ($renters as $i => $renter) {
        echo ($i + 1) . ". ID: {$renter['id']} - {$renter['name']} ({$renter['email']}) - Status: {$renter['account_status']}\n";
    }
    
    echo "\n=== AVAILABLE EQUIPMENT BY OWNER ===\n\n";
    
    // Get all equipment grouped by owner
    $stmt = $pdo->query("
        SELECT 
            u.id as owner_id,
            u.name as owner_name,
            e.id as equipment_id,
            e.name as equipment_name,
            e.category,
            e.price_per_equipment,
            e.status
        FROM users u
        INNER JOIN equipment e ON u.id = e.owner_id
        WHERE u.role = 'owner' AND e.status = 'available'
        ORDER BY u.name, e.name
    ");
    
    $equipment = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $current_owner = '';
    foreach ($equipment as $item) {
        if ($current_owner != $item['owner_name']) {
            $current_owner = $item['owner_name'];
            echo "\n{$current_owner} (Owner ID: {$item['owner_id']}):\n";
        }
        echo "  - Equipment ID {$item['equipment_id']}: {$item['equipment_name']} ({$item['category']}) - ₱{$item['price_per_equipment']}\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
