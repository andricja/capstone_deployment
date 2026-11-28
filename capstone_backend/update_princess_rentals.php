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

echo "=== UPDATING PRINCESS MARHA'S RENTALS ===\n\n";

// Find Princess Marha
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
$stmt->execute(['princessmarha95@gmail.com']);
$princess = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$princess) {
    die("Princess Marha not found!\n");
}

echo "Princess Marha (ID: {$princess['id']})\n\n";

// Get her rentals
$stmt = $pdo->prepare("
    SELECT 
        rr.id,
        rr.total_cost,
        e.name as equipment_name
    FROM rental_requests rr
    JOIN equipment e ON rr.equipment_id = e.id
    WHERE rr.renter_id = ?
    ORDER BY rr.total_cost DESC
");
$stmt->execute([$princess['id']]);
$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Found " . count($rentals) . " rentals:\n";
foreach ($rentals as $rental) {
    echo "- Rental ID {$rental['id']}: {$rental['equipment_name']} - ₱{$rental['total_cost']}\n";
}
echo "\n";

// Update Rico Harvester (₱3,000) - Rental ID 21
// Period: Oct 21 - Oct 28, Receipt: Oct 20, Audit: Oct 20
echo "Updating Rico Harvester (₱3,000)...\n";
$harvesterRental = null;
foreach ($rentals as $rental) {
    if ($rental['total_cost'] == 3000 && strpos($rental['equipment_name'], 'Harvester') !== false) {
        $harvesterRental = $rental;
        break;
    }
}

if ($harvesterRental) {
    $stmt = $pdo->prepare("
        UPDATE rental_requests 
        SET start_date = '2026-10-21',
            end_date = '2026-10-28',
            created_at = '2026-10-20 09:00:00',
            paid_at = '2026-10-20 09:00:00',
            updated_at = '2026-10-20 09:00:00'
        WHERE id = ?
    ");
    $stmt->execute([$harvesterRental['id']]);
    
    // Create audit log
    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (
            auditable_type,
            auditable_id,
            action,
            old_values,
            new_values,
            user_id,
            created_at,
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        'App\\Models\\RentalRequest',
        $harvesterRental['id'],
        'rental_approved',
        json_encode(['status' => 'pending']),
        json_encode([
            'status' => 'approved',
            'start_date' => '2026-10-21',
            'end_date' => '2026-10-28',
            'receipt_date' => '2026-10-20 09:00:00'
        ]),
        $princess['id'],
        '2026-10-20 09:05:00',
        '2026-10-20 09:05:00'
    ]);
    
    echo "✓ Rico Harvester updated (ID: {$harvesterRental['id']})\n";
    echo "  Period: Oct 21-28, 2026 | Receipt: Oct 20, 2026\n\n";
}

// Update Rico Handtractor (₱2,200) - Rental ID 22
// Period: Nov 16 - Nov 23, Receipt: Nov 15, Audit: Nov 15
echo "Updating Rico Handtractor (₱2,200)...\n";
$handtractorRentals = [];
foreach ($rentals as $rental) {
    if ($rental['total_cost'] == 2200) {
        $handtractorRentals[] = $rental;
    }
}

if (count($handtractorRentals) >= 2) {
    // Update both handtractor rentals with the same dates
    foreach ($handtractorRentals as $rental) {
        $stmt = $pdo->prepare("
            UPDATE rental_requests 
            SET start_date = '2026-11-16',
                end_date = '2026-11-23',
                created_at = '2026-11-15 09:00:00',
                paid_at = '2026-11-15 09:00:00',
                updated_at = '2026-11-15 09:00:00'
            WHERE id = ?
        ");
        $stmt->execute([$rental['id']]);
        
        // Create audit log
        $stmt = $pdo->prepare("
            INSERT INTO audit_logs (
                auditable_type,
                auditable_id,
                action,
                old_values,
                new_values,
                user_id,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            'App\\Models\\RentalRequest',
            $rental['id'],
            'rental_approved',
            json_encode(['status' => 'pending']),
            json_encode([
                'status' => 'approved',
                'start_date' => '2026-11-16',
                'end_date' => '2026-11-23',
                'receipt_date' => '2026-11-15 09:00:00'
            ]),
            $princess['id'],
            '2026-11-15 09:05:00',
            '2026-11-15 09:05:00'
        ]);
        
        echo "✓ {$rental['equipment_name']} updated (ID: {$rental['id']})\n";
    }
    echo "  Period: Nov 16-23, 2026 | Receipt: Nov 15, 2026\n\n";
}

echo "=== ALL PRINCESS MARHA RENTALS UPDATED ===\n";
echo "\nSummary:\n";
echo "1. Rico Harvester - Receipt: Oct 20 | Period: Oct 21-28, 2026 (7 days)\n";
echo "2. Rico Handtractor - Receipt: Nov 15 | Period: Nov 16-23, 2026 (7 days)\n";
echo "3. Rico Handtractor second - Receipt: Nov 15 | Period: Nov 16-23, 2026 (7 days)\n";
