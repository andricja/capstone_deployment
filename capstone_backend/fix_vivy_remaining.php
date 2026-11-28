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

echo "=== FIXING REMAINING VIVY RENTALS ===\n\n";

// Fix Rico Harvester ID 13
echo "Updating Rico Harvester ID 13...\n";
$stmt = $pdo->prepare("
    UPDATE rental_requests 
    SET start_date = '2026-10-19',
        end_date = '2026-10-26',
        created_at = '2026-10-17 09:00:00',
        paid_at = '2026-10-17 09:00:00',
        updated_at = '2026-10-17 09:00:00'
    WHERE id = 13
");
$stmt->execute();
echo "✓ Rico Harvester ID 13 updated\n\n";

// Create audit log for ID 13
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
    ) VALUES (
        'App\\\\Models\\\\RentalRequest',
        13,
        'rental_approved',
        ?,
        ?,
        38,
        '2026-10-17 09:05:00',
        '2026-10-17 09:05:00'
    )
");
$stmt->execute([
    json_encode(['status' => 'pending']),
    json_encode([
        'status' => 'approved',
        'start_date' => '2026-10-19',
        'end_date' => '2026-10-26',
        'receipt_date' => '2026-10-17 09:00:00'
    ])
]);
echo "✓ Audit log created for ID 13\n\n";

// Fix M-Fallmar ID 12
echo "Updating M-Fallmar ID 12...\n";
$stmt = $pdo->prepare("
    UPDATE rental_requests 
    SET start_date = '2026-11-15',
        end_date = '2026-11-22',
        created_at = '2026-11-14 09:00:00',
        paid_at = '2026-11-14 09:00:00',
        updated_at = '2026-11-14 09:00:00'
    WHERE id = 12
");
$stmt->execute();
echo "✓ M-Fallmar ID 12 updated\n\n";

// Create audit log for ID 12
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
    ) VALUES (
        'App\\\\Models\\\\RentalRequest',
        12,
        'rental_approved',
        ?,
        ?,
        38,
        '2026-11-14 09:05:00',
        '2026-11-14 09:05:00'
    )
");
$stmt->execute([
    json_encode(['status' => 'pending']),
    json_encode([
        'status' => 'approved',
        'start_date' => '2026-11-15',
        'end_date' => '2026-11-22',
        'receipt_date' => '2026-11-14 09:00:00'
    ])
]);
echo "✓ Audit log created for ID 12\n\n";

// Fix M-Fallmar ID 11
echo "Updating M-Fallmar ID 11...\n";
$stmt = $pdo->prepare("
    UPDATE rental_requests 
    SET start_date = '2026-11-15',
        end_date = '2026-11-22',
        created_at = '2026-11-14 09:00:00',
        paid_at = '2026-11-14 09:00:00',
        updated_at = '2026-11-14 09:00:00'
    WHERE id = 11
");
$stmt->execute();
echo "✓ M-Fallmar ID 11 updated\n\n";

// Create audit log for ID 11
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
    ) VALUES (
        'App\\\\Models\\\\RentalRequest',
        11,
        'rental_approved',
        ?,
        ?,
        38,
        '2026-11-14 09:05:00',
        '2026-11-14 09:05:00'
    )
");
$stmt->execute([
    json_encode(['status' => 'pending']),
    json_encode([
        'status' => 'approved',
        'start_date' => '2026-11-15',
        'end_date' => '2026-11-22',
        'receipt_date' => '2026-11-14 09:00:00'
    ])
]);
echo "✓ Audit log created for ID 11\n\n";

echo "=== ALL VIVY RENTALS FIXED ===\n";
