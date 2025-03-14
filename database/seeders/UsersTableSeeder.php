<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Очистка таблицы перед заполнением
        DB::table('users')->truncate();

        // Массив для хранения данных пользователей
        $users = [];
        for ($i = 1; $i <= 20; $i++) {
            $users[] = [
                'name' => 'Teacher ' . $i,
                'email' => 'teacher' . $i . '@example.com',
                'role' => 'teacher',
                'group_id' => null, // У преподавателей нет группы
                'is_budgetary' => false, // Преподаватели не являются бюджетниками
                'password' => Hash::make('password'), // Пароль для всех пользователей 'password'
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        // Генерация 15 студентов
        for ($i = 1; $i <= 15; $i++) {
            $groupId = ceil($i / 5); // Определяем group_id (1, 2 или 3)
            $users[] = [
                'name' => 'Student ' . $i,
                'email' => 'student' . $i . '@example.com',
                'role' => 'student',
                'group_id' => $groupId,
                'is_budgetary' => true,
                'password' => Hash::make('password'), // Пароль для всех пользователей 'password'
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Генерация 20 преподавателей


        // Вставка данных в таблицу
        DB::table('users')->insert($users);
    }
}