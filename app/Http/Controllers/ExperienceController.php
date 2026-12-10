<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Target;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    /**
     * Mengambil data pendidikan dan pengalaman.
     */
    public function getData()
    {
        $educations = [
            (object)[
                'school_name' => 'Politeknik Indonusa Surakarta',
                'degree' => 'Bachelor of Applied Software Engineering Technology (Semester 5)',
                'start_year' => '2024',
                'end_year' => null,
            ],
            (object)[
                'school_name' => 'SMA Negeri 1 Sukodono',
                'degree' => 'Science Major (IPA)',
                'start_year' => '2021',
                'end_year' => '2024',
            ],
            (object)[
                'school_name' => 'SMPIT Ar-Rahman',
                'degree' => 'Junior High School',
                'start_year' => '2018',
                'end_year' => '2021',
            ],
            (object)[
                'school_name' => 'SD Negeri Sukaresmi 05',
                'degree' => 'Elementary School',
                'start_year' => '2012',
                'end_year' => '2018',
            ],
        ];

        $internship = (object)[
            'role' => 'Industrial Practice Intern',
            'company' => 'PT ABSystem Technology Solution',
            'period' => 'July 20 – October 23, 2026',
            'highlights' => [
                'Developed the ideation for the Moobi Klinik product profile website, covering pricing package design, the payment and account activation flow, the trial policy, and article categories.',
                'Analyzed competitor websites (ProKlinik, MyMedica, ICONIX, and Klinik RME) to inform feature planning and user experience design.',
                'Studied the business flow of channel managers and Online Travel Agent (OTA) integration within the Moobi Hotel product.',
                'Analyzed the Moobi Hotel product to identify features adaptable for a boarding house (kos) management system.',
                'Developed marketing ideas for a resort restaurant as part of a channel manager project.',
                'Assisted with Human Resources (HR) activities.',
            ],
        ];

        $experiences = Experience::all()->unique(fn($item) => trim($item->title));
        $targets = Target::all()->unique(fn($item) => trim($item->title));

        return [
            'educations' => $educations,
            'internship' => $internship,
            'experiences' => $experiences,
            'targets' => $targets
        ];
    }
}
