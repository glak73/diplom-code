<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Очистка таблицы перед заполнением
        DB::table('student_groups')->truncate();

        // Получаем список всех предметов из таблицы subjects
        $subjects = DB::table('subjects')->get();

        // Создаем 3 группы
        for ($i = 1; $i <= 3; $i++) {
            $courseNumber = $i; // Номер курса (1, 2, 3)
            $groupName = 'Группа ' . $i; // Название группы
            $after9thGrade = 1; // Чередуем после 9 класса и после 11

            // Создаем массив предметов для группы
            $groupSubjects = [];

            // Для каждого семестра (1-8) добавляем 2 предмета
            for ($semester = 1; $semester <= 8; $semester++) {
                // Выбираем 2 предмета для текущего семестра
                $semesterSubjects = $subjects->filter(function ($subject) use ($semester) {
                    $subjectSemesters = json_decode($subject->semesters, true);
                    return in_array($semester, $subjectSemesters);
                })->take(2);

                // Добавляем выбранные предметы в массив группы
                foreach ($semesterSubjects as $subject) {
                    $groupSubjects[] = [
                        'subject_id' => $subject->id,
                        'subject_name' => $subject->full_name,
                        'semester' => $semester,
                    ];
                }
            }

            // Вставляем данные в таблицу student_groups
            DB::table('student_groups')->insert([
                'course_number' => $courseNumber,
                'group_name' => $groupName,
                'after_9th_grade' => $after9thGrade,
                'subjects' => json_encode($groupSubjects), // Сохраняем массив предметов в формате JSON

            ]);
        }
    }
}