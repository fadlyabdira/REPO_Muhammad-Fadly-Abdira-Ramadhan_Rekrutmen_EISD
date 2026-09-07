<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@localskill.test'],
            [
                'nama' => 'Admin LocalSkill',
                'password' => 'admin12345',
                'role' => 'admin',
                'no_telepon' => null,
                'alamat' => null,
            ]
        );
    }
}