<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\StudentGroup;
use App\Models\User;
use App\Models\Mark;

use App\Http\Requests\StudentRequest;
use App\Http\Requests\GroupRequest;
use Illuminate\Support\Facades\Hash;
class AdminController extends Controller
{
    public function createGroup(Request $request)
    {
        // Валидация данных
        $request->validate([
            'group_name' => 'required|string|max:255',
            'course_number' => 'required|integer|min:1|max:5',
            'after_9th_grade' => 'required|boolean',
            'subjects' => 'required|array', // Проверяем, что subjects - это массив
            'subjects.*' => 'exists:subjects,id', // Проверяем, что каждый subject_id существует
        ]);

        // Преобразуем выбранные предметы в JSON
        $subjectsJson = collect($request->subjects)->map(function ($subjectId) {
            return ['subject_id' => (int) $subjectId];
        })->toJson();

        // Создание новой группы
        StudentGroup::create([
            'group_name' => $request->group_name,
            'course_number' => $request->course_number,
            'after_9th_grade' => $request->after_9th_grade,
            'subjects' => $subjectsJson,
        ]);

        return redirect()->route('dashboard')->with('success', 'Группа успешно создана.');
    }
    public function detailedGroupStatistics(StudentGroup $group)
{

    // Получаем студентов и их оценки
    $students = User::with([
        'marks' => function ($query) {
            $query->with('subject')->orderBy('semester');
        }
    ])
        ->where('group_id', $group->id)
        ->where('role', 'student')
        ->get();

    // Формируем статистику по студентам
    $studentsStatistics = $students->map(function ($student) {
        // Группируем оценки по предметам и семестрам
        $subjectsBySemester = $student->marks->groupBy(['subject_id', 'semester']);

        // Формируем структуру по семестрам (1-8)
        $semestersStatistics = collect(range(1, 8))->map(function ($semester) use ($subjectsBySemester) {
            $semesterSubjects = collect();
            $marksDistribution = [
                '2' => 0,
                '3' => 0,
                '4' => 0,
                '5' => 0
            ];

            foreach ($subjectsBySemester as $subjectId => $semesters) {
                if (isset($semesters[$semester])) {
                    $subject = $semesters[$semester]->first()->subject;
                    $marks = $semesters[$semester]->pluck('mark');

                    // Берем только первую оценку за семестр по этому предмету
                    $firstMark = $marks->first();

                    $semesterSubjects->push([
                        'subject_id' => $subjectId,
                        'subject_name' => $subject->full_name,
                        'mark' => $firstMark,
                    ]);

                    // Обновляем статистику по оценкам
                    $marksDistribution[$firstMark] = ($marksDistribution[$firstMark] ?? 0) + 1;
                }
            }

            if ($semesterSubjects->isEmpty()) {
                return null;
            }

            return [
                'semester' => $semester,
                'subjects' => $semesterSubjects,
                'semester_average' => $semesterSubjects->avg('mark'),
                'has_threes' => $semesterSubjects->contains('mark', '<=', 3),
                'marks_distribution' => $marksDistribution
            ];
        })->filter();

        // Общая статистика
        $allMarks = $student->marks;
        $percentageWithoutThrees = $semestersStatistics->isEmpty() ? 0 :
            ($semestersStatistics->where('has_threes', false)->count() / $semestersStatistics->count()) * 100;

        return [
            'student_id' => $student->id,
            'student_name' => $student->name,
            'semesters' => $semestersStatistics,
            'overall_average' => $allMarks->avg('mark') ?: 0,
            'percentage_without_threes' => $percentageWithoutThrees,
            'total_marks_distribution' => $this->calculateTotalMarksDistribution($semestersStatistics)
        ];
    });

    // Определяем должников
    $debtors = $studentsStatistics->filter(function ($studentStat) {
        return $studentStat['percentage_without_threes'] < 100;
    })->map(function ($studentStat) {
        $debts = collect();

        foreach ($studentStat['semesters'] as $semester) {
            foreach ($semester['subjects'] as $subject) {
                if ($subject['mark'] < 3) {
                    $debts->push([
                        'subject_name' => $subject['subject_name'],
                        'marks' => collect([$subject['mark']]),
                        'semesters' => collect([$semester['semester']])
                    ]);
                }
            }
        }

        return [
            'student_name' => $studentStat['student_name'],
            'debts' => $debts
        ];
    });

    return view('admin.group_statistics', [
        'group' => $group,
        'studentsStatistics' => $studentsStatistics,
        'debtors' => $debtors
    ]);
}

private function calculateTotalMarksDistribution($semestersStatistics)
{
    $totalDistribution = [
        '2' => 0,
        '3' => 0,
        '4' => 0,
        '5' => 0
    ];

    foreach ($semestersStatistics as $semester) {
        foreach ($totalDistribution as $mark => &$count) {
            $count += $semester['marks_distribution'][$mark] ?? 0;
        }
    }

    return $totalDistribution;
}
}

