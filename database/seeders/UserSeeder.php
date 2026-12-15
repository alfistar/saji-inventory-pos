<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::whereIn('username', ['rani_2'])->delete();

        $users = [
            [
                'name' => 'Owner Eyala',
                'username' => 'owner_eyala',
                'role' => User::ROLE_OWNER,
                'is_active' => true,
            ],
            [
                'name' => 'Supervisor Rungkut',
                'username' => 'spv_rungkut',
                'role' => User::ROLE_SUPERVISOR,
                'is_active' => true,
            ],
            [
                'name' => 'Ahmadzani',
                'username' => 'kitchen_zani',
                'role' => User::ROLE_STAFF_KITCHEN,
                'is_active' => true,
            ],
            [
                'name' => 'Mayang Widya',
                'username' => 'kasir_mayang',
                'role' => User::ROLE_KASIR,
                'is_active' => true,
            ],
            [
                'name' => 'Rani Pratama',
                'username' => 'kasir_rani',
                'role' => User::ROLE_KASIR,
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
                    'password' => Hash::make('123456'),
                ]
            );
        }
    }
}