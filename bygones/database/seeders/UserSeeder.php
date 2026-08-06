<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@bygones.test',
            'password' => 'password',
            'role' => Role::ADMIN,
        ]);

        User::create([
            'name' => 'Lead',
            'email' => 'lead@bygones.test',
            'password' => 'password',
            'role' => Role::LEAD,
        ]);

        User::create([
            'name' => 'Coach',
            'email' => 'coach@bygones.test',
            'password' => 'password',
            'role' => Role::COACH,
        ]);

        User::create([
            'name' => 'Colleague',
            'email' => 'colleague@bygones.test',
            'password' => 'password',
            'role' => Role::COLLEAGUE,
        ]);

        User::create([
            'name' => 'Apprentice',
            'email' => 'apprentice@bygones.test',
            'password' => 'password',
            'role' => Role::APPRENTICE,
        ]);
    }
}