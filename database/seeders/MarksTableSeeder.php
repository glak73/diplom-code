<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarksTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('marks')->truncate();
        $students = DB::table('users')->where('role', 'student')->get();
        $subjects = DB::table('subjects')->get();

        foreach ($students as $student) {
            $groupId = $student->group_id;
            $groupSubjects = DB::table('student_groups')
                ->where('id', $groupId)
                ->value('subjects');

            $groupSubjects = json_decode($groupSubjects, true);

            foreach ($groupSubjects as $subject) {
                // Получаем семестры для предмета
                $subjectSemesters = DB::table('subjects')
                    ->where('id', $subject['subject_id'])
                    ->value('semesters');

                $subjectSemesters = json_decode($subjectSemesters, true) ?? [1, 2]; // По умолчанию 1 и 2 семестр

                // Для каждого семестра создаем только одну оценку
                foreach ($subjectSemesters as $semester) {
                    // Проверяем, не была ли уже создана оценка для этого студента по этому предмету в этом семестре
                    $existingMark = DB::table('marks')
                        ->where('student_id', $student->id)
                        ->where('subject_id', $subject['subject_id'])
                        ->where('semester', $semester)
                        ->exists();

                    if ($existingMark) {
                        continue; // Пропускаем, если оценка уже существует
                    }

                    // Генерация оценки в зависимости от группы
                    if ($groupId == 5) {
                        $mark = rand(0, 1) ? 4 : 5; // 50% вероятность 4 или 5
                    } elseif (in_array($groupId, [1, 2])) {
                        $mark = rand(3, 5); // Для бюджетных групп
                    } else {
                        $mark = rand(2, 5); // Для внебюджетных групп
                    }

                    DB::table('marks')->insert([
                        'student_id' => $student->id,
                        'subject_id' => $subject['subject_id'],
                        'mark' => $mark,
                        'semester' => $semester,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
