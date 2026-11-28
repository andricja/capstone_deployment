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

echo "=== FIXING ALL RENTAL END DATES (Adding 7 days) ===\n\n";

// Rental ID => [start_date, end_date (start + 7 days)]
$rentalUpdates = [
    7 => ['2026-10-17', '2026-10-24'],  // Beatrez - John Harvester 1
    8 => ['2026-10-27', '2026-11-03'],  // Joe - palos Handtractor
    20 => ['2026-10-17', '2026-10-24'], // Rejie - Rico Harvester
    19 => ['2026-11-05', '2026-11-12'], // Rejie - Rico Handtractor
    17 => ['2026-11-06', '2026-11-13'], // Romnick - M-Fallmar #1
    18 => ['2026-11-06', '2026-11-13'], // Romnick - M-Fallmar #2
    15 => ['2026-11-13', '2026-11-20'], // Romnick - John Handtractor #1
    16 => ['2026-11-13', '2026-11-20'], // Romnick - John Handtractor #2
];

foreach ($rentalUpdates as $rentalId => $dates) {
    $startDate = $dates[0];
    $endDate = $dates[1];
    
    // Get rental info
    $stmt = $pdo->prepare("
        SELECT 
            rr.id,
            u.name as renter_name,
            e.name as equipment_name
        FROM rental_requests rr
        JOIN users u ON rr.renter_id = u.id
        JOIN equipment e ON rr.equipment_id = e.id
        WHERE rr.id = ?
    ");
    $stmt->execute([$rentalId]);
    $rental = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$rental) {
        echo "Rental ID $rentalId not found!\n\n";
        continue;
    }
    
    // Update end_date only
    $updateStmt = $pdo->prepare("
        UPDATE rental_requests 
        SET end_date = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    $updateStmt->execute([$endDate, $rentalId]);
    
    echo "✓ Rental ID {$rentalId}: {$rental['renter_name']} - {$rental['equipment_name']}\n";
    echo "  Period updated to: {$startDate} to {$endDate}\n\n";
}

echo "=== ALL END DATES UPDATED ===\n";
