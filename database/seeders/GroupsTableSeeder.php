<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('student_groups')->truncate();
        $subjects = DB::table('subjects')->get();

        // Бюджетные группы
        $this->createGroup(1, 'Бюджетная группа A', true, $subjects);
        $this->createGroup(2, 'Бюджетная группа B', true, $subjects);

        // Внебюджетные группы
        $this->createGroup(3, 'Внебюджетная группа X', false, $subjects);
        $this->createGroup(4, 'Внебюджетная группа Y', false, $subjects);

        // Специальная группа отличников (бюджетная)
        $this->createGroup(5, 'Отличники', true, $subjects);
    }

    private function createGroup($number, $name, $isBudgetary, $subjects)
    {
        $groupSubjects = [];

        // Для каждого семестра (1-8) добавляем 2 предмета
        for ($semester = 1; $semester <= 8; $semester++) {
            $semesterSubjects = $subjects->filter(function ($subject) use ($semester) {
                $subjectSemesters = json_decode($subject->semesters, true);
                return in_array($semester, $subjectSemesters);
            })->take(2);

            foreach ($semesterSubjects as $subject) {
                $groupSubjects[] = [
                    'subject_id' => $subject->id,
                    'subject_name' => $subject->full_name,
                    'semester' => $semester,
                ];
            }
        }

        DB::table('student_groups')->insert([
            'course_number' => $number,
            'group_name' => $name,
            'after_9th_grade' => true, // Можно настроить отдельно для каждой группы
            'is_budgetary' => $isBudgetary,
            'subjects' => json_encode($groupSubjects),
        ]);
    }
}
