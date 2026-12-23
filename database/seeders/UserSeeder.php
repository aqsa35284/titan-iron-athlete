<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@titaniron.com'],
            [
                'name' => 'Marcus Vance (Admin)',
                'password' => 'Admin@12345',
                'role' => 'admin',
                'phone' => '+1-555-0100',
                'shipping_address' => '100 Iron Forge Blvd, Venice, CA 90291',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'fan@titaniron.com'],
            [
                'name' => 'Jordan Mercer',
                'password' => 'Customer@12345',
                'role' => 'customer',
                'phone' => '+1-555-0142',
                'shipping_address' => '742 Olympic Way, Austin, TX 78701',
                'email_verified_at' => now(),
            ]
        );
    }
}
