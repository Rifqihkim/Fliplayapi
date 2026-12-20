<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        if (! User::where('email', 'creator@flipplay.test')->exists()) {
            User::forceCreate([
                'name' => 'FlipPlay Official Creator',
                'email' => 'creator@flipplay.test',
                'password' => 'password123',
                'role' => 'creator',
            ]);
        }
    }
}
