<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TwoRentersSeeder extends Seeder
{
    /**
     * Seed 6 renter accounts with specific date
     */
    public function run(): void
    {
        $targetDate = Carbon::parse('2026-10-12 09:00:00');
        
        $renters = [
            [
                'name' => 'Gadasco',
                'email' => 'gadasco@gmail.com',
            ],
            [
                'name' => 'Mark Jerick Oruga',
                'email' => 'markjerickoruga02@gmail.com',
            ],
            [
                'name' => 'Joe Renoczon',
                'email' => 'joerenoczon12@gmail.com',
            ],
            [
                'name' => 'Rayden Ibabao',
                'email' => 'ibabaorayden43@gmail.com',
            ],
            [
                'name' => 'Romnick Mores Gado',
                'email' => 'romnickmoresgado@gmail.com',
            ],
            [
                'name' => 'April John Santoc',
                'email' => 'apriljohnsantoc071@gmail.com',
            ],
        ];

        foreach ($renters as $renterData) {
            $user = User::updateOrCreate(
                ['email' => $renterData['email']],
                [
                    'name' => $renterData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'renter',
                    'email_verified_at' => $targetDate,
                    'account_status' => 'approved',
                    'email_verification_code' => null,
                    'email_code_expires_at' => null,
                    'points' => 0,
                    'created_at' => $targetDate,
                    'updated_at' => $targetDate,
                ]
            );

            $this->command->info("✅ Created/Updated: {$user->name} ({$user->email})");
        }

        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════');
        $this->command->info('✅ 6 RENTER ACCOUNTS CREATED!');
        $this->command->info('═══════════════════════════════════════════════');
        $this->command->info('');
        $this->command->info('All renter accounts:');
        $this->command->info('  1. gadasco@gmail.com');
        $this->command->info('  2. markjerickoruga02@gmail.com');
        $this->command->info('  3. joerenoczon12@gmail.com');
        $this->command->info('  4. ibabaorayden43@gmail.com');
        $this->command->info('  5. romnickmoresgado@gmail.com');
        $this->command->info('  6. apriljohnsantoc071@gmail.com');
        $this->command->info('');
        $this->command->info('Password for all: password');
        $this->command->info('Role: renter');
        $this->command->info('Registered: Oct 12, 2026 (10/12/2026)');
        $this->command->info('Status: Verified & Approved ✅');
        $this->command->info('');
    }
}
