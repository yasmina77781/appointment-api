<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Appointment;
class DatabaseSeeder extends Seeder
{
    public function run() {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);
        
        // Users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);
        
        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@test.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);
        
        // Appointments
        Appointment::create([
            'user_id' => $user1->id,
            'appointment_date' => now()->addDays(2),
            'status' => 'pending'
        ]);
        
        Appointment::create([
            'user_id' => $user2->id,
            'appointment_date' => now()->addDays(5),
            'status' => 'approved'
        ]);
    }
}

