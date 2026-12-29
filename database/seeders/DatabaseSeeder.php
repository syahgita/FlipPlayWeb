<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(MediaSeeder::class);

        User::updateOrCreate(
            ['email' => 'user@flipplay.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'creator@flipplay.test'],
            [
                'name' => 'Demo Creator',
                'password' => Hash::make('password123'),
                'role' => 'creator',
            ]
        );
    }
}
