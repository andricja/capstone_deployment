<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipment;
use Carbon\Carbon;

class MultipleOwnersEquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // List of owner emails
        $ownerEmails = [
            'monicahiloma38@gmail.com',
            'nclxvlr@gmail.com',
            'jelienperez12@gmail.com',
            'endayaangeline482@gmail.com',
            'polinariojohnjosepha@gmail.com',
            'johnverdr@gmail.com',
            'fajiculaymarissa@gmail.com',
            'ricojayfaigaoespanola@gmail.com',
            'johnreypoyaoan793@gmail.com',
        ];

        // Date for all equipment (October 12, 2026)
        $createdDate = Carbon::create(2026, 10, 12, 10, 0, 0);
        
        // Equipment expiry date (1 year from created date)
        $expiryDate = $createdDate->copy()->addYear();

        // Equipment template data
        $equipmentTemplates = [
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

        $this->command->info('==================================================');
        $this->command->info('Creating Equipment for Multiple Owners');
        $this->command->info('==================================================');
        $this->command->info('');

        $totalCreated = 0;
        $ownerCount = 0;

        // Loop through each owner
        foreach ($ownerEmails as $email) {
            $owner = User::where('email', $email)->first();

            if (!$owner) {
                $this->command->warn("⚠️  Owner not found: {$email} - Skipping");
                continue;
            }

            $ownerCount++;
            $this->command->info("👤 Owner #{$ownerCount}: {$owner->name} ({$email})");

            // Create equipment for this owner
            foreach ($equipmentTemplates as $template) {
                $equipment = Equipment::updateOrCreate(
                    [
                        'owner_id' => $owner->id,
                        'name' => $template['name'],
                    ],
                    [
                        'category' => $template['category'],
                        'description' => $template['description'],
                        'pricing_model' => $template['pricing_model'],
                        'price_per_equipment' => $template['price_per_equipment'],
                        'price_per_hectare' => $template['price_per_hectare'],
                        'image' => $template['image'],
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

                $totalCreated++;
                
                $price = $template['pricing_model'] === 'per_equipment' 
                    ? "₱" . number_format($template['price_per_equipment'], 2) . "/equipment" 
                    : "₱" . number_format($template['price_per_hectare'], 2) . "/hectare";
                    
                $this->command->info("   ✅ {$template['name']} - {$price}");
            }

            $this->command->info('');
        }

        $this->command->info('==================================================');
        $this->command->info("✅ SEEDING COMPLETE!");
        $this->command->info('==================================================');
        $this->command->info("Owners Processed: {$ownerCount}");
        $this->command->info("Equipment Created: {$totalCreated} items");
        $this->command->info("Equipment per Owner: 5 items");
        $this->command->info('==================================================');
        $this->command->info('');
        $this->command->info('Equipment Details:');
        $this->command->info('1. Manual Sprayer - ₱500/equipment');
        $this->command->info('2. Hand tractor2 - ₱2,100/equipment');
        $this->command->info('3. Farmall2 - ₱3,000/hectare');
        $this->command->info('4. Hand tractor - ₱2,100/equipment');
        $this->command->info('5. Farmall - ₱3,000/hectare');
        $this->command->info('');
        $this->command->info('Location: Brgy. Panggulayan, Pinamalayan');
        $this->command->info('Status: Pending (awaiting admin approval)');
        $this->command->info('Date: October 12, 2026');
        $this->command->info('==================================================');
    }
}
