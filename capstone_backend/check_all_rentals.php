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

echo "=== CHECKING ALL UPDATED RENTALS ===\n\n";

$rentalIds = [7, 8, 20, 19, 17, 18, 15, 16];

foreach ($rentalIds as $id) {
    $stmt = $pdo->prepare("
        SELECT 
            rr.id,
            rr.start_date,
            rr.end_date,
            rr.created_at as receipt_date,
            u.name as renter_name,
            e.name as equipment_name
        FROM rental_requests rr
        JOIN users u ON rr.renter_id = u.id
        JOIN equipment e ON rr.equipment_id = e.id
        WHERE rr.id = ?
    ");
    $stmt->execute([$id]);
    $rental = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($rental) {
        echo "Rental ID {$rental['id']}: {$rental['renter_name']} - {$rental['equipment_name']}\n";
        echo "  Receipt: {$rental['receipt_date']}\n";
        echo "  Period: {$rental['start_date']} to {$rental['end_date']}\n\n";
    }
}
