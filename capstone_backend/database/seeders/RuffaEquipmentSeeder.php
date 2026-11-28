<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipment;
use Carbon\Carbon;

class RuffaEquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find the owner by email
        $owner = User::where('email', 'ruffamaelatap@gmail.com')->first();

        if (!$owner) {
            $this->command->error('Owner ruffamaelatap@gmail.com not found! Run FourOwnersSeeder first.');
            return;
        }

        $this->command->info("Creating equipment for {$owner->name} (ID: {$owner->id})");

        // Date for all equipment (October 12, 2026)
        $createdDate = Carbon::create(2026, 10, 12, 10, 0, 0);
        
        // Equipment expiry date (1 year from created date)
        $expiryDate = $createdDate->copy()->addYear();

        // Equipment data
        $equipmentList = [
            [
                'name' => 'Manual Sprayer',
                'category' => 'sprayer',
                'description' => 'Manual sprayer for efficient crop protection and fertilizer application.',
                'pricing_model' => 'per_equipment',
                'price_per_equipment' => 500.00,
                'price_per_hectare' => null,
                'image' => 'equipment/manual-sprayer.jpg',
            ],
            [
                'name' => 'Hand tractor2',
                'category' => 'tractor',
                'description' => 'Compact hand tractor for small to medium-sized farms. Perfect for plowing and harrowing.',
                'pricing_model' => 'per_equipment',
                'price_per_equipment' => 2100.00,
                'price_per_hectare' => null,
                'image' => 'equipment/hand-tractor2.jpg',
            ],
            [
                'name' => 'Farmall2',
                'category' => 'cultivator',
                'description' => 'High-quality cultivator for effective soil preparation and weed control.',
                'pricing_model' => 'per_hectare',
                'price_per_equipment' => null,
                'price_per_hectare' => 3000.00,
                'image' => 'equipment/farmall2.jpg',
            ],
            [
                'name' => 'Hand tractor',
                'category' => 'tractor',
                'description' => 'Reliable hand tractor ideal for various farming operations.',
                'pricing_model' => 'per_equipment',
                'price_per_equipment' => 2100.00,
                'price_per_hectare' => null,
                'image' => 'equipment/hand-tractor.jpg',
            ],
            [
                'name' => 'Farmall',
                'category' => 'cultivator',
                'description' => 'Premium cultivator designed for efficient land preparation.',
                'pricing_model' => 'per_hectare',
                'price_per_equipment' => null,
                'price_per_hectare' => 3000.00,
                'image' => 'equipment/farmall.jpg',
            ],
        ];

        // Create each equipment
        foreach ($equipmentList as $index => $equipmentData) {
            $equipment = Equipment::updateOrCreate(
                [
                    'owner_id' => $owner->id,
                    'name' => $equipmentData['name'],
                ],
                [
                    'category' => $equipmentData['category'],
                    'description' => $equipmentData['description'],
                    'pricing_model' => $equipmentData['pricing_model'],
                    'price_per_equipment' => $equipmentData['price_per_equipment'],
                    'price_per_hectare' => $equipmentData['price_per_hectare'],
                    'image' => $equipmentData['image'],
                    'status' => 'pending',
                    
                    // Location data (Brgy. Panggulayan, Pinamalayan)
                    'location' => 'Pinamalayan',
                    'municipality' => 'Pinamalayan',
                    'barangay' => 'Panggulayan',
                    'province' => 'Oriental Mindoro',
                    'latitude' => 13.0445,
                    'longitude' => 121.4737,
                    
                    // Transportation settings
                    'transportation_fee' => 0,
                    'transportation_fee_per_km' => 50.00,
                    'free_distance_km' => 0,
                    'base_transportation_fee' => 0,
                    
                    // Dates
                    'approval_expires_at' => $expiryDate,
                    'created_at' => $createdDate,
                    'updated_at' => $createdDate,
                ]
            );

            $price = $equipmentData['pricing_model'] === 'per_equipment' 
                ? "₱" . number_format($equipmentData['price_per_equipment'], 2) . "/equipment" 
                : "₱" . number_format($equipmentData['price_per_hectare'], 2) . "/hectare";
                
            $this->command->info("✅ Created: {$equipmentData['name']} - {$price}");
        }

        $this->command->info('');
        $this->command->info('==================================================');
        $this->command->info('✅ Successfully created 5 equipment items!');
        $this->command->info('==================================================');
        $this->command->info("Owner: {$owner->name} ({$owner->email})");
        $this->command->info("Location: Brgy. Panggulayan, Pinamalayan");
        $this->command->info("Date: October 12, 2026");
        $this->command->info("Status: Pending (awaiting admin approval)");
        $this->command->info('==================================================');
    }
}
