<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'  => ['en' => 'Honeymoon', 'id' => 'Bulan Madu'],
                'icon'  => '💕',
                'order' => 1,
            ],
            [
                'name'  => ['en' => 'Adventure', 'id' => 'Petualangan'],
                'icon'  => '🌴',
                'order' => 2,
            ],
            [
                'name'  => ['en' => 'Trekking', 'id' => 'Pendakian'],
                'icon'  => '🏔️',
                'order' => 3,
            ],
            [
                'name'  => ['en' => 'Cultural Tour', 'id' => 'Wisata Budaya'],
                'icon'  => '🛕',
                'order' => 4,
            ],
            [
                'name'  => ['en' => 'Beach & Island', 'id' => 'Pantai & Pulau'],
                'icon'  => '🏖️',
                'order' => 5,
            ],
            [
                'name'  => ['en' => 'Private Tour', 'id' => 'Tour Privat'],
                'icon'  => '🚘',
                'order' => 6,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => Str::slug($cat['name']['en'])],
                [
                    'name'      => $cat['name'],
                    'icon'      => $cat['icon'],
                    'is_active' => true,
                    'order'     => $cat['order'],
                ]
            );
        }

        $this->command->info('Categories seeded: ' . count($categories) . ' categories.');
    }
}
