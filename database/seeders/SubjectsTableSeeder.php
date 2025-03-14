<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('subjects')->truncate();

        // Массив с предметами на тематику программирования
        $subjects = [
            ['full_name' => 'Введение в программирование', 'teacher_id' => 1, 'semesters' => [1]],
            ['full_name' => 'Основы алгоритмизации', 'teacher_id' => 2, 'semesters' => [1, 2]],
            ['full_name' => 'Язык программирования Python', 'teacher_id' => 3, 'semesters' => [2]],
            ['full_name' => 'Базы данных и SQL', 'teacher_id' => 4, 'semesters' => [3]],
            ['full_name' => 'Веб-разработка на PHP', 'teacher_id' => 5, 'semesters' => [3, 4]],
            ['full_name' => 'JavaScript и фронтенд-разработка', 'teacher_id' => 6, 'semesters' => [4]],
            ['full_name' => 'Фреймворк Laravel', 'teacher_id' => 7, 'semesters' => [5]],
            ['full_name' => 'Мобильная разработка на Flutter', 'teacher_id' => 8, 'semesters' => [5, 6]],
            ['full_name' => 'Машинное обучение и искусственный интеллект', 'teacher_id' => 9, 'semesters' => [6]],
            ['full_name' => 'Разработка на Java', 'teacher_id' => 10, 'semesters' => [7]],
            ['full_name' => 'DevOps и CI/CD', 'teacher_id' => 11, 'semesters' => [7, 8]],
            ['full_name' => 'Тестирование программного обеспечения', 'teacher_id' => 12, 'semesters' => [8]],
            ['full_name' => 'Архитектура компьютеров', 'teacher_id' => 13, 'semesters' => [1]],
            ['full_name' => 'Операционные системы', 'teacher_id' => 14, 'semesters' => [2]],
            ['full_name' => 'Сети и коммуникации', 'teacher_id' => 15, 'semesters' => [3]],
            ['full_name' => 'Кибербезопасность', 'teacher_id' => 16, 'semesters' => [4]],
            ['full_name' => 'Программирование на C++', 'teacher_id' => 17, 'semesters' => [5]],
            ['full_name' => 'Разработка игр на Unity', 'teacher_id' => 18, 'semesters' => [6]],
            ['full_name' => 'Big Data и аналитика', 'teacher_id' => 19, 'semesters' => [7]],
            ['full_name' => 'Блокчейн и криптовалюты', 'teacher_id' => 20, 'semesters' => [8]],
        ];

        // Вставка данных в таблицу subjects
        foreach ($subjects as $subject) {
            DB::table('subjects')->insert([
                'full_name' => $subject['full_name'],
                'teacher_id' => $subject['teacher_id'],
                'semesters' => json_encode($subject['semesters']), // Преобразуем массив в JSON

            ]);
        }
    }
}