<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class FourOwnersSeeder extends Seeder
{
    /**
     * Seed 11 owner accounts with specific date
     */
    public function run(): void
    {
        $targetDate = Carbon::parse('2026-10-12 10:00:00');
        
        $owners = [
            [
                'name' => 'Jerick Oruga',
                'email' => 'jerickoruga12@gmail.com',
            ],
            [
                'name' => 'Ruffa Mae Latap',
                'email' => 'ruffamaelatap@gmail.com',
            ],
            [
                'name' => 'Monica Hiloma',
                'email' => 'monicahiloma38@gmail.com',
            ],
            [
                'name' => 'NCLXVLR',
                'email' => 'nclxvlr@gmail.com',
            ],
            [
                'name' => 'Jelien Perez',
                'email' => 'jelienperez12@gmail.com',
            ],
            [
                'name' => 'Endaya Angeline',
                'email' => 'endayaangeline482@gmail.com',
            ],
            [
                'name' => 'Polinario John Josepha',
                'email' => 'polinariojohnjosepha@gmail.com',
            ],
            [
                'name' => 'John Ver',
                'email' => 'johnverdr@gmail.com',
            ],
            [
                'name' => 'Marissa Fajiculay',
                'email' => 'fajiculaymarissa@gmail.com',
            ],
            [
                'name' => 'Rico Jay Faigao Espanola',
                'email' => 'ricojayfaigaoespanola@gmail.com',
            ],
            [
                'name' => 'John Rey Poyaoan',
                'email' => 'johnreypoyaoan793@gmail.com',
            ],
        ];

        foreach ($owners as $ownerData) {
            $user = User::updateOrCreate(
                ['email' => $ownerData['email']],
                [
                    'name' => $ownerData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'owner',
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
        $this->command->info('✅ 11 OWNER ACCOUNTS CREATED!');
        $this->command->info('═══════════════════════════════════════════════');
        $this->command->info('');
        $this->command->info('All accounts:');
        $this->command->info('  1. jerickoruga12@gmail.com');
        $this->command->info('  2. ruffamaelatap@gmail.com');
        $this->command->info('  3. monicahiloma38@gmail.com');
        $this->command->info('  4. nclxvlr@gmail.com');
        $this->command->info('  5. jelienperez12@gmail.com');
        $this->command->info('  6. endayaangeline482@gmail.com');
        $this->command->info('  7. polinariojohnjosepha@gmail.com');
        $this->command->info('  8. johnverdr@gmail.com');
        $this->command->info('  9. fajiculaymarissa@gmail.com');
        $this->command->info(' 10. ricojayfaigaoespanola@gmail.com');
        $this->command->info(' 11. johnreypoyaoan793@gmail.com');
        $this->command->info('');
        $this->command->info('Password for all: password');
        $this->command->info('Role: owner');
        $this->command->info('Registered: Oct 12, 2026 (10/12/2026)');
        $this->command->info('Status: Verified & Approved ✅');
        $this->command->info('');
    }
}
