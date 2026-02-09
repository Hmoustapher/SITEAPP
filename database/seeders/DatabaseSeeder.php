<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
        ]);

        // Create 10 additional users
        $users = User::factory(10)->create();

        // Create 15 employers with associated users
        $employers = Employer::factory(15)->create();

        // Attach employees to employers
        // Each employer gets 2-3 random employees
        foreach ($employers as $employer) {
            $employeeCount = rand(2, 3);
            $randomUsers = $users->random($employeeCount);

            foreach ($randomUsers as $user) {
                $employer->employees()->attach($user->id);
            }

            // Also attach the test user to the first employer
            if ($employer->id === 1) {
                $employer->employees()->attach($testUser->id);
            }
        }

        // Run job seeder
        $this->call([
            JobSeeder::class,
            JobListingSeeder::class,
        ]);
    }
}
