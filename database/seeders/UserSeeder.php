<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@sms.com',
            'password' => Hash::make('admin123'),
        ]);

        // Create Regular User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@sms.com',
            'password' => Hash::make('user123'),
        ]);

        // Create Principal User
        User::create([
            'name' => 'Jane Principal',
            'email' => 'principal@sms.com',
            'password' => Hash::make('principal123'),
        ]);

        echo "Users created successfully!\n";
        echo "Admin: admin@sms.com / admin123\n";
        echo "User: user@sms.com / user123\n";
        echo "Principal: principal@sms.com / principal123\n";
    }
}