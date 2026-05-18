<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo user for testing — credentials: demo@calendra.app / password
        User::firstOrCreate(
            ['email' => 'demo@calendra.app'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );
    }
}
