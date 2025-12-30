<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Service;
use App\Models\Client;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles
        $adminRole = Role::create(['name' => 'admin', 'label' => 'Admin']);
        $receptionistRole = Role::create(['name' => 'receptionist', 'label' => 'Receptionist']);
        $stylistRole = Role::create(['name' => 'stylist', 'label' => 'Stylist']);

        // 2. Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@elegance.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'phone' => '1234567890',
            'is_active' => true,
        ]);

        // 3. Create Demo Services
        Service::create([
            'name' => 'Luxury Haircut',
            'description' => 'Premium wash, cut, and blowdry.',
            'price' => 80.00,
            'duration_minutes' => 60,
            'category' => 'Hair',
        ]);
        
        Service::create([
            'name' => 'Gel Manicure',
            'description' => 'Long-lasting gel polish application.',
            'price' => 45.00,
            'duration_minutes' => 45,
            'category' => 'Nails',
        ]);

        // 4. Create Demo Client
        Client::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '555-0101',
            'notes' => 'Prefers herbal tea.',
        ]);

        // \App\Models\User::factory(10)->create();
    }
}
