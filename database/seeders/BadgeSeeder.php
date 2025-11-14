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
            ['name' => 'First Post', 'description' => 'Shared your first post.', 'tier' => 'bronze'],
            ['name' => 'Contributor', 'description' => 'Shared 10 posts.', 'tier' => 'silver'],
            ['name' => 'Author', 'description' => 'Shared 50 posts.', 'tier' => 'gold'],
            ['name' => 'First Comment', 'description' => 'Made your first comment.', 'tier' => 'bronze'],
            ['name' => 'Conversationalist', 'description' => 'Made 25 comments.', 'tier' => 'silver'],
            ['name' => 'Influencer', 'description' => 'Received 100 likes on a post.', 'tier' => 'gold'],

            // Networking Badges
            ['name' => 'First Connection', 'description' => 'Made your first connection.', 'tier' => 'bronze'],
            ['name' => 'Connected', 'description' => 'Reached 10 connections.', 'tier' => 'silver'],
            ['name' => 'Networker', 'description' => 'Reached 50 connections.', 'tier' => 'gold'],

            // Community Badges
            ['name' => 'Founding Member', 'description' => 'Joined in the first month.', 'tier' => 'gold'],
            ['name' => 'Group Starter', 'description' => 'Created a new group.', 'tier' => 'silver'],
            ['name' => 'Mentor', 'description' => 'Provided helpful advice to other members.', 'tier' => 'gold'],
        ]);
    }
}
