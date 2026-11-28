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

echo "=== UPDATING VIVY ATIENZA'S RENTALS ===\n\n";

// Rico Harvester rentals: IDs 14 and 13
// Period: Oct 19 - Oct 26, Receipt: Oct 17
$ricoRentals = [14, 13];
$ricoStartDate = '2026-10-19';
$ricoEndDate = '2026-10-26';
$ricoReceiptDate = '2026-10-17 09:00:00';
$ricoAuditDate = '2026-10-17 09:05:00';

foreach ($ricoRentals as $rentalId) {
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
        $ricoStartDate,
        $ricoEndDate,
        $ricoReceiptDate,
        $ricoReceiptDate,
        $ricoReceiptDate,
        $rentalId
    ]);
    
    // Create audit log
    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (
            auditable_type,
            auditable_id,
            event,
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
        'start_date' => $ricoStartDate,
        'end_date' => $ricoEndDate,
        'receipt_date' => $ricoReceiptDate
    ]);
    
    $stmt->execute([
        'App\\Models\\RentalRequest',
        $rentalId,
        'updated',
        $oldValues,
        $newValues,
        38, // Vivy's user ID
        $ricoAuditDate,
        $ricoAuditDate
    ]);
    
    echo "✓ Updated Rico Harvester Rental ID $rentalId\n";
    echo "  Period: $ricoStartDate to $ricoEndDate\n";
    echo "  Receipt: $ricoReceiptDate\n";
    echo "  Audit Trail: $ricoAuditDate\n\n";
}

// M-Fallmar rentals: IDs 12 and 11
// Period: Nov 15 - Nov 22, Receipt: Nov 14
$fallmarRentals = [12, 11];
$fallmarStartDate = '2026-11-15';
$fallmarEndDate = '2026-11-22';
$fallmarReceiptDate = '2026-11-14 09:00:00';
$fallmarAuditDate = '2026-11-14 09:05:00';

foreach ($fallmarRentals as $rentalId) {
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
        $fallmarStartDate,
        $fallmarEndDate,
        $fallmarReceiptDate,
        $fallmarReceiptDate,
        $fallmarReceiptDate,
        $rentalId
    ]);
    
    // Create audit log
    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (
            auditable_type,
            auditable_id,
            event,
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
        'start_date' => $fallmarStartDate,
        'end_date' => $fallmarEndDate,
        'receipt_date' => $fallmarReceiptDate
    ]);
    
    $stmt->execute([
        'App\\Models\\RentalRequest',
        $rentalId,
        'updated',
        $oldValues,
        $newValues,
        38, // Vivy's user ID
        $fallmarAuditDate,
        $fallmarAuditDate
    ]);
    
    echo "✓ Updated M-Fallmar Rental ID $rentalId\n";
    echo "  Period: $fallmarStartDate to $fallmarEndDate\n";
    echo "  Receipt: $fallmarReceiptDate\n";
    echo "  Audit Trail: $fallmarAuditDate\n\n";
}

echo "=== ALL VIVY RENTALS UPDATED ===\n";
