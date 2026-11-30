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
        $users = [
            [
                'name' => 'Owner Eyala',
                'email' => 'owner@saji.test',
                'role' => User::ROLE_OWNER,
            ],
            [
                'name' => 'Supervisor Admin',
                'email' => 'supervisor@saji.test',
                'role' => User::ROLE_SUPERVISOR,
            ],
            [
                'name' => 'Leader Operasional',
                'email' => 'leader@saji.test',
                'role' => User::ROLE_LEADER,
            ],
            [
                'name' => 'Kasir Eyala',
                'email' => 'kasir@saji.test',
                'role' => User::ROLE_KASIR,
            ],
            [
                'name' => 'Staff Dapur',
                'email' => 'staff@saji.test',
                'role' => User::ROLE_STAFF,
            ],
        ];
        

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
