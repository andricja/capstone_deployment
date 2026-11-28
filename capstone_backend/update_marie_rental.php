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

echo "=== UPDATING MARIE SIENA RENTAL ===\n\n";

// Find Marie Siena
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
$stmt->execute(['mariesienaa12345@gmail.com']);
$marie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$marie) {
    die("Marie Siena not found!\n");
}

echo "Marie Siena (ID: {$marie['id']})\n\n";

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
$stmt->execute([$marie['id']]);
$rental = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rental) {
    die("No rental found for Marie Siena!\n");
}

echo "Found Rental ID: {$rental['id']}\n";
echo "Equipment: {$rental['equipment_name']} ({$rental['category']})\n";
echo "Owner: {$rental['owner_name']}\n";
echo "Cost: ₱" . number_format($rental['total_cost'], 2) . "\n\n";

// Update rental with new dates
// Period: Oct 20 - Oct 27 (7 days)
// Receipt: Oct 19, 2026 at 9:00 AM
// Audit Trail: Oct 19, 2026 at 9:05 AM

$startDate = '2026-10-20';
$endDate = '2026-10-27';
$receiptDate = '2026-10-19 09:00:00';
$auditDate = '2026-10-19 09:05:00';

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
    $marie['id'],
    $auditDate,
    $auditDate
]);

echo "✓ Audit trail created: $auditDate\n\n";

echo "=== MARIE SIENA RENTAL UPDATED ===\n";
echo "\nFinal Details:\n";
echo "- Rico Handtractor by Rico Jay Faigao Espanola\n";
echo "- Receipt: Oct 19, 2026 at 9:00 AM\n";
echo "- Period: Oct 20 - Oct 27, 2026 (7 days)\n";
echo "- Audit Trail: Oct 19, 2026 at 9:05 AM\n";
