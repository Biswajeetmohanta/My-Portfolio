<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Project::count() == 0) {
            Project::create(['title' => 'Sample API', 'description' => 'A backend application.', 'image_url' => 'assets/images/projects/recipe-api.jpg']);
        }
        if (Skill::count() == 0) {
            Skill::create(['name' => 'Laravel', 'icon' => 'assets/images/skills/php.png', 'proficiency' => 90]);
        }
        if (Experience::count() == 0) {
            Experience::create(['role' => 'Backend Dev', 'company' => 'Tech Corp', 'duration' => '2023 - Present', 'description' => 'Developing systems.']);
        }
        if (Education::count() == 0) {
            Education::create(['degree' => 'BCA', 'institution' => 'MPC Autonomous College', 'duration' => '2021 - 2024', 'description' => 'Bachelor of Computer Applications.']);
        }
    }
}
