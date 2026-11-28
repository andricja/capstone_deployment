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

echo "=== ALL OWNERS AND THEIR EMAILS ===\n\n";

// Get all owners with their equipment count
$stmt = $pdo->query("
    SELECT 
        u.id,
        u.name,
        u.email,
        u.account_status,
        u.email_verified_at,
        u.created_at,
        COUNT(e.id) as equipment_count
    FROM users u
    LEFT JOIN equipment e ON u.id = e.owner_id
    WHERE u.role = 'owner'
    GROUP BY u.id, u.name, u.email, u.account_status, u.email_verified_at, u.created_at
    ORDER BY u.id ASC
");

$owners = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Owners: " . count($owners) . "\n\n";

$ownersWithEquipment = 0;
$ownersWithoutEquipment = 0;

foreach ($owners as $owner) {
    $status = $owner['account_status'] ?? 'unknown';
    $verified = $owner['email_verified_at'] ? '✓' : '✗';
    $equipmentInfo = $owner['equipment_count'] > 0 
        ? "{$owner['equipment_count']} equipment" 
        : "No equipment";
    
    echo "ID: {$owner['id']}\n";
    echo "Name: {$owner['name']}\n";
    echo "Email: {$owner['email']}\n";
    echo "Status: {$status} | Verified: {$verified}\n";
    echo "Equipment: {$equipmentInfo}\n";
    echo "Registered: {$owner['created_at']}\n";
    echo "\n";
    
    if ($owner['equipment_count'] > 0) {
        $ownersWithEquipment++;
    } else {
        $ownersWithoutEquipment++;
    }
}

echo str_repeat("=", 60) . "\n";
echo "SUMMARY\n";
echo str_repeat("=", 60) . "\n";
echo "Total Owners: " . count($owners) . "\n";
echo "Owners with Equipment: $ownersWithEquipment\n";
echo "Owners without Equipment: $ownersWithoutEquipment\n";

// Get total equipment count
$stmt = $pdo->query("SELECT COUNT(*) as total FROM equipment");
$totalEquipment = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
echo "Total Equipment in System: $totalEquipment\n";
