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

echo "=== UPDATING APRIL JOHN SANTOC'S 4 RENTALS ===\n\n";

// Rental updates
$updates = [
    // Rental #34: Poli Hand tractor - Oct 17 period / Oct 16 receipt
    34 => [
        'start_date' => '2026-10-17',
        'end_date' => '2026-10-24',
        'receipt_date' => '2026-10-16 09:00:00',
        'audit_date' => '2026-10-16 09:05:00'
    ],
    // Rental #33: Poli Sprayer - Oct 10 period / Oct 9 receipt
    33 => [
        'start_date' => '2026-10-10',
        'end_date' => '2026-10-17',
        'receipt_date' => '2026-10-09 09:00:00',
        'audit_date' => '2026-10-09 09:05:00'
    ],
    // Rental #32: Poli Farmall 2 - Oct 15 period / Oct 14 receipt
    32 => [
        'start_date' => '2026-10-15',
        'end_date' => '2026-10-22',
        'receipt_date' => '2026-10-14 09:00:00',
        'audit_date' => '2026-10-14 09:05:00'
    ],
    // Rental #31: Poli Farmall 1 - Oct 15 period / Oct 14 receipt
    31 => [
        'start_date' => '2026-10-15',
        'end_date' => '2026-10-22',
        'receipt_date' => '2026-10-14 09:00:00',
        'audit_date' => '2026-10-14 09:05:00'
    ]
];

$renterUserId = 30; // April John Santoc's user ID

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

echo "=== ALL APRIL RENTALS UPDATED ===\n";
echo "\nSummary:\n";
echo "1. Rental #34 (Poli Hand tractor) - Receipt: Oct 16 | Period: Oct 17-24\n";
echo "2. Rental #33 (Poli Sprayer) - Receipt: Oct 9 | Period: Oct 10-17\n";
echo "3. Rental #32 (Poli Farmall 2) - Receipt: Oct 14 | Period: Oct 15-22\n";
echo "4. Rental #31 (Poli Farmall 1) - Receipt: Oct 14 | Period: Oct 15-22\n";
