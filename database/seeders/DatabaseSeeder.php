<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'operator@gmail.com'],
            [
                'Nama_user' => 'Operator',
                'password'  => Hash::make('operator123'),
                'role'      => 'operator',
                'Id_tim'    => null,
            ]
        );
    }
}
