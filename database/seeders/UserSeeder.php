<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $moderatorRole = Role::where('name', 'moderator')->first();
        $memberRole = Role::where('name', 'member')->first();

        // Use a single hashed password for all users
        $password = Hash::make('11111111');

        // 1. Create Admin User
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@facemed.com',
            'password' => $password,
        ]);
        $admin->roles()->attach($adminRole);

        // 2. Create Moderator User
        $moderator = User::factory()->create([
            'name' => 'Moderator User',
            'email' => 'moderator@facemed.com',
            'password' => $password,
        ]);
        $moderator->roles()->attach($moderatorRole);
        $moderator->roles()->attach($memberRole); // Moderators are also members

        // 3. Create Member User 1
        $member1 = User::factory()->create([
            'name' => 'Aisha Ali',
            'email' => 'aisha.ali@facemed.com',
            'password' => $password,
        ]);
        $member1->roles()->attach($memberRole);

        // 4. Create Member User 2
        $member2 = User::factory()->create([
            'name' => 'Omar Hassan',
            'email' => 'omar.hassan@facemed.com',
            'password' => $password,
        ]);
        $member2->roles()->attach($memberRole);

        // 5. Create Member User 3
        $member3 = User::factory()->create([
            'name' => 'Fatima Jama',
            'email' => 'fatima.jama@facemed.com',
            'password' => $password,
        ]);
        $member3->roles()->attach($memberRole);
    }
}
