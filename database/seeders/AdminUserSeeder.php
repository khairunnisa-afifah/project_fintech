<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'username' => 'diro'
        ], [
            'name' => 'Andiro',
            'password' => Hash::make('12345678'),
            'role' => 'administrator'
        ]);
        User::updateOrCreate([
            'username' => 'kantin'
        ], [
            'name' => 'toko',
            'password' => Hash::make('12345678'),
            'role' => 'toko'
        ]);

        User::updateOrCreate([
            'username' => 'biudi'
        ], [
            'name' => 'Biudi',
            'password' => Hash::make('12345678'),
            'role' => 'siswa'
        ]);

    }
}
