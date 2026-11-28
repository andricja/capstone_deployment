<?php
// Test the login API endpoint with cURL

$url = 'http://localhost:8001/api/login';
$data = [
    'email' => 'admin@gmail.com',
    'password' => 'password'
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

echo "=== TESTING LOGIN API ===\n";
echo "URL: $url\n";
echo "Email: {$data['email']}\n\n";

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n\n";

if ($error) {
    echo "cURL Error: $error\n\n";
}

echo "Response:\n";
echo $response . "\n";

if ($httpCode === 500) {
    echo "\n=== CHECKING LARAVEL LOG FOR RECENT ERRORS ===\n";
    $logFile = __DIR__ . '/storage/logs/laravel.log';
    if (file_exists($logFile)) {
        $lines = file($logFile);
        $recentLines = array_slice($lines, -50);
        foreach ($recentLines as $line) {
            if (stripos($line, 'error') !== false || stripos($line, 'exception') !== false) {
                echo $line;
            }
        }
    }
}
?>
