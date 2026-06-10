<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Pengadaan',
            'email' => 'abadijayamitra88@gmail.com',
            'password' => Hash::make('PastiBisa2026'),
        ]);
    }
}