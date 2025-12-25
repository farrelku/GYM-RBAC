<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     User::create([
            'name' => 'Staff',
            'email' => 'staff@gym.com',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
        ]);
    }
}
