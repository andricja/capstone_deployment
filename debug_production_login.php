<?php
/**
 * Production Login Debug Script
 * Upload this to: domains/ferms.net/public_html/debug_login.php
 * Access via: https://ferms.net/debug_login.php
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>FERMS Production Login Debug</h1>";
echo "<hr>";

// 1. Check if Laravel is accessible
echo "<h2>1. Laravel Bootstrap Check</h2>";
try {
    require __DIR__ . '/vendor/autoload.php';
    echo "✓ Composer autoload successful<br>";
    
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "✓ Laravel bootstrap successful<br>";
    
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "✓ Kernel instantiated<br>";
} catch (Exception $e) {
    echo "✗ Bootstrap Error: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    exit;
}

// 2. Check database connection
echo "<h2>2. Database Connection</h2>";
try {
    $pdo = DB::connection()->getPdo();
    echo "✓ Database connected<br>";
    echo "Database: " . DB::connection()->getDatabaseName() . "<br>";
} catch (Exception $e) {
    echo "✗ Database Error: " . $e->getMessage() . "<br>";
}

// 3. Check audit_logs table
echo "<h2>3. Audit Logs Table Check</h2>";
try {
    $count = DB::table('audit_logs')->count();
    echo "✓ audit_logs table accessible<br>";
    echo "Total audit logs: " . $count . "<br>";
    
    // Check table structure
    $columns = DB::select("SHOW COLUMNS FROM audit_logs");
    echo "Columns: " . implode(', ', array_column($columns, 'Field')) . "<br>";
} catch (Exception $e) {
    echo "✗ Audit Logs Error: " . $e->getMessage() . "<br>";
}

// 4. Check users table
echo "<h2>4. Users Table Check</h2>";
try {
    $userCount = DB::table('users')->count();
    echo "✓ users table accessible<br>";
    echo "Total users: " . $userCount . "<br>";
    
    // Check for admin
    $admin = DB::table('users')->where('email', 'admin@gmail.com')->first();
    if ($admin) {
        echo "✓ Admin user found (ID: {$admin->id})<br>";
        echo "Admin status: {$admin->account_status}<br>";
    } else {
        echo "✗ Admin user not found<br>";
    }
} catch (Exception $e) {
    echo "✗ Users Error: " . $e->getMessage() . "<br>";
}

// 5. Test AuditService
echo "<h2>5. AuditService Test</h2>";
try {
    // Manually create audit log to test
    $auditLog = DB::table('audit_logs')->insert([
        'user_id' => null,
        'action' => 'test_debug',
        'auditable_type' => null,
        'auditable_id' => null,
        'old_values' => null,
        'new_values' => null,
        'description' => 'Debug script test',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Debug Script',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    if ($auditLog) {
        echo "✓ Successfully created test audit log<br>";
        
        // Clean up
        DB::table('audit_logs')->where('action', 'test_debug')->delete();
        echo "✓ Test audit log cleaned up<br>";
    }
} catch (Exception $e) {
    echo "✗ AuditService Error: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// 6. Check Laravel log file
echo "<h2>6. Recent Laravel Errors</h2>";
try {
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $lines = file($logFile);
        $errorLines = array_filter($lines, function($line) {
            return stripos($line, 'ERROR') !== false || 
                   stripos($line, 'Exception') !== false ||
                   stripos($line, 'login') !== false;
        });
        
        $recentErrors = array_slice($errorLines, -10);
        
        if (!empty($recentErrors)) {
            echo "<pre style='background:#f5f5f5;padding:10px;overflow:auto;max-height:300px;'>";
            echo htmlspecialchars(implode('', $recentErrors));
            echo "</pre>";
        } else {
            echo "No recent errors found in log<br>";
        }
    } else {
        echo "Log file not found<br>";
    }
} catch (Exception $e) {
    echo "✗ Log Error: " . $e->getMessage() . "<br>";
}

// 7. Environment info
echo "<h2>7. Environment Info</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Laravel Version: " . app()->version() . "<br>";
echo "APP_ENV: " . env('APP_ENV') . "<br>";
echo "APP_DEBUG: " . (env('APP_DEBUG') ? 'true' : 'false') . "<br>";

echo "<hr>";
echo "<p><strong>Debug complete. Check results above.</strong></p>";
echo "<p style='color:red;'>⚠️ IMPORTANT: Delete this file after debugging!</p>";
?>
