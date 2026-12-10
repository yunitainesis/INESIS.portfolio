<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Skill::truncate();

        $technicalSkills = [
            'JavaScript',
            'Python',
            'PHP',
            'CSS',
            'Node.js',
            'Laravel',
            'Git / GitHub',
            'Visual Studio Code',
            'MySQL',
            'Visual FoxPro',
            'Rule-Based System Design',
        ];

        foreach ($technicalSkills as $name) {
            Skill::create([
                'name' => $name,
                'type' => 'technical',
            ]);
        }

        $softSkills = [
            'Public Speaking',
            'Team Collaboration',
            'Project Coordination',
            'Financial Administration',
        ];

        foreach ($softSkills as $name) {
            Skill::create([
                'name' => $name,
                'type' => 'soft',
            ]);
        }
    }
}
