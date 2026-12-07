<?php

namespace Database\Seeders;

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
        User::firstOrCreate(['name' => 'Tahir Amin', 'email' => 'tahiraminenterprises@gmail.com', 'password' => Hash::make('rehman034847'), 'email_verified_at' => now()]);
    }
}
