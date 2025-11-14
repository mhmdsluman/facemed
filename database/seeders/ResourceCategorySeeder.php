<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResourceCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('resource_categories')->insert([
            ['name' => 'Clinical Trials', 'slug' => 'clinical-trials'],
            ['name' => 'Case Studies', 'slug' => 'case-studies'],
            ['name' => 'Treatment Protocols', 'slug' => 'treatment-protocols'],
            ['name' => 'Research Papers', 'slug' => 'research-papers'],
            ['name' => 'Medical Guidelines', 'slug' => 'medical-guidelines'],
        ]);
    }
}
