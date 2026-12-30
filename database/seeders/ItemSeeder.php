<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'type' => 'lost',
                'name' => 'Black AirPods Pro',
                'photo_path' => 'airpods.jpeg',
                'category' => 'Electronics',
                'campus_region' => 'Anggrek',
                'campus_location' => 'Library',
                'reported_at' => now()->subDays(1),
                'description' => 'Lost my black AirPods Pro near the library. The case has a small scratch.',
                'is_deposited' => false,
            ],
            [
                'type' => 'found',
                'name' => 'Blue Water Bottle',
                'category' => 'Accessories',
                'campus_region' => 'Syahdan & Kijang',
                'campus_location' => 'Student Lounge',
                'reported_at' => now()->subDays(2),
                'description' => 'Found a blue water bottle left on a table.',
                'is_deposited' => true,
            ],
            [
                'type' => 'lost',
                'name' => 'Student ID Card',
                'category' => 'Documents',
                'campus_region' => 'Alam Sutera',
                'campus_location' => 'Main Lobby',
                'reported_at' => now()->subDays(3),
                'description' => 'Lost my BINUS student ID card. Please contact me if found.',
                'is_deposited' => false,
            ],
            [
                'type' => 'found',
                'name' => 'Black Umbrella',
                'category' => 'Accessories',
                'campus_region' => 'Bandung',
                'campus_location' => 'Canteen',
                'reported_at' => now()->subDays(4),
                'description' => 'Found a black folding umbrella near the canteen.',
                'is_deposited' => true,
            ],
            [
                'type' => 'lost',
                'name' => 'Grey Hoodie',
                'category' => 'Clothing',
                'campus_region' => 'Malang',
                'campus_location' => 'Classroom',
                'reported_at' => now()->subDays(5),
                'description' => 'Lost a grey hoodie after attending class.',
                'is_deposited' => false,
            ],
            [
                'type' => 'found',
                'name' => 'Silver USB Flash Drive',
                'category' => 'Electronics',
                'campus_region' => 'Bekasi',
                'campus_location' => 'Computer Lab',
                'reported_at' => now()->subDays(6),
                'description' => 'Found a silver USB flash drive on a computer desk.',
                'is_deposited' => true,
            ],
            [
                'type' => 'lost',
                'name' => 'Brown Wallet',
                'category' => 'Accessories',
                'campus_region' => 'Senayan',
                'campus_location' => 'Parking Area',
                'reported_at' => now()->subDays(7),
                'description' => 'Lost a brown wallet. It contains several cards.',
                'is_deposited' => false,
            ],
            [
                'type' => 'found',
                'name' => 'Calculus Notebook',
                'category' => 'Documents',
                'campus_region' => 'Semarang',
                'campus_location' => 'Library',
                'reported_at' => now()->subDays(8),
                'description' => 'Found a calculus notebook left on a library table.',
                'is_deposited' => true,
            ],
            [
                'type' => 'lost',
                'name' => 'White Wireless Mouse',
                'category' => 'Electronics',
                'campus_region' => 'Alam Sutera ASO/BASE',
                'campus_location' => 'Study Area',
                'reported_at' => now()->subDays(9),
                'description' => 'Lost a white wireless mouse around the study area.',
                'is_deposited' => false,
            ],
            [
                'type' => 'found',
                'name' => 'Black Pencil Case',
                'category' => 'Others',
                'campus_region' => 'Medan',
                'campus_location' => 'Classroom',
                'reported_at' => now()->subDays(10),
                'description' => 'Found a black pencil case containing stationery.',
                'is_deposited' => true,
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(
                [
                    'type' => $item['type'],
                    'name' => $item['name'],
                ],
                $item
            );
        }
    }
}
