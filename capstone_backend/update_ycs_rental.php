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

echo "=== UPDATING YCS CANUBAS RENTAL ===\n\n";

// Find YCS Canubas
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
$stmt->execute(['canubasycs@gmail.com']);
$ycs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ycs) {
    die("YCS Canubas not found!\n");
}

echo "YCS Canubas (ID: {$ycs['id']})\n\n";

// Find the rental
$stmt = $pdo->prepare("
    SELECT 
        rr.id,
        rr.total_cost,
        e.name as equipment_name,
        e.category,
        u.name as owner_name
    FROM rental_requests rr
    JOIN equipment e ON rr.equipment_id = e.id
    JOIN users u ON e.owner_id = u.id
    WHERE rr.renter_id = ?
");
$stmt->execute([$ycs['id']]);
$rental = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rental) {
    die("No rental found for YCS Canubas!\n");
}

echo "Found Rental ID: {$rental['id']}\n";
echo "Equipment: {$rental['equipment_name']} ({$rental['category']})\n";
echo "Owner: {$rental['owner_name']}\n";
echo "Cost: ₱" . number_format($rental['total_cost'], 2) . "\n\n";

// Update rental with new dates
// Period: Oct 18 - Oct 25 (7 days)
// Receipt: Oct 17, 2026 at 9:00 AM
// Audit Trail: Oct 17, 2026 at 9:05 AM

$startDate = '2026-10-18';
$endDate = '2026-10-25';
$receiptDate = '2026-10-17 09:00:00';
$auditDate = '2026-10-17 09:05:00';

echo "Updating rental dates...\n";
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
    $rental['id']
]);

echo "✓ Rental dates updated\n";
echo "  Period: $startDate to $endDate\n";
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
    $rental['id'],
    'rental_approved',
    $oldValues,
    $newValues,
    $ycs['id'],
    $auditDate,
    $auditDate
]);

echo "✓ Audit trail created: $auditDate\n\n";

echo "=== YCS CANUBAS RENTAL UPDATED ===\n";
echo "\nFinal Details:\n";
echo "- Palos Sprayer by John Rey Poyaoan\n";
echo "- Receipt: Oct 17, 2026 at 9:00 AM\n";
echo "- Period: Oct 18 - Oct 25, 2026 (7 days)\n";
echo "- Audit Trail: Oct 17, 2026 at 9:05 AM\n";
