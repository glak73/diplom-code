<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->truncate();
        $users = [];

        // Администратор
        $users[] = [
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'group_id' => null,
            'curated_group_id' => null,
            'is_budgetary' => false,
            'password' => Hash::make('admin123'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // 20 преподавателей (первые 5 - кураторы групп 1-5)
        for ($i = 1; $i <= 20; $i++) {
            $userData = $this->createUser($i, 'teacher', null, false);

            // Первые 5 учителей назначаем кураторами групп 1-5
            if ($i <= 5) {
                $userData['curated_group_id'] = $i;
            }

            $users[] = $userData;
        }

        // 20 студентов бюджетных групп (по 10 в каждой)
        for ($i = 1; $i <= 20; $i++) {
            $groupId = $i <= 10 ? 1 : 2; // Первые 10 в группе 1, остальные в группе 2
            $users[] = $this->createUser($i, 'student', $groupId, true);
        }

        // 20 студентов внебюджетных групп (по 10 в каждой)
        for ($i = 21; $i <= 40; $i++) {
            $groupId = $i <= 30 ? 3 : 4; // Первые 10 в группе 3, остальные в группе 4
            $users[] = $this->createUser($i, 'student', $groupId, false);
        }

        // 15 студентов-отличников (бюджетная группа 5)
        for ($i = 41; $i <= 55; $i++) {
            $users[] = $this->createUser($i, 'student', 5, true);
        }

        DB::table('users')->insert($users);
    }

    private function createUser($number, $role, $groupId, $isBudgetary)
    {
        return [
            'name' => ucfirst($role) . ' ' . $number,
            'email' => strtolower($role) . $number . '@example.com',
            'role' => $role,
            'group_id' => $groupId,
            'curated_group_id' => null,
            'is_budgetary' => $isBudgetary,
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
