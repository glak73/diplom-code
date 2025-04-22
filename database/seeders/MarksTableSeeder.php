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
                $subjectSemesters = DB::table('subjects')
                    ->where('id', $subject['subject_id'])
                    ->value('semesters');

                $subjectSemesters = json_decode($subjectSemesters, true);

                foreach ($subjectSemesters as $semester) {
                    // Для группы отличников (group_id = 5) ставим только 4 или 5
                    if ($groupId == 5) {
                        $mark = rand(0, 1) ? 4 : 5; // 50% вероятность 4 или 5
                    }
                    // Для бюджетных групп (group_id 1 или 2) - оценки от 3 до 5
                    elseif (in_array($groupId, [1, 2])) {
                        $mark = rand(3, 5);
                    }
                    // Для внебюджетных групп (group_id 3 или 4) - оценки от 2 до 5
                    else {
                        $mark = rand(2, 5);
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
