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
        'subjects' => 'required|array',
        'subjects.*' => 'exists:subjects,id',
    ]);

    // Получаем выбранные предметы с их семестрами
    $selectedSubjects = Subject::whereIn('id', $request->subjects)->get();

    // Подготавливаем данные предметов для сохранения
    $subjectsData = [];

    foreach ($selectedSubjects as $subject) {
        // Получаем семестры - если это строка, декодируем, если массив - используем как есть
        $semesters = is_array($subject->semesters)
            ? $subject->semesters
            : json_decode($subject->semesters, true);

        foreach ((array)$semesters as $semester) {
            $subjectsData[] = [
                'subject_id' => $subject->id,
                'subject_name' => $subject->full_name,
                'semester' => $semester
            ];
        }
    }

    // Создание новой группы
    StudentGroup::create([
        'group_name' => $request->group_name,
        'course_number' => $request->course_number,
        'after_9th_grade' => $request->after_9th_grade,
        'subjects' => json_encode($subjectsData, JSON_UNESCAPED_UNICODE),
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
                    'has_twos' => $semesterSubjects->contains('mark', 2), // Проверяем только на наличие двоек
                    'marks_distribution' => $marksDistribution
                ];
            })->filter();

            // Общая статистика
            $allMarks = $student->marks;
            $hasAnyTwos = $semestersStatistics->contains('has_twos', true); // Есть ли хотя бы одна двойка

            return [
                'student_id' => $student->id,
                'student_name' => $student->name,
                'semesters' => $semestersStatistics,
                'overall_average' => $allMarks->avg('mark') ?: 0,
                'has_twos' => $hasAnyTwos, // Флаг наличия двоек у студента
                'total_marks_distribution' => $this->calculateTotalMarksDistribution($semestersStatistics)
            ];
        });

        // Определяем должников (только тех, у кого есть хотя бы одна двойка)
        $debtors = $studentsStatistics->filter(function ($studentStat) {
            return $studentStat['has_twos'];
        })->map(function ($studentStat) {
            $debts = collect();

            foreach ($studentStat['semesters'] as $semester) {
                foreach ($semester['subjects'] as $subject) {
                    if ($subject['mark'] == 2) { // Только двойки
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
    public function registerUser(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,teacher', // Роль может быть только student или teacher
            'group_id' => 'nullable|exists:student_groups,id', // Группа обязательна только для студентов
            'course_number' => 'nullable|integer|min:1|max:5', // Номер курса обязателен только для студентов
            'is_budgetary' => 'nullable|boolean', // Бюджетная основа обязательна только для студентов
        ]);
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => $validatedData['role'],
            'group_id' => $validatedData['role'] === 'student' ? $validatedData['group_id'] : null,
            'course_number' => $validatedData['role'] === 'student' ? $validatedData['course_number'] : null,
            'is_budgetary' => $validatedData['role'] === 'student' ? $validatedData['is_budgetary'] : true, // По умолчанию true для студентов
        ]);
        $roleName = $validatedData['role'] === 'student' ? 'Студент' : 'Преподаватель';
        return redirect()->route('dashboard')->with('success', "$roleName успешно зарегистрирован.");
    }
}

