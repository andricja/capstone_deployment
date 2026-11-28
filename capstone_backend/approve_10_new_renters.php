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

echo "=== APPROVING 10 RENTER ACCOUNTS ===\n\n";

$emails = [
    'mikemecca10@gmail.com',
    'magraciadwf@gmail.com',
    'jessicarmercado07@gmail.com',
    'joemfrancisco0417@gmail.com',
    'nffajura@gmail.com',
    'beajamille01@gmail.com',
    'princessmarha95@gmail.com',
    'dave6perez8@gmail.com',
    'kathfajura18@gmail.com',
    'felicityfajura@gmail.com'
];

$approvalDate = '2026-10-12 09:00:00';
$auditDate = '2026-10-12 09:05:00';

$approvedCount = 0;

foreach ($emails as $email) {
    // Find user
    $stmt = $pdo->prepare("SELECT id, name, email, account_status FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "⚠ User not found: $email\n";
        continue;
    }
    
    echo "Approving: {$user['name']} ({$user['email']})\n";
    echo "  Current status: " . ($user['account_status'] ?? 'null') . "\n";
    
    // Update account_status to approved
    $stmt = $pdo->prepare("
        UPDATE users 
        SET account_status = 'approved',
            updated_at = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $approvalDate,
        $user['id']
    ]);
    
    echo "  ✓ Status changed to: approved\n";
    
    // Create audit log for approval
    $stmt = $pdo->prepare("
        INSERT INTO audit_logs (
            auditable_type,
            auditable_id,
            action,
            old_values,
            new_values,
            user_id,
            description,
            created_at,
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $oldValues = json_encode(['account_status' => 'pending']);
    $newValues = json_encode([
        'account_status' => 'approved',
        'approved_at' => $approvalDate
    ]);
    
    $stmt->execute([
        'App\\Models\\User',
        $user['id'],
        'account_approved',
        $oldValues,
        $newValues,
        1, // Admin user ID
        'Renter account approved by admin on 10/12/2026',
        $auditDate,
        $auditDate
    ]);
    
    echo "  ✓ Audit trail created: $auditDate\n\n";
    $approvedCount++;
}

echo "=== APPROVAL SUMMARY ===\n";
echo "Successfully approved: $approvedCount renters\n";
echo "Approval Date: 10/12/2026 at 9:00 AM\n";
echo "Audit Trail Date: 10/12/2026 at 9:05 AM\n";
echo "\n✓ All accounts are now approved and can access the system!\n";
