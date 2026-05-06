<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a specific user for testing
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // password is 'password'
        ]);

        // Create 15 tasks for the test user
        \App\Models\Task::factory(15)->create([
            'user_id' => $user->id,
        ]);

        // Create 3 other users with their own tasks to verify data isolation
        User::factory(3)->create()->each(function ($u) {
            \App\Models\Task::factory(rand(5, 10))->create([
                'user_id' => $u->id,
            ]);
        });
    }
}
