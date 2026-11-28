<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class FourNewRentersSeeder extends Seeder
{
    public function run()
    {
        // Registration date: October 12, 2026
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
                'created_at' => $registrationDate,
                'updated_at' => $registrationDate,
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
                'created_at' => $registrationDate->copy()->addMinutes(5),
                'updated_at' => $registrationDate->copy()->addMinutes(5),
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
                'created_at' => $registrationDate->copy()->addMinutes(10),
                'updated_at' => $registrationDate->copy()->addMinutes(10),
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
                'created_at' => $registrationDate->copy()->addMinutes(15),
                'updated_at' => $registrationDate->copy()->addMinutes(15),
            ],
        ];

        foreach ($renters as $renterData) {
            $user = User::updateOrCreate(
                ['email' => $renterData['email']],
                $renterData
            );
            
            // Create audit log for CREATE action
            \DB::table('audit_logs')->insert([
                'user_id' => $user->id,
                'action' => 'create',
                'description' => 'Renter account created: ' . $user->name,
                'created_at' => $renterData['created_at'],
                'updated_at' => $renterData['updated_at'],
            ]);
            
            echo "✅ Created renter: {$user->name} ({$user->email})\n";
        }
        
        echo "\n✅ Successfully created 4 renter accounts on 10/12/2026\n";
    }
}
