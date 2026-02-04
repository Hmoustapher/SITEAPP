<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Employer;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employerNames = ['Acme Inc.', 'Tech Solutions', 'Global Corp', 'StartUp Labs', 'Enterprise Ltd'];

        foreach ($employerNames as $name) {
            Employer::firstOrCreate(
                ['name' => $name],
                ['user_id' => null]
            );
        }

        $jobs = [
            ['title' => 'Radio Operator', 'salary' => 467041],
            ['title' => 'Software Engineer', 'salary' => 120000],
            ['title' => 'Data Analyst', 'salary' => 95000],
            ['title' => 'Project Manager', 'salary' => 110000],
            ['title' => 'UX Designer', 'salary' => 105000],
            ['title' => 'DevOps Engineer', 'salary' => 130000],
            ['title' => 'Full Stack Developer', 'salary' => 125000],
            ['title' => 'Database Administrator', 'salary' => 115000],
            ['title' => 'Business Analyst', 'salary' => 100000],
            ['title' => 'QA Engineer', 'salary' => 90000],
            ['title' => 'System Administrator', 'salary' => 98000],
            ['title' => 'Network Engineer', 'salary' => 108000],
            ['title' => 'Security Analyst', 'salary' => 112000],
            ['title' => 'Frontend Developer', 'salary' => 115000],
            ['title' => 'Backend Developer', 'salary' => 120000],
            ['title' => 'Mobile Developer', 'salary' => 118000],
            ['title' => 'Cloud Architect', 'salary' => 140000],
            ['title' => 'Machine Learning Engineer', 'salary' => 135000],
            ['title' => 'IT Support Specialist', 'salary' => 75000],
            ['title' => 'Technical Writer', 'salary' => 85000],
        ];

        $employers = Employer::all();
        foreach ($jobs as $job) {
            Job::create([
                'title' => $job['title'],
                'salary' => $job['salary'],
                'employer_id' => $employers->random()->id,
            ]);
        }
    }
}
