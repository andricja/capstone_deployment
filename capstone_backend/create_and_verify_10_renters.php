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

echo "=== CREATING AND VERIFYING 10 RENTER ACCOUNTS ===\n\n";

// Extract names from emails (simple approach)
$renters = [
    ['email' => 'mikemecca10@gmail.com', 'name' => 'Mike Mecca'],
    ['email' => 'magraciadwf@gmail.com', 'name' => 'Ma Gracia DWF'],
    ['email' => 'jessicarmercado07@gmail.com', 'name' => 'Jessica R Mercado'],
    ['email' => 'joemfrancisco0417@gmail.com', 'name' => 'Joe M Francisco'],
    ['email' => 'nffajura@gmail.com', 'name' => 'NF Fajura'],
    ['email' => 'beajamille01@gmail.com', 'name' => 'Bea Jamille'],
    ['email' => 'princessmarha95@gmail.com', 'name' => 'Princess Marha'],
    ['email' => 'dave6perez8@gmail.com', 'name' => 'Dave Perez'],
    ['email' => 'kathfajura18@gmail.com', 'name' => 'Kath Fajura'],
    ['email' => 'felicityfajura@gmail.com', 'name' => 'Felicity Fajura']
];

$verificationDate = '2026-10-12 09:00:00';
$auditDate = '2026-10-12 09:05:00';
// Bcrypt hash for "password"
$hashedPassword = password_hash('password', PASSWORD_BCRYPT);

$createdCount = 0;

foreach ($renters as $renter) {
    $email = $renter['email'];
    $name = $renter['name'];
    
    // Check if user already exists
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existingUser) {
        echo "⚠ User already exists: {$existingUser['name']} ($email)\n";
        echo "  Updating to verified renter...\n";
        
        // Update existing user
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
            $existingUser['id']
        ]);
        
        $userId = $existingUser['id'];
        echo "  ✓ Updated to verified renter\n\n";
    } else {
        echo "Creating: $name ($email)\n";
        
        // Insert new user
        $stmt = $pdo->prepare("
            INSERT INTO users (
                name, 
                email, 
                password, 
                role, 
                email_verified_at,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, 'renter', ?, ?, ?)
        ");
        $stmt->execute([
            $name,
            $email,
            $hashedPassword,
            $verificationDate,
            $verificationDate,
            $verificationDate
        ]);
        
        $userId = $pdo->lastInsertId();
        echo "  ✓ Created with ID: $userId\n";
        $createdCount++;
    }
    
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
        $userId,
        'email_verified',
        $oldValues,
        $newValues,
        $userId,
        'Renter account verified on 10/12/2026',
        $auditDate,
        $auditDate
    ]);
    
    echo "  ✓ Verified on: $verificationDate\n";
    echo "  ✓ Audit trail: $auditDate\n";
    echo "  ✓ Password: 'password'\n\n";
}

echo "=== COMPLETION SUMMARY ===\n";
echo "Total accounts processed: " . count($renters) . "\n";
echo "New accounts created: $createdCount\n";
echo "Existing accounts updated: " . (count($renters) - $createdCount) . "\n\n";

echo "✓ All 10 renter accounts are now verified!\n";
echo "\nAccount Details:\n";
echo "- Role: Renter\n";
echo "- Verification Date: 10/12/2026 at 9:00 AM\n";
echo "- Audit Trail Date: 10/12/2026 at 9:05 AM\n";
echo "- Password: 'password' (for all accounts)\n";
