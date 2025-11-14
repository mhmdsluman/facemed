<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannedWordSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('banned_words')->insert([
            // English samples
            ['word' => 'inappropriate'],
            ['word' => 'unprofessional'],
            ['word' => 'spam'],

            // Arabic samples (replace with actual words)
            ['word' => 'كلمة_سيئة'],
            ['word' => 'غير_لائق'],
        ]);
    }
}
