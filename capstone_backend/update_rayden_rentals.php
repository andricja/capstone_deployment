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

echo "=== UPDATING RAYDEN IBABAO'S 3 RENTALS ===\n\n";

// Rental updates
$updates = [
    // Rental #30: Farmall - Oct 20 period / Oct 19 receipt
    30 => [
        'start_date' => '2026-10-20',
        'end_date' => '2026-10-27',
        'receipt_date' => '2026-10-19 09:00:00',
        'audit_date' => '2026-10-19 09:05:00'
    ],
    // Rental #29: Hand tractor - Nov 7 period / Nov 6 receipt
    29 => [
        'start_date' => '2026-11-07',
        'end_date' => '2026-11-14',
        'receipt_date' => '2026-11-06 09:00:00',
        'audit_date' => '2026-11-06 09:05:00'
    ],
    // Rental #28: Hand tractor - Nov 7 period / Nov 6 receipt (same as #29)
    28 => [
        'start_date' => '2026-11-07',
        'end_date' => '2026-11-14',
        'receipt_date' => '2026-11-06 09:00:00',
        'audit_date' => '2026-11-06 09:05:00'
    ]
];

$renterUserId = 28; // Rayden Ibabao's user ID

foreach ($updates as $rentalId => $dates) {
    // Get rental info
    $stmt = $pdo->prepare("
        SELECT 
            rr.id,
            e.name as equipment_name,
            o.name as owner_name
        FROM rental_requests rr
        JOIN equipment e ON rr.equipment_id = e.id
        JOIN users o ON e.owner_id = o.id
        WHERE rr.id = ?
    ");
    $stmt->execute([$rentalId]);
    $rental = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$rental) {
        echo "⚠ Rental ID $rentalId not found!\n\n";
        continue;
    }
    
    echo "Updating Rental #$rentalId: {$rental['equipment_name']}\n";
    
    // Update rental_requests
    $stmt = $pdo->prepare("
        UPDATE rental_requests 
        SET start_date = ?,
            end_date = ?,
            created_at = ?,
            paid_at = ?,
            updated_at = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $dates['start_date'],
        $dates['end_date'],
        $dates['receipt_date'],
        $dates['receipt_date'],
        $dates['receipt_date'],
        $rentalId
    ]);
    
    echo "  ✓ Period: {$dates['start_date']} to {$dates['end_date']}\n";
    echo "  ✓ Receipt: {$dates['receipt_date']}\n";
    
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
        $rentalId,
        'rental_approved',
        json_encode(['status' => 'pending']),
        json_encode([
            'status' => 'approved',
            'start_date' => $dates['start_date'],
            'end_date' => $dates['end_date'],
            'receipt_date' => $dates['receipt_date']
        ]),
        $renterUserId,
        $dates['audit_date'],
        $dates['audit_date']
    ]);
    
    echo "  ✓ Audit trail: {$dates['audit_date']}\n\n";
}

echo "=== ALL RAYDEN RENTALS UPDATED ===\n";
echo "\nSummary:\n";
echo "1. Rental #30 (Farmall) - Receipt: Oct 19 | Period: Oct 20-27\n";
echo "2. Rental #29 (Hand tractor) - Receipt: Nov 6 | Period: Nov 7-14\n";
echo "3. Rental #28 (Hand tractor) - Receipt: Nov 6 | Period: Nov 7-14\n";
