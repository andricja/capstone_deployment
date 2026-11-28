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

echo "=== VERIFYING 10 RENTER ACCOUNTS ===\n\n";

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

$verificationDate = '2026-10-12 09:00:00';
$auditDate = '2026-10-12 09:05:00';
// Bcrypt hash for "password"
$hashedPassword = password_hash('password', PASSWORD_BCRYPT);

$verifiedCount = 0;
$notFoundEmails = [];

foreach ($emails as $email) {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        $notFoundEmails[] = $email;
        echo "⚠ User not found: $email\n";
        continue;
    }
    
    echo "Processing: {$user['name']} ({$user['email']})\n";
    
    // Update user: set role to renter, verify email, set password, update timestamps
    $stmt = $pdo->prepare("
        UPDATE users 
        SET role = 'renter',
            email_verified_at = ?,
            password = ?,
            updated_at = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $verificationDate,
        $hashedPassword,
        $verificationDate,
        $user['id']
    ]);
    
    echo "  ✓ Role: renter\n";
    echo "  ✓ Email verified: $verificationDate\n";
    echo "  ✓ Password: 'password'\n";
    
    // Create audit log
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
    
    $oldValues = json_encode(['email_verified_at' => null]);
    $newValues = json_encode([
        'role' => 'renter',
        'email_verified_at' => $verificationDate,
        'verified' => true
    ]);
    
    $stmt->execute([
        'App\\Models\\User',
        $user['id'],
        'email_verified',
        $oldValues,
        $newValues,
        $user['id'],
        'Renter account verified on 10/12/2026',
        $auditDate,
        $auditDate
    ]);
    
    echo "  ✓ Audit trail created: $auditDate\n\n";
    $verifiedCount++;
}

echo "=== VERIFICATION SUMMARY ===\n";
echo "Successfully verified: $verifiedCount renters\n";

if (!empty($notFoundEmails)) {
    echo "\nUsers not found in database:\n";
    foreach ($notFoundEmails as $email) {
        echo "- $email\n";
    }
    echo "\nNote: These users need to be created first before verification.\n";
} else {
    echo "\n✓ All 10 renter accounts verified successfully!\n";
}

echo "\nVerification Date: 10/12/2026 at 9:00 AM\n";
echo "Audit Trail Date: 10/12/2026 at 9:05 AM\n";
echo "Password for all accounts: 'password'\n";
