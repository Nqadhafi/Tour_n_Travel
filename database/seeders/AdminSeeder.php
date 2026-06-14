<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@putratour.com'],
            [
                'name'     => 'Putra Tour Admin',
                'password' => Hash::make('putra2024admin!'),
                'role'     => 'admin',
                'phone'    => '+6281234567890',
            ]
        );

        $this->command->info('Admin user created: admin@putratour.com / putra2024admin!');
        $this->command->warn('⚠️  Please change the admin password immediately after first login!');
    }
}
