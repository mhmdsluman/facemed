<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('badges')->insert([
            // Engagement Badges
            ['name' => 'First Post', 'description' => 'Shared your first post.'],
            ['name' => 'Contributor', 'description' => 'Shared 10 posts.'],
            ['name' => 'Author', 'description' => 'Shared 50 posts.'],
            ['name' => 'First Comment', 'description' => 'Made your first comment.'],
            ['name' => 'Conversationalist', 'description' => 'Made 25 comments.'],

            // Networking Badges
            ['name' => 'First Connection', 'description' => 'Made your first connection.'],
            ['name' => 'Connected', 'description' => 'Reached 10 connections.'],
            ['name' => 'Networker', 'description' => 'Reached 50 connections.'],

            // Community Badges
            ['name' => 'Founding Member', 'description' => 'Joined in the first month.'],
            ['name' => 'Group Starter', 'description' => 'Created a new group.'],
        ]);
    }
}
