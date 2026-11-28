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

echo "=== FINDING VIVY ATIENZA'S RENTALS ===\n\n";

// Find Vivy's user ID
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
$stmt->execute(['vivyatienza@gmail.com']);
$vivy = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vivy) {
    die("Vivy Atienza not found!\n");
}

echo "Vivy Atienza (ID: {$vivy['id']})\n\n";

// Get all rentals
$stmt = $pdo->prepare("
    SELECT 
        rr.id,
        rr.start_date,
        rr.end_date,
        rr.total_cost,
        rr.created_at,
        e.name as equipment_name,
        e.category,
        u.name as owner_name
    FROM rental_requests rr
    JOIN equipment e ON rr.equipment_id = e.id
    JOIN users u ON e.owner_id = u.id
    WHERE rr.renter_id = ?
    ORDER BY rr.total_cost DESC
");
$stmt->execute([$vivy['id']]);
$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Rentals: " . count($rentals) . "\n\n";

foreach ($rentals as $rental) {
    echo "Rental ID: {$rental['id']}\n";
    echo "Equipment: {$rental['equipment_name']} ({$rental['category']})\n";
    echo "Owner: {$rental['owner_name']}\n";
    echo "Cost: ₱" . number_format($rental['total_cost'], 2) . "\n";
    echo "Period: {$rental['start_date']} to {$rental['end_date']}\n";
    echo "Receipt: {$rental['created_at']}\n";
    echo "\n";
}
