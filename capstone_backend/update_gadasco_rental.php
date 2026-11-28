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

echo "=== UPDATING GADASCO'S RENTAL ===\n\n";

// Rental ID 25: John Handtractor
// Period: Oct 28 - Nov 4 (7 days)
// Receipt: Oct 27, 2026 at 9:00 AM
// Audit Trail: Oct 27, 2026 at 9:05 AM

$rentalId = 25;
$startDate = '2026-10-28';
$endDate = '2026-11-04';
$receiptDate = '2026-10-27 09:00:00';
$auditDate = '2026-10-27 09:05:00';

// Get rental info
$stmt = $pdo->prepare("
    SELECT 
        rr.id,
        rr.renter_id,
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
    die("Rental ID $rentalId not found!\n");
}

echo "Found Rental:\n";
echo "- Rental ID: {$rental['id']}\n";
echo "- Renter: {$rental['renter_name']}\n";
echo "- Equipment: {$rental['equipment_name']}\n\n";

echo "Updating dates...\n";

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

echo "✓ Rental dates updated\n";
echo "  Period: $startDate to $endDate (7 days)\n";
echo "  Receipt: $receiptDate\n\n";

// Create audit log
echo "Creating audit trail...\n";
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

$oldValues = json_encode(['status' => 'pending']);
$newValues = json_encode([
    'status' => 'approved',
    'start_date' => $startDate,
    'end_date' => $endDate,
    'receipt_date' => $receiptDate
]);

$stmt->execute([
    'App\\Models\\RentalRequest',
    $rentalId,
    'rental_approved',
    $oldValues,
    $newValues,
    $rental['renter_id'],
    $auditDate,
    $auditDate
]);

echo "✓ Audit trail created: $auditDate\n\n";

echo "=== GADASCO RENTAL UPDATED ===\n";
echo "\nFinal Details:\n";
echo "- Gadasco - John Handtractor\n";
echo "- Receipt: Oct 27, 2026 at 9:00 AM\n";
echo "- Period: Oct 28 - Nov 4, 2026 (7 days)\n";
echo "- Audit Trail: Oct 27, 2026 at 9:05 AM\n";
