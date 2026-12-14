<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Coach
        User::updateOrCreate(
            ['username' => 'coach'],
            [
                'password' => Hash::make('password123'),
                'role' => 'coach',
            ]
        );

        // Buat Akun Captain
        User::updateOrCreate(
            ['username' => 'captain'],
            [
                'password' => Hash::make('password123'),
                'role' => 'captain',
            ]
        );

        // Buat Akun Player
        $players = [
            'player1' => 'rahasia111',
            'player2' => 'rahasia222',
            'player3' => 'rahasia333',
        ];

        foreach ($players as $username => $password) {
            User::updateOrCreate(
                ['username' => $username],
                [
                    'password' => Hash::make($password),
                    'role' => 'player',
                ]
            );
        }
    }
}
