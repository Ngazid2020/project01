<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (empty(User::count())) {
            User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
            ]);
        }

        User::factory(10)->create();

        // $clinic = Clinic::create([
        //     'nom' => 'Clinic 1',
        //     'adresse' => 'Clinic 1',
        // ]);

        // User::where('id', 1)->first()->clinics()->attach($clinic);
    }
}
