<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

echo "==================================================\n";
echo "CREATING 16 RENTER ACCOUNTS\n";
echo "==================================================\n\n";

// Registration date: October 12, 2026, starting at 9:00 AM
$baseDate = Carbon::create(2026, 10, 12, 9, 0, 0);

$renters = [
    ['email' => 'beatrezperez072909@gmail.com', 'name' => 'Beatrez Perez'],
    ['email' => 'frenchescamanalo@gmail.com', 'name' => 'Frenchesca Manalo'],
    ['email' => 'vivyatienza@gmail.com', 'name' => 'Vivy Atienza'],
    ['email' => 'jamaicajoycandelario@gmail.com', 'name' => 'Jamaica Joy Candelario'],
    ['email' => 'kylafernandez1020@gmail.com', 'name' => 'Kyla Fernandez'],
    ['email' => 'gerlinthemirror@gmail.com', 'name' => 'Gerlin'],
    ['email' => 'kriselleselosa@gmail.com', 'name' => 'Kriselle Selosa'],
    ['email' => 'carmelajoyudarbe@gmail.com', 'name' => 'Carmela Joy Udarbe'],
    ['email' => 'aliimarmin@gmail.com', 'name' => 'Ali Marmin'],
    ['email' => 'gasparchristine02@gmail.com', 'name' => 'Christine Gaspar'],
    ['email' => 'canubasycs@gmail.com', 'name' => 'YCS Canubas'],
    ['email' => 'chandylier2@gmail.com', 'name' => 'Chandylier'],
    ['email' => 'yvrahmipad@gmail.com', 'name' => 'Yvrah Mipad'],
    ['email' => 'gomeralicpala@gmail.com', 'name' => 'Alic Pala Gomer'],
    ['email' => 'dudasrejie08@gmail.com', 'name' => 'Rejie Dudas'],
    ['email' => 'christianmanoy21@gmail.com', 'name' => 'Christian Manoy'],
];

$password = Hash::make('password');
$created = 0;
$updated = 0;

foreach ($renters as $index => $renterData) {
    // Stagger registration times by 3 minutes each
    $timestamp = $baseDate->copy()->addMinutes($index * 3);
    
    // Check if user already exists
    $existingUser = DB::table('users')->where('email', $renterData['email'])->first();
    
    if ($existingUser) {
        echo "⚠️  User exists: {$renterData['email']}\n";
        echo "   Updating to renter with Oct 12, 2026 date...\n";
        
        DB::table('users')
            ->where('email', $renterData['email'])
            ->update([
                'name' => $renterData['name'],
                'role' => 'renter',
                'password' => $password,
                'email_verified_at' => $timestamp,
                'account_status' => 'email_verified',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        
        $userId = $existingUser->id;
        
        // Update audit logs
        DB::table('audit_logs')
            ->where('user_id', $userId)
            ->update([
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        
        $updated++;
    } else {
        // Create new user
        $userId = DB::table('users')->insertGetId([
            'name' => $renterData['name'],
            'email' => $renterData['email'],
            'password' => $password,
            'role' => 'renter',
            'email_verified_at' => $timestamp,
            'account_status' => 'email_verified',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        
        // Create audit log
        DB::table('audit_logs')->insert([
            'user_id' => $userId,
            'action' => 'create',
            'description' => 'Renter account created: ' . $renterData['name'],
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        
        echo "✅ Created: {$renterData['name']} ({$renterData['email']})\n";
        $created++;
    }
}

echo "\n==================================================\n";
echo "SUMMARY\n";
echo "==================================================\n";
echo "Created: {$created} accounts\n";
echo "Updated: {$updated} accounts\n";
echo "Total processed: " . ($created + $updated) . " accounts\n";

echo "\n==================================================\n";
echo "VERIFICATION\n";
echo "==================================================\n\n";

$emails = array_column($renters, 'email');
$verifyRenters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'role', 'email_verified_at', 'account_status', 'created_at')
    ->orderBy('created_at')
    ->get();

printf("%-5s %-30s %-20s %-20s %-15s\n", "ID", "Name", "Email", "Date", "Status");
echo "------------------------------------------------------\n";

foreach ($verifyRenters as $renter) {
    $date = date('Y-m-d H:i', strtotime($renter->created_at));
    $isOct12 = date('Y-m-d', strtotime($renter->created_at)) === '2026-10-12';
    $isVerified = $renter->email_verified_at && $renter->account_status === 'email_verified';
    $status = ($isOct12 && $isVerified) ? '✅' : '⚠️';
    
    printf("%s %-5s %-30s %-20s %-20s %-15s\n",
        $status,
        $renter->id,
        substr($renter->name, 0, 30),
        substr($renter->email, 0, 20) . '...',
        $date,
        $renter->account_status
    );
}

echo "\n==================================================\n";
echo "✅ ALL ACCOUNTS READY!\n";
echo "==================================================\n";
echo "\nLogin Credentials:\n";
echo "- Email: [any of the 16 emails above]\n";
echo "- Password: password\n";
echo "- Registration Date: October 12, 2026\n";
echo "- Status: email_verified (Awaiting Approval)\n";
echo "==================================================\n";
