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

echo "=== RENTAL EQUIPMENT FOR 5 RENTERS ===\n\n";

$emails = [
    'gadasco@gmail.com',
    'markjerickoruga02@gmail.com',
    'ibabaorayden43@gmail.com',
    'apriljohnsantoc071@gmail.com',
    'montalesken2@gmail.com'
];

$totalRentals = 0;

foreach ($emails as $email) {
    // Find renter
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $renter = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$renter) {
        echo "⚠ Renter not found: $email\n\n";
        continue;
    }
    
    echo str_repeat("=", 70) . "\n";
    echo "RENTER: {$renter['name']} ({$renter['email']})\n";
    echo "ID: {$renter['id']}\n";
    echo str_repeat("=", 70) . "\n\n";
    
    // Get all rentals for this renter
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
            u.name as owner_name,
            u.email as owner_email
        FROM rental_requests rr
        JOIN equipment e ON rr.equipment_id = e.id
        JOIN users u ON e.owner_id = u.id
        WHERE rr.renter_id = ?
        ORDER BY rr.created_at DESC
    ");
    $stmt->execute([$renter['id']]);
    $rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($rentals) == 0) {
        echo "✗ No rental records found\n\n";
    } else {
        echo "Total Rentals: " . count($rentals) . "\n\n";
        
        foreach ($rentals as $rental) {
            echo "Rental ID: {$rental['rental_id']}\n";
            echo "Equipment: {$rental['equipment_name']} ({$rental['category']})\n";
            echo "Owner: {$rental['owner_name']} ({$rental['owner_email']})\n";
            echo "Status: {$rental['status']}\n";
            echo "Receipt: {$rental['receipt_date']}\n";
            echo "Period: {$rental['start_date']} to {$rental['end_date']}\n";
            echo "Cost: ₱" . number_format($rental['total_cost'], 2) . "\n";
            echo "\n";
        }
        
        $totalRentals += count($rentals);
    }
}

echo str_repeat("=", 70) . "\n";
echo "OVERALL SUMMARY\n";
echo str_repeat("=", 70) . "\n";
echo "Total Rentals Across All 5 Renters: $totalRentals\n";
