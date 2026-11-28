<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AngelicaUserSeeder extends Seeder
{
    /**
     * Seed a verified user account for Angelica.
     * Can be run safely without deleting other data.
     */
    public function run(): void
    {
        // Check if user already exists
        $existingUser = User::where('email', 'angelicabejer07@gmail.com')->first();

        if ($existingUser) {
            $this->command->warn('⚠️  User already exists! Updating account...');
            
            // Update existing user to be verified and approved
            $existingUser->update([
                'name' => 'Angelica Bejer',
                'password' => Hash::make('angelicabejer'),
                'email_verified_at' => now(),
                'account_status' => 'approved',
                'email_verification_code' => null,
                'email_code_expires_at' => null,
                'admin_rejection_reason' => null,
            ]);

            $this->command->info('✅ User account updated successfully!');
        } else {
            // Create new verified user
            $user = User::create([
                'name' => 'Angelica Bejer',
                'email' => 'angelicabejer07@gmail.com',
                'password' => Hash::make('angelicabejer'),
                'role' => 'renter', // Change to 'owner' or 'admin' if needed
                'email_verified_at' => now(),
                'account_status' => 'approved',
                'email_verification_code' => null,
                'email_code_expires_at' => null,
                'points' => 0,
            ]);

            $this->command->info('✅ User account created successfully!');
        }

        $this->command->info('');
        $this->command->info('📧 Email: angelicabejer07@gmail.com');
        $this->command->info('🔑 Password: angelicabejer');
        $this->command->info('👤 Role: renter');
        $this->command->info('✅ Status: Verified & Approved - Ready to login!');
        $this->command->info('');
    }
}
