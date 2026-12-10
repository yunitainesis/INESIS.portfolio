<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama
        Project::truncate();

        // Project 1: IoT Oyster Mushroom House Monitoring
        Project::create([
            'title' => 'IoT Oyster Mushroom House Monitoring',
            'description' => 'Project Based Learning: Prepared the proposal and designed an automatic humidity monitoring and misting system using an ESP32, DHT22 sensor, relay, and water pump with a budget plan of IDR 453,416, responsible for device design and core system.',
            'category' => 'IoT System',
            'tech_stack' => 'ESP32 • DHT22 • IoT',
            'image_url' => 'assets/img/project_iot_mushroom.png',
            'github_link' => null,
        ]);

        // Project 2: Web-Based AI Chatbot for Emotional Support
        Project::create([
            'title' => 'AI Chatbot for Emotional Support (NLP)',
            'description' => 'Web-based AI chatbot for emotional support using a rule-based Natural Language Processing (NLP) approach, designing the system flow and logic for emotion detection.',
            'category' => 'AI / Web App',
            'tech_stack' => 'Python • NLP • Rule-Based',
            'image_url' => 'assets/img/project_ai_chatbot.png',
            'github_link' => null,
        ]);

        // Project 3: Jimpitan Desa (QR Code Integration)
        Project::create([
            'title' => 'Jimpitan Management System (QR Code)',
            'description' => 'A web-based application to digitize citizen contribution (jimpitan) recording, integrating a QR code scanning feature for efficient, automated, and accurate real-time data recording.',
            'category' => 'Web App',
            'tech_stack' => 'Laravel • QR Code',
            'image_url' => 'assets/img/project_jimpitan.png',
            'github_link' => 'https://github.com/yunitainesis/Jimpitan-desa',
        ]);

        // Project 4: Hestii Henna
        Project::create([
            'title' => 'Hestii Henna Booking & Management',
            'description' => 'A web-based booking and management system featuring aesthetic landing pages and digital product catalogs using JavaScript, HTML, and CSS, backed by booking logic and database management.',
            'category' => 'Web App',
            'tech_stack' => 'Laravel • JS • HTML/CSS',
            'image_url' => 'assets/img/project_henna.png',
            'github_link' => 'https://github.com/yunitainesis/hestii_henna',
        ]);

        // Project 5: Database & Mobile Apps - Kodular
        Project::create([
            'title' => 'CRUD Mobile App (Kodular)',
            'description' => 'Android application prototype built with Kodular block-based programming, implementing full CRUD (Create, Read, Update, Delete) functionality for dynamic data management.',
            'category' => 'Mobile App',
            'tech_stack' => 'Kodular',
            'image_url' => 'assets/img/project_kodular.png',
            'github_link' => 'https://github.com/yunitainesis/mobile-app-kodular-task',
        ]);

        // Project 6: Database & Mobile Apps - Visual FoxPro
        Project::create([
            'title' => 'Visual Studio FoxPro Application',
            'description' => 'A desktop-based data management form and database system developed using Visual FoxPro, focusing on efficient data handling and user-friendly interface.',
            'category' => 'Desktop App',
            'tech_stack' => 'Visual FoxPro',
            'image_url' => 'assets/img/project_foxpro.png',
            'github_link' => 'https://github.com/yunitainesis/Form-FOXPRO',
        ]);
    }
}
