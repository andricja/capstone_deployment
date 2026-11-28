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

echo "=== RICO JAY FAIGAO ESPANOLA - ALL RENTALS ===\n\n";

// Find Rico Jay
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE name LIKE ?");
$stmt->execute(['%Rico Jay%']);
$rico = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rico) {
    die("Rico Jay not found!\n");
}

echo "Owner: {$rico['name']} (ID: {$rico['id']})\n";
echo "Email: {$rico['email']}\n\n";

// Get all equipment owned by Rico
$stmt = $pdo->prepare("SELECT id, name, category FROM equipment WHERE owner_id = ?");
$stmt->execute([$rico['id']]);
$equipment = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Equipment: " . count($equipment) . "\n";
foreach ($equipment as $eq) {
    echo "- {$eq['name']} ({$eq['category']}) - ID: {$eq['id']}\n";
}

echo "\n" . str_repeat("=", 80) . "\n";
echo "RENTALS FOR RICO'S EQUIPMENT\n";
echo str_repeat("=", 80) . "\n\n";

// Get all rentals for Rico's equipment
$stmt = $pdo->prepare("
    SELECT 
        rr.id as rental_id,
        rr.start_date,
        rr.end_date,
        rr.total_cost,
        rr.status,
        rr.created_at as receipt_date,
        e.name as equipment_name,
        e.category,
        u.name as renter_name,
        u.email as renter_email
    FROM rental_requests rr
    JOIN equipment e ON rr.equipment_id = e.id
    JOIN users u ON rr.renter_id = u.id
    WHERE e.owner_id = ?
    ORDER BY rr.created_at DESC
");
$stmt->execute([$rico['id']]);
$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Rentals: " . count($rentals) . "\n\n";

$totalRevenue = 0;

foreach ($rentals as $rental) {
    echo "Rental ID: {$rental['rental_id']}\n";
    echo "Equipment: {$rental['equipment_name']} ({$rental['category']})\n";
    echo "Renter: {$rental['renter_name']} ({$rental['renter_email']})\n";
    echo "Status: {$rental['status']}\n";
    echo "Receipt Date: {$rental['receipt_date']}\n";
    echo "Period: {$rental['start_date']} to {$rental['end_date']}\n";
    
    // Calculate duration
    $start = new DateTime($rental['start_date']);
    $end = new DateTime($rental['end_date']);
    $duration = $start->diff($end)->days;
    
    echo "Duration: {$duration} days\n";
    echo "Cost: ₱" . number_format($rental['total_cost'], 2) . "\n";
    echo "\n";
    
    if ($rental['status'] == 'approved' || $rental['status'] == 'completed') {
        $totalRevenue += $rental['total_cost'];
    }
}

echo str_repeat("=", 80) . "\n";
echo "REVENUE SUMMARY\n";
echo str_repeat("=", 80) . "\n";
echo "Total Revenue (Approved/Completed): ₱" . number_format($totalRevenue, 2) . "\n";
echo "Total Rentals: " . count($rentals) . "\n";

// Count by status
$stmt = $pdo->prepare("
    SELECT 
        rr.status,
        COUNT(*) as count
    FROM rental_requests rr
    JOIN equipment e ON rr.equipment_id = e.id
    WHERE e.owner_id = ?
    GROUP BY rr.status
");
$stmt->execute([$rico['id']]);
$statusCounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "\nRentals by Status:\n";
foreach ($statusCounts as $statusCount) {
    echo "- {$statusCount['status']}: {$statusCount['count']}\n";
}
