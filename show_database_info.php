<?php
/**
 * Show Database Information
 */

require __DIR__ . '/capstone_backend/vendor/autoload.php';

$app = require_once __DIR__ . '/capstone_backend/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   DATABASE CONNECTION INFO\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$dbConfig = config('database.connections.mysql');

echo "📊 CURRENT DATABASE SETTINGS:\n";
echo "   Host:     {$dbConfig['host']}\n";
echo "   Port:     {$dbConfig['port']}\n";
echo "   Database: {$dbConfig['database']}\n";
echo "   Username: {$dbConfig['username']}\n";
echo "   Password: " . (empty($dbConfig['password']) ? '(empty)' : '(set)') . "\n\n";

echo "🔍 TESTING CONNECTION:\n";
try {
    $pdo = DB::connection()->getPdo();
    echo "   ✅ Connection successful!\n\n";
    
    // Show current database
    $currentDb = DB::select('SELECT DATABASE() as db')[0]->db;
    echo "   📂 Currently using database: {$currentDb}\n\n";
    
    // Count users
    $userCount = User::count();
    echo "   👥 Total users in this database: {$userCount}\n\n";
    
    // Show user breakdown
    echo "   User breakdown:\n";
    $owners = User::where('role', 'owner')->count();
    $renters = User::where('role', 'renter')->count();
    $admins = User::where('role', 'admin')->count();
    
    echo "   - Owners:  {$owners}\n";
    echo "   - Renters: {$renters}\n";
    echo "   - Admins:  {$admins}\n\n";
    
} catch (\Exception $e) {
    echo "   ❌ Connection failed: {$e->getMessage()}\n\n";
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "   WHERE TO FIND THIS DATA IN LARAGON\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "1. Open Laragon\n";
echo "2. Click 'Database' button (or HeidiSQL/phpMyAdmin)\n";
echo "3. Look for database named: '{$dbConfig['database']}'\n";
echo "4. Open the 'users' table\n";
echo "5. You should see {$userCount} records\n\n";

echo "OR use MySQL command line:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "mysql -u root -p\n";
echo "USE {$dbConfig['database']};\n";
echo "SELECT COUNT(*) FROM users;\n";
echo "SELECT id, name, email, role FROM users LIMIT 10;\n\n";

echo "✅ Check complete!\n";
