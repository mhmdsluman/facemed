<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Roles must be created before users
            RoleSeeder::class,
            SpecialtySeeder::class,
            JobRoleSeeder::class,
            BannedWordSeeder::class,
            ResourceCategorySeeder::class, // Add this line
            BadgeSeeder::class, // Add this line
            UserSeeder::class,
        ]);
    }
}
