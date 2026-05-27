<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         // Seed core default accounts
         \App\Models\User::create([
             'name' => 'System Administrator',
             'email' => 'admin@admin.com',
             'password' => bcrypt('Admin@123'),
             'role' => 'admin',
             'mobile' => '1234567890',
             'designation' => 'System Administrator'
         ]);

         \App\Models\User::create([
             'id' => 12, // Match our public route Jane Doe audits
             'name' => 'Jane Doe',
             'email' => 'jane@example.com',
             'password' => bcrypt('password'),
             'role' => 'user',
             'mobile' => '9876543210',
             'designation' => 'Technical Developer / Specialist'
         ]);

         \App\Models\User::create([
             'name' => 'Corporate Recruiter',
             'email' => 'recruiter@example.com',
             'password' => bcrypt('password'),
             'role' => 'user',
             'mobile' => '5551234567',
             'designation' => 'Head Talent Acquisition'
         ]);

         \App\Models\User::factory(7)->create();

         \App\Models\Category::factory(5)->create();
         \App\Models\JobType::factory(5)->create();
         \App\Models\Job::factory(25)->create();

         // --- Trust Platform Seeders ---

         // 1. Seed Badges
         \App\Models\Badge::create([
             'name' => 'Certified Professional',
             'description' => 'Successfully passed a proctored technical skill assessment.',
             'icon' => 'award',
             'xp_points' => 200
         ]);
         \App\Models\Badge::create([
             'name' => 'High Trust Candidate',
             'description' => 'Maintained a perfect trust rating above 90 with no proctoring flags.',
             'icon' => 'shield-check',
             'xp_points' => 350
         ]);
         \App\Models\Badge::create([
             'name' => 'Mock Master',
             'description' => 'Successfully completed an AI mock interview session.',
             'icon' => 'cpu',
             'xp_points' => 150
         ]);

         // 2. Seed Skills
         $js = \App\Models\Skill::create([
             'name' => 'JavaScript',
             'description' => 'Client-side dynamic scripting language.',
             'category' => 'Frontend'
         ]);
         $laravel = \App\Models\Skill::create([
             'name' => 'Laravel',
             'description' => 'The PHP Framework for Web Artisans.',
             'category' => 'Backend'
         ]);

         // 3. Seed Tests
         $jsTest = \App\Models\Test::create([
             'title' => 'JavaScript Core Basics',
             'skill_id' => $js->id,
             'description' => 'Covers syntax, event loops, variables, and ES6 paradigms under webcam proctoring.',
             'duration_minutes' => 15,
             'passing_score' => 70
         ]);

         $laravelTest = \App\Models\Test::create([
             'title' => 'Laravel MVC Concepts',
             'skill_id' => $laravel->id,
             'description' => 'Covers Eloquent ORM, controllers, routing, and blade architecture under webcam proctoring.',
             'duration_minutes' => 15,
             'passing_score' => 70
         ]);

         // 4. Seed Questions
         \App\Models\Question::create([
             'test_id' => $jsTest->id,
             'question_text' => 'Which of the following built-in methods returns the calling string value converted to lower case?',
             'option_a' => 'toLower()',
             'option_b' => 'toLowerCase()',
             'option_c' => 'changeCase(lower)',
             'option_d' => 'None of the above.',
             'correct_option' => 'B'
         ]);

         \App\Models\Question::create([
             'test_id' => $jsTest->id,
             'question_text' => 'What is the correct way to declare a constant block-scoped variable in modern JS?',
             'option_a' => 'const x = 5;',
             'option_b' => 'let x = 5;',
             'option_c' => 'var x = 5;',
             'option_d' => 'constant x = 5;',
             'correct_option' => 'A'
         ]);

         \App\Models\Question::create([
             'test_id' => $laravelTest->id,
             'question_text' => 'Which database design paradigm does Laravels default Eloquent ORM implement?',
             'option_a' => 'Data Mapper Pattern',
             'option_b' => 'Active Record Pattern',
             'option_c' => 'Singleton Pattern',
             'option_d' => 'Unit of Work Pattern',
             'correct_option' => 'B'
         ]);

         \App\Models\Question::create([
             'test_id' => $laravelTest->id,
             'question_text' => 'What directory contains the route definition files in a standard Laravel workspace?',
             'option_a' => '/config',
             'option_b' => '/app/Http',
             'option_c' => '/routes',
             'option_d' => '/bootstrap',
             'correct_option' => 'C'
         ]);
    }
}
