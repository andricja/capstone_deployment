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

echo "=== RENTERS WITHOUT ANY RENTAL RECORDS ===\n\n";

// Get all renters who don't have any rental records
$stmt = $pdo->query("
    SELECT 
        u.id,
        u.name,
        u.email,
        u.account_status,
        u.email_verified_at,
        u.created_at
    FROM users u
    LEFT JOIN rental_requests rr ON u.id = rr.renter_id
    WHERE u.role = 'renter'
    AND rr.id IS NULL
    ORDER BY u.id ASC
");

$rentersWithoutRentals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Total Renters Without Rentals: " . count($rentersWithoutRentals) . "\n\n";

if (count($rentersWithoutRentals) == 0) {
    echo "✓ All renters have at least one rental record!\n";
} else {
    $approvedCount = 0;
    $pendingCount = 0;
    
    foreach ($rentersWithoutRentals as $renter) {
        $status = $renter['account_status'] ?? 'unknown';
        $verified = $renter['email_verified_at'] ? '✓ Verified' : '✗ Not Verified';
        
        echo "ID: {$renter['id']}\n";
        echo "Name: {$renter['name']}\n";
        echo "Email: {$renter['email']}\n";
        echo "Status: {$status}\n";
        echo "Email: {$verified}\n";
        echo "Registered: {$renter['created_at']}\n";
        echo "\n";
        
        if ($status == 'approved') {
            $approvedCount++;
        } elseif ($status == 'pending') {
            $pendingCount++;
        }
    }
    
    echo str_repeat("=", 60) . "\n";
    echo "SUMMARY\n";
    echo str_repeat("=", 60) . "\n";
    echo "Total: " . count($rentersWithoutRentals) . " renters without rentals\n";
    echo "- Approved: $approvedCount\n";
    echo "- Pending: $pendingCount\n";
    echo "- Other: " . (count($rentersWithoutRentals) - $approvedCount - $pendingCount) . "\n";
}

// Also show total renter count for comparison
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'renter'");
$totalRenters = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $pdo->query("
    SELECT COUNT(DISTINCT renter_id) as with_rentals 
    FROM rental_requests
");
$rentersWithRentals = $stmt->fetch(PDO::FETCH_ASSOC)['with_rentals'];

echo "\n";
echo str_repeat("=", 60) . "\n";
echo "OVERALL STATISTICS\n";
echo str_repeat("=", 60) . "\n";
echo "Total Renters: $totalRenters\n";
echo "Renters with Rentals: $rentersWithRentals\n";
echo "Renters without Rentals: " . count($rentersWithoutRentals) . "\n";
