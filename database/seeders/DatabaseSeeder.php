<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JobListing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create the business user with specified credentials
        $businessUser = User::create([
            'name' => 'Hello',
            'email' => 'business@example.com',
            'password' => Hash::make('password'),
            'avatar' => 'https://ui-avatars.com/api/?name=Hello',
        ]);

        // Create some sample jobs for the business user
        JobListing::create([
            'user_id' => $businessUser->id,
            'title' => 'Frontend Developer Needed',
            'company' => 'Hello',
            'company_logo' => null,
            'location' => 'Lagos',
            'category' => 'Tech',
            'salary' => 'N150,000 per Month',
            'description' => 'Frontend Developer Needed',
            'benefits' => 'Free Meal',
            'type' => 'Permanent',
            'work_condition' => 'Remote',
        ]);

        JobListing::create([
            'user_id' => $businessUser->id,
            'title' => 'Backend Developer Needed',
            'company' => 'Hello',
            'company_logo' => null,
            'location' => 'Lagos',
            'category' => 'Tech',
            'salary' => 'N200,000 per Month',
            'description' => 'We are looking for an experienced Backend Developer to join our team.',
            'benefits' => 'Health Insurance, Free Meal',
            'type' => 'Permanent',
            'work_condition' => 'Hybrid',
        ]);

        JobListing::create([
            'user_id' => $businessUser->id,
            'title' => 'UI/UX Designer',
            'company' => 'Hello',
            'company_logo' => null,
            'location' => 'Abuja',
            'category' => 'Design',
            'salary' => 'N180,000 per Month',
            'description' => 'Creative UI/UX Designer wanted for exciting projects.',
            'benefits' => 'Remote Work, Training Budget',
            'type' => 'Contract',
            'work_condition' => 'Remote',
        ]);
    }
}
