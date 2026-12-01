<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Owner Eyala',
                'username' => 'owner_eyala',
                'role' => User::ROLE_OWNER,
                'is_active' => true,
            ],
            [
                'name' => 'Supervisor Admin',
                'username' => 'spv_rungkut',
                'role' => User::ROLE_SUPERVISOR,
                'is_active' => true,
            ],
            [
                'name' => 'Mayang',
                'username' => 'mayang_leader',
                'role' => User::ROLE_LEADER,
                'is_active' => true,
            ],
            [
                'name' => 'Rani Pratama',
                'username' => 'rani_2',
                'role' => User::ROLE_KASIR,
                'is_active' => true,
            ],
            [
                'name' => 'Ahmadzani',
                'username' => 'zani_kitchen',
                'role' => User::ROLE_STAFF,
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['username' => $data['username']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'is_active' => $data['is_active'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}