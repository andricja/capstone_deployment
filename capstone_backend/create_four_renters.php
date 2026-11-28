<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

echo "==================================================\n";
echo "CREATING 4 NEW RENTER ACCOUNTS\n";
echo "==================================================\n\n";

// Registration date: October 12, 2026, 9:00 AM
$registrationDate = Carbon::create(2026, 10, 12, 9, 0, 0);

$renters = [
    [
        'name' => 'Ken Montales',
        'email' => 'montalesken2@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'renter',
        'contact_number' => '09123456789',
        'municipality' => 'Calapan City',
        'barangay' => 'Barangay 1',
        'province' => 'Oriental Mindoro',
        'time_offset' => 0, // 9:00 AM
    ],
    [
        'name' => 'Nica Pauline Jambalos',
        'email' => 'nicapaulinejambalos20.2003@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'renter',
        'contact_number' => '09234567890',
        'municipality' => 'Calapan City',
        'barangay' => 'Barangay 2',
        'province' => 'Oriental Mindoro',
        'time_offset' => 5, // 9:05 AM
    ],
    [
        'name' => 'Jaymar Semilla',
        'email' => 'semillajaymar37@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'renter',
        'contact_number' => '09345678901',
        'municipality' => 'Calapan City',
        'barangay' => 'Barangay 3',
        'province' => 'Oriental Mindoro',
        'time_offset' => 10, // 9:10 AM
    ],
    [
        'name' => 'Marie Siena',
        'email' => 'mariesienaa12345@gmail.com',
        'password' => Hash::make('password'),
        'role' => 'renter',
        'contact_number' => '09456789012',
        'municipality' => 'Calapan City',
        'barangay' => 'Barangay 4',
        'province' => 'Oriental Mindoro',
        'time_offset' => 15, // 9:15 AM
    ],
];

$created = 0;

foreach ($renters as $renterData) {
    $timeOffset = $renterData['time_offset'];
    unset($renterData['time_offset']);
    
    $timestamp = $registrationDate->copy()->addMinutes($timeOffset);
    
    // Check if user already exists
    $existingUser = DB::table('users')
        ->where('email', $renterData['email'])
        ->first();
    
    if ($existingUser) {
        echo "⚠️  User already exists: {$renterData['name']} ({$renterData['email']})\n";
        echo "   Updating to renter role and date to 10/12/2026...\n";
        
        DB::table('users')
            ->where('email', $renterData['email'])
            ->update([
                'name' => $renterData['name'],
                'role' => 'renter',
                'contact_number' => $renterData['contact_number'],
                'municipality' => $renterData['municipality'],
                'barangay' => $renterData['barangay'],
                'province' => $renterData['province'],
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        
        $userId = $existingUser->id;
        
        // Update existing audit logs to Oct 12, 2026
        DB::table('audit_logs')
            ->where('user_id', $userId)
            ->update([
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        
    } else {
        // Create new user
        $userId = DB::table('users')->insertGetId([
            'name' => $renterData['name'],
            'email' => $renterData['email'],
            'password' => $renterData['password'],
            'role' => $renterData['role'],
            'contact_number' => $renterData['contact_number'],
            'municipality' => $renterData['municipality'],
            'barangay' => $renterData['barangay'],
            'province' => $renterData['province'],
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
        
        echo "✅ Created renter: {$renterData['name']} ({$renterData['email']})\n";
    }
    
    $created++;
}

echo "\n==================================================\n";
echo "VERIFICATION\n";
echo "==================================================\n\n";

// Verify the renters
$verifyRenters = DB::table('users')
    ->whereIn('email', [
        'montalesken2@gmail.com',
        'nicapaulinejambalos20.2003@gmail.com',
        'semillajaymar37@gmail.com',
        'mariesienaa12345@gmail.com'
    ])
    ->select('id', 'name', 'email', 'role', 'created_at')
    ->get();

printf("%-5s %-30s %-20s %-12s %-10s\n", "ID", "Name", "Role", "Date", "Time");
echo "------------------------------------------------------\n";

foreach ($verifyRenters as $renter) {
    $date = date('Y-m-d', strtotime($renter->created_at));
    $time = date('H:i:s', strtotime($renter->created_at));
    $status = $date === '2026-10-12' ? '✅' : '⚠️';
    
    printf("%s %-5s %-30s %-20s %-12s %-10s\n",
        $status,
        $renter->id,
        substr($renter->name, 0, 30),
        $renter->role,
        $date,
        $time
    );
}

echo "\n==================================================\n";
echo "✅ Process complete! Processed {$created} renter accounts\n";
echo "==================================================\n";
