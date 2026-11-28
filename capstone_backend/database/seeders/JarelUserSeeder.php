<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JarelUserSeeder extends Seeder
{
    /**
     * Seed a verified OWNER account for Jarel.
     * Can be run safely without deleting other data.
     */
    public function run(): void
    {
        // Check if user already exists
        $existingUser = User::where('email', 'jareljambalos@gmail.com')->first();

        if ($existingUser) {
            $this->command->warn('⚠️  User already exists! Updating account...');
            
            // Update existing user to be verified and approved OWNER
            $existingUser->update([
                'name' => 'Jarel Jambalos',
                'password' => Hash::make('jareljambalos'),
                'role' => 'owner', // OWNER role
                'email_verified_at' => now(),
                'account_status' => 'approved',
                'email_verification_code' => null,
                'email_code_expires_at' => null,
                'admin_rejection_reason' => null,
            ]);

            $this->command->info('✅ Owner account updated successfully!');
        } else {
            // Create new verified OWNER user
            $user = User::create([
                'name' => 'Jarel Jambalos',
                'email' => 'jareljambalos@gmail.com',
                'password' => Hash::make('jareljambalos'),
                'role' => 'owner', // OWNER role - can list equipment
                'email_verified_at' => now(),
                'account_status' => 'approved',
                'email_verification_code' => null,
                'email_code_expires_at' => null,
                'points' => 0,
            ]);

            $this->command->info('✅ Owner account created successfully!');
        }

        $this->command->info('');
        $this->command->info('📧 Email: jareljambalos@gmail.com');
        $this->command->info('🔑 Password: jareljambalos');
        $this->command->info('👤 Role: OWNER 🚜');
        $this->command->info('✅ Status: Verified & Approved - Ready to login!');
        $this->command->info('🎯 Can: List equipment, manage rentals, view earnings');
        $this->command->info('');
    }
}
