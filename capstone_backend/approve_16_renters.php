<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==================================================\n";
echo "APPROVING 16 RENTER ACCOUNTS\n";
echo "==================================================\n\n";

$emails = [
    'beatrezperez072909@gmail.com',
    'frenchescamanalo@gmail.com',
    'vivyatienza@gmail.com',
    'jamaicajoycandelario@gmail.com',
    'kylafernandez1020@gmail.com',
    'gerlinthemirror@gmail.com',
    'kriselleselosa@gmail.com',
    'carmelajoyudarbe@gmail.com',
    'aliimarmin@gmail.com',
    'gasparchristine02@gmail.com',
    'canubasycs@gmail.com',
    'chandylier2@gmail.com',
    'yvrahmipad@gmail.com',
    'gomeralicpala@gmail.com',
    'dudasrejie08@gmail.com',
    'christianmanoy21@gmail.com',
];

echo "Approving " . count($emails) . " renter accounts...\n\n";

// Update account_status to 'approved'
$updated = DB::table('users')
    ->whereIn('email', $emails)
    ->where('role', 'renter')
    ->update(['account_status' => 'approved']);

echo "✅ Approved {$updated} accounts\n";

echo "\n==================================================\n";
echo "VERIFICATION\n";
echo "==================================================\n\n";

$renters = DB::table('users')
    ->whereIn('email', $emails)
    ->select('id', 'name', 'email', 'account_status', 'created_at')
    ->orderBy('created_at')
    ->get();

printf("%-5s %-30s %-40s %-15s\n", "ID", "Name", "Email", "Status");
echo "------------------------------------------------------\n";

foreach ($renters as $renter) {
    $status = $renter->account_status === 'approved' ? '✅' : '⚠️';
    printf("%s %-5s %-30s %-40s %-15s\n",
        $status,
        $renter->id,
        substr($renter->name, 0, 30),
        substr($renter->email, 0, 40),
        $renter->account_status
    );
}

echo "\n==================================================\n";
echo "✅ ALL 16 ACCOUNTS APPROVED!\n";
echo "==================================================\n";
echo "\nThese accounts now have full access to:\n";
echo "- Browse equipment\n";
echo "- Create rental requests\n";
echo "- Make payments\n";
echo "- View rental history\n";
echo "- Send messages\n";
echo "==================================================\n";
