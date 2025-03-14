<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Очистка таблицы перед заполнением
        DB::table('marks')->truncate();

        // Получаем всех студентов из таблицы users
        $students = DB::table('users')->where('role', 'student')->get();

        // Количество предметов
        $numberOfSubjects = 10;

        // Генерация оценок для каждого студента
        foreach ($students as $student) {
            for ($subjectId = 1; $subjectId <= $numberOfSubjects; $subjectId++) {
                // Генерация случайной оценки от 2 до 5
                $mark = rand(2, 5);

                // Вставка данных в таблицу marks
                DB::table('marks')->insert([
                    'student_id' => $student->id,
                    'subject_id' => $subjectId,
                    'mark' => $mark,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}