<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Workshop;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔴 ADMIN
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@academy.test',
        ]);

        // 🔵 EMPLOYEES
        $employees = User::factory()->count(3)->employee()->create([
            'password' => bcrypt('password'),
        ]);

        // 🟢 WORKSHOPS
        $workshops = collect([
            Workshop::factory()->create([
                'title' => 'Laravel Best Practices',
                'capacity' => 2,
                'starts_at' => now()->addDay()->setTime(10, 0),
                'created_by' => $admin->id,
            ]),
            Workshop::factory()->create([
                'title' => 'Vue 3 Deep Dive',
                'capacity' => 1,
                'starts_at' => now()->addDay()->setTime(12, 0),
                'created_by' => $admin->id,
            ]),
            Workshop::factory()->create([
                'title' => 'Docker for Developers',
                'capacity' => 3,
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'created_by' => $admin->id,
            ]),
        ]);

        // 📌 REGISTRATIONS

        // Workshop 1 → pieno + waiting list
        Registration::create([
            'user_id' => $employees[0]->id,
            'workshop_id' => $workshops[0]->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        Registration::create([
            'user_id' => $employees[1]->id,
            'workshop_id' => $workshops[0]->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        Registration::create([
            'user_id' => $employees[2]->id,
            'workshop_id' => $workshops[0]->id,
            'status' => 'waiting_list',
            'registered_at' => now(),
        ]);

        // Workshop 2 → pieno
        Registration::create([
            'user_id' => $employees[0]->id,
            'workshop_id' => $workshops[1]->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        // Workshop 3 → libero
        Registration::create([
            'user_id' => $employees[1]->id,
            'workshop_id' => $workshops[2]->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);
    }
}