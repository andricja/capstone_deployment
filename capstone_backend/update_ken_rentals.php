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

echo "=== UPDATING KEN MONTALES' 2 RENTALS ===\n\n";

// Both rentals get the same dates
// Period: Nov 20 - Nov 27 (7 days)
// Receipt: Nov 19, 2026 at 9:00 AM
// Audit Trail: Nov 19, 2026 at 9:05 AM

$rentalIds = [35, 36];
$startDate = '2026-11-20';
$endDate = '2026-11-27';
$receiptDate = '2026-11-19 09:00:00';
$auditDate = '2026-11-19 09:05:00';
$renterUserId = 31; // Ken Montales' user ID

foreach ($rentalIds as $rentalId) {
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
        $startDate,
        $endDate,
        $receiptDate,
        $receiptDate,
        $receiptDate,
        $rentalId
    ]);
    
    echo "  ✓ Period: $startDate to $endDate (7 days)\n";
    echo "  ✓ Receipt: $receiptDate\n";
    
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
            'start_date' => $startDate,
            'end_date' => $endDate,
            'receipt_date' => $receiptDate
        ]),
        $renterUserId,
        $auditDate,
        $auditDate
    ]);
    
    echo "  ✓ Audit trail: $auditDate\n\n";
}

echo "=== ALL KEN RENTALS UPDATED ===\n";
echo "\nSummary:\n";
echo "1. Rental #36 (Je prayer) - Receipt: Nov 19 | Period: Nov 20-27\n";
echo "2. Rental #35 (Je Sprayer 1) - Receipt: Nov 19 | Period: Nov 20-27\n";
