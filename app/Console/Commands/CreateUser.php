<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\JobRoleSeeder;
use Database\Seeders\SpecialtySeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('db:seed', ['--class' => SpecialtySeeder::class]);
        $this->call('db:seed', ['--class' => JobRoleSeeder::class]);

        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}
