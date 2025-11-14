<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('specialties')->delete();

        DB::table('specialties')->insert([
            ['name' => 'General Medicine', 'color_code' => '#6B7280', 'background_color' => '#F3F4F6'],
            ['name' => 'Cardiology', 'color_code' => '#E53E3E', 'background_color' => '#FFF5F5'],
            ['name' => 'Surgery', 'color_code' => '#A0522D', 'background_color' => '#FEF3F2'],
            ['name' => 'Nursing & Midwifery', 'color_code' => '#38A169', 'background_color' => '#F0FFF4'],
            ['name' => 'Dentistry & Oral Health', 'color_code' => '#319795', 'background_color' => '#E6FFFA'],
            ['name' => 'Medical Laboratory', 'color_code' => '#805AD5', 'background_color' => '#FAF5FF'],
            ['name' => 'Pharmacy', 'color_code' => '#3182CE', 'background_color' => '#EBF8FF'],
            ['name' => 'Neurology', 'color_code' => '#D69E2E', 'background_color' => '#FEFCBF'],
            ['name' => 'Genetics & Molecular Diagnostics', 'color_code' => '#DD6B20', 'background_color' => '#FFF5EB'],
            ['name' => 'Mental & Behavioral Health', 'color_code' => '#5A67D8', 'background_color' => '#EBF4FF'],
            ['name' => 'Allied Health & Therapies', 'color_code' => '#D53F8C', 'background_color' => '#FFF5F7'],
            ['name' => 'Radiology & Imaging', 'color_code' => '#4A5568', 'background_color' => '#EDF2F7'],
            ['name' => 'Oncology', 'color_code' => '#B83280', 'background_color' => '#FAF5F7'],
            ['name' => 'Obstetrics & Gynecology', 'color_code' => '#ED64A6', 'background_color' => '#FFF5F7'],
            ['name' => 'Anesthesiology & Pain', 'color_code' => '#00A3C4', 'background_color' => '#E6FFFE'],
            ['name' => 'Public Health & Epidemiology', 'color_code' => '#48BB78', 'background_color' => '#F0FFF4'],
            ['name' => 'Health Administration & Management', 'color_code' => '#A0AEC0', 'background_color' => '#EDF2F7'],
            ['name' => 'Health IT & Informatics', 'color_code' => '#2D3748', 'background_color' => '#E2E8F0'],
            ['name' => 'Clinical Research & Trials', 'color_code' => '#718096', 'background_color' => '#EDF2F7'],
            ['name' => 'Emergency Medicine', 'color_code' => '#C53030', 'background_color' => '#FFF5F5'],
            ['name' => 'Intensive Care / Critical Care', 'color_code' => '#7B341E', 'background_color' => '#FEF3F2'],
            ['name' => 'Ophthalmology', 'color_code' => '#2C5282', 'background_color' => '#EBF8FF'],
            ['name' => 'Orthopedics & Sports Medicine', 'color_code' => '#4C51BF', 'background_color' => '#EBF4FF'],
            ['name' => 'Rehabilitation & Long-term Care', 'color_code' => '#B7791F', 'background_color' => '#FEFCBF'],
            ['name' => 'Medical Education & Training', 'color_code' => '#4299E1', 'background_color' => '#EBF8FF'],
            ['name' => 'Case Management, Social Work & Counseling', 'color_code' => '#285E61', 'background_color' => '#E6FFFA'],
        ]);
    }
}
