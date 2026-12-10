<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Experience::truncate();

        \App\Models\Experience::create([
            'title' => 'Health Information Management Study Program',
            'role' => "Lecturer's Personal Assistant",
            'year' => 'August 2026 – Present',
            'description' => 'Providing academic and administrative support to a lecturer in the Health Information Management Study Program at Politeknik Indonusa Surakarta.',
        ]);

        \App\Models\Experience::create([
            'title' => 'HIMAPROTEKSA (Himpunan Mahasiswa Teknologi Rekayasa Perangkat Lunak)',
            'role' => 'General Treasurer',
            'year' => '2026 – Present (2 Terms: 2026 & 2026/2027)',
            'description' => "Managing the organization's financial administration and preparing periodic budget reports to ensure transparency of funds across two consecutive terms.",
        ]);

        \App\Models\Experience::create([
            'title' => 'Sego Berkah Solo',
            'role' => 'Secretary & Treasurer',
            'year' => '2026 – Present',
            'description' => 'Managing organizational correspondence and financial administration for this Surakarta social community, including official letters, donor financial reports, and program fund recording.',
        ]);

        \App\Models\Experience::create([
            'title' => 'Solo Anggrek Festival 2025',
            'role' => 'Committee Member',
            'year' => '2025',
            'description' => 'Participated in field coordination and technical implementation to ensure the success of national-scale festival events.',
        ]);
    }
}
