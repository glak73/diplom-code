<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarksTableSeeder extends Seeder
{
    /**
     * Заполняет таблицу marks данными.
     *
     * @return void
     */
    public function run()
    {
        // Очищаем таблицу перед заполнением
        DB::table('marks')->truncate();

        // Получаем всех студентов (role = 'student')
        $students = DB::table('users')->where('role', 'student')->get();

        // Получаем все предметы
        $subjects = DB::table('subjects')->get();

        // Массив для хранения оценок
        $marks = [];

        // Для каждого студента
        foreach ($students as $student) {
            // Получаем группу студента
            $groupId = $student->group_id;

            // Получаем предметы для группы (из сидера групп)
            $groupSubjects = DB::table('student_groups')
                ->where('id', $groupId)
                ->value('subjects');

            $groupSubjects = json_decode($groupSubjects, true);

            // Для каждого предмета в группе
            foreach ($groupSubjects as $subject) {
                // Получаем семестры, в которых изучается предмет
                $subjectSemesters = DB::table('subjects')
                    ->where('id', $subject['subject_id'])
                    ->value('semesters');

                $subjectSemesters = json_decode($subjectSemesters, true);

                // Для каждого семестра
                foreach ($subjectSemesters as $semester) {
                    // Генерируем случайную оценку от 2 до 5
                    $mark = rand(2, 5);

                    // Добавляем оценку в массив
                    $marks[] = [
                        'student_id' => $student->id,
                        'subject_id' => $subject['subject_id'],
                        'mark' => $mark,
                        'semester' => $semester,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        // Вставляем данные в таблицу marks
        DB::table('marks')->insert($marks);
    }
}
