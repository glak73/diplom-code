<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use App\Models\StudentGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class DashboardController extends Controller
{
    public function index()
    {
        // Получаем авторизованного пользователя
        $user = Auth::user();

        // Если пользователь не авторизован, перенаправляем на страницу входа
        if (!$user) {
            return redirect()->route('login');
        }

        // Определяем, какое представление и данные нужно вернуть в зависимости от роли
        switch ($user->role) {
            case 'student':
                return $this->studentDashboard($user);
            case 'teacher':
                return $this->teacherDashboard($user);
            case 'admin':
                return $this->adminDashboard();
            default:
                return redirect()->route('login');
        }
    }

    /**
     * Логика для студента.
     */
    protected function studentDashboard($user)
{
    $group = $user->group;

    if (!$group) {
        return view('dashboard.student', [
            'user' => $user,
            'error' => 'Группа не найдена.'
        ]);
    }

    try {
        $subjectsData = collect(json_decode($group->subjects, true) ?? []);
    } catch (\Exception $e) {
        return view('dashboard.student', [
            'user' => $user,
            'error' => 'Ошибка при обработке данных о предметах.'
        ]);
    }

    // Получаем ID всех предметов группы
    $subjectIds = $subjectsData->pluck('subject_id')->filter()->unique()->toArray();

    // Загружаем полные данные о предметах из базы
    $subjects = Subject::whereIn('id', $subjectIds)->get()->keyBy('id');

    // Нормализация структуры предметов
    $normalizedSubjects = $subjectsData->map(function ($subjectData) use ($subjects) {
        $subjectId = $subjectData['subject_id'] ?? null;
        $dbSubject = $subjects[$subjectId] ?? null;

        return [
            'subject_id' => $subjectId,
            'full_name' => $dbSubject->full_name ?? 'Неизвестный предмет',
            'semester' => $subjectData['semester'] ?? 1,
            'teacher_name' => $subjectData['teacher_name'] ?? 'Не указан',
            'subject_name' => $dbSubject->full_name ?? 'Неизвестный предмет'
        ];
    })->filter(function ($subject) {
        return !is_null($subject['subject_id']);
    });

    // Группируем предметы по семестрам
    $subjectsBySemester = $normalizedSubjects->groupBy('semester')->sortKeys();

    // Получаем оценки студента, группируем по предмету и семестру
    $marks = $user->marks()
        ->with('subject')
        ->get()
        ->groupBy(['subject_id', 'semester'])
        ->map(function ($subjectMarks) {
            return $subjectMarks->map(function ($semesterMarks) {
                // Берем последнюю оценку по дате создания
                return $semesterMarks->sortByDesc('created_at')->first();
            });
        });

    // Создаем плоскую структуру оценок для совместимости с view
    $flattenedMarks = $marks->map(function ($subjectMarks) {
        return $subjectMarks->first();
    })->filter();

    // Рассчитываем общий средний балл
    $averageMark = $flattenedMarks->avg('mark') ? round($flattenedMarks->avg('mark'), 2) : 0;

    $semesterAverages = [];
    $semesterDebts = [];
    $totalSubjects = $normalizedSubjects->count();
    $passedSubjects = 0;
    $debtSubjects = collect();

    foreach ($subjectsBySemester as $semester => $semesterSubjects) {
        $sum = $count = $debts = 0;

        foreach ($semesterSubjects as $subject) {
            $subjectId = $subject['subject_id'];

            // Проверяем наличие оценки для этого предмета и семестра
            if (isset($marks[$subjectId][$semester])) {
                $mark = $marks[$subjectId][$semester];
                $sum += $mark->mark;
                $count++;

                if ($mark->mark >= 3) {
                    $passedSubjects++;
                } else {
                    $debts++;
                    $debtSubjects->push([
                        'full_name' => $subject['full_name'],
                        'subject_id' => $subjectId,
                        'semester' => $semester,
                        'teacher_name' => $subject['teacher_name']
                    ]);
                }
            }
        }

        $semesterAverages[$semester] = $count > 0 ? round($sum / $count, 2) : 0;
        $semesterDebts[$semester] = $debts;
    }

    return view('dashboard.student', [
        'user' => $user,
        'subjectsBySemester' => $subjectsBySemester,
        'marks' => $flattenedMarks->keyBy('subject_id'), // плоская структура для совместимости
        'marksBySemester' => $marks, // полная структура с группировкой по семестрам
        'averageMark' => $averageMark,
        'semesterAverages' => $semesterAverages,
        'semesterDebts' => $semesterDebts,
        'debtSubjects' => $debtSubjects,
        'totalSubjects' => $totalSubjects,
        'passedSubjects' => $passedSubjects
    ]);
}

    /**
     * Логика для учителя.
     */
    // Контроллер
    protected function teacherDashboard($user)
{
    // Получаем все предметы, которые ведет учитель
    $subjects = Subject::where('teacher_id', $user->id)->get();

    $subjectsData = $subjects->map(function ($subject) {
        $groups = StudentGroup::whereJsonContains('subjects', [['subject_id' => $subject->id]])
            ->get();

        $students = $groups->flatMap(function ($group) {
            return $group->students;
        });

        // Получаем уникальные семестры для предмета
        $semesters = $subject->semesters ?? [1, 2]; // По умолчанию 1 и 2 семестр

        return [
            'subject' => $subject,
            'groups' => $groups,
            'students' => $students,
            'semesters' => is_array($semesters) ? $semesters : json_decode($semesters, true),
        ];
    });

    // Остальная логика для курируемой группы...
    $groupStatistics = null;
    if ($user->curated_group_id) {
        $group = StudentGroup::with(['students.marks' => function($query) {
            $query->with('subject')->orderBy('semester');
        }])->find($user->curated_group_id);

        if ($group) {
            $groupStatistics = $this->prepareGroupStatistics($group);
        }
    }

    return view('dashboard.teacher', compact('subjectsData', 'groupStatistics', 'user'));
}

private function prepareGroupStatistics($group)
{
    $students = $group->students->map(function ($student) {
        // Группируем оценки по предметам и семестрам
        $marksBySubject = $student->marks->groupBy('subject_id');

        $processedMarks = collect();
        foreach ($marksBySubject as $subjectId => $marks) {
            // Берем только последнюю оценку по каждому предмету в каждом семестре
            $marksBySemester = $marks->groupBy('semester')->map->last();
            $processedMarks = $processedMarks->merge($marksBySemester);
        }

        // Остальная логика обработки студента...
        $semesters = collect(range(1, 8))->map(function ($semester) use ($processedMarks) {
            $semesterMarks = $processedMarks->where('semester', $semester);

            return [
                'semester' => $semester,
                'average' => $semesterMarks->avg('mark') ? round($semesterMarks->avg('mark'), 2) : null,
                'has_debts' => $semesterMarks->where('mark', '<', 3)->isNotEmpty()
            ];
        });

        $badMarks = $processedMarks->where('mark', '<', 3);

        return [
            'id' => $student->id,
            'name' => $student->name,
            'marks' => $processedMarks,
            'email' => $student->email,
            'is_budgetary' => $student->is_budgetary,
            'semesters' => $semesters,
            'overall_average' => $marks->avg('mark') ? round($marks->avg('mark'), 2) : null,
            'debts_count' => $badMarks->count()
        ];
    });

    return [
        'group' => $group,
        'students' => $students,
        'budgetary_average' => $students->where('is_budgetary', true)->avg('overall_average'),
        'non_budgetary_average' => $students->where('is_budgetary', false)->avg('overall_average'),
        'total_debts' => $students->sum('debts_count')
    ];
}

    /**
     * Логика для администратора.
     */
    // Контроллер
    protected function adminDashboard()
{
    // Получаем все предметы с оценками и студентами
    $subjects = Subject::with(['marks.student.group'])->get();

    // Получаем все группы
    $groups = StudentGroup::all();

    // Статистика по предметам (общая)
    $subjectStatistics = $subjects->map(function ($subject) {
        $marks = $subject->marks;
        $totalMarks = $marks->count();

        // Считаем количество каждой оценки
        $markCounts = [
            '2' => $marks->where('mark', 2)->count(),
            '3' => $marks->where('mark', 3)->count(),
            '4' => $marks->where('mark', 4)->count(),
            '5' => $marks->where('mark', 5)->count()
        ];

        // Рассчитываем проценты
        $markPercentages = [];
        foreach ($markCounts as $mark => $count) {
            $markPercentages[$mark] = $totalMarks > 0 ? round(($count / $totalMarks) * 100, 1) : 0;
        }

        return [
            'subject_name' => $subject->full_name,
            'total_average' => $marks->avg('mark') ? round($marks->avg('mark'), 2) : 'Нет данных',
            'marks_count' => $totalMarks,
            'mark_percentages' => $markPercentages, // Добавляем проценты оценок
            'budgetary_average' => $marks->where('student.is_budgetary', true)->avg('mark') ? round($marks->where('student.is_budgetary', true)->avg('mark'), 2) : 'Нет данных',
            'non_budgetary_average' => $marks->where('student.is_budgetary', false)->avg('mark') ? round($marks->where('student.is_budgetary', false)->avg('mark'), 2) : 'Нет данных'
        ];
    });

    // Статистика по группам и семестрам
    $groupStatistics = $subjects->map(function ($subject) use ($groups) {
        return [
            'subject_name' => $subject->full_name,
            'subject_id' => $subject->id,
            'groups' => $groups->map(function ($group) use ($subject) {
                $semesterStats = collect(range(1, 8))->map(function ($semester) use ($subject, $group) {
                    $marksForSemester = $subject->marks->filter(function ($mark) use ($group, $semester) {
                        return $mark->student &&
                            $mark->student->group_id === $group->id &&
                            $mark->semester == $semester;
                    });

                    $averageMark = $marksForSemester->avg('mark');

                    // Считаем распределение оценок для семестра
                    $markCounts = [
                        '2' => $marksForSemester->where('mark', 2)->count(),
                        '3' => $marksForSemester->where('mark', 3)->count(),
                        '4' => $marksForSemester->where('mark', 4)->count(),
                        '5' => $marksForSemester->where('mark', 5)->count()
                    ];

                    $total = $marksForSemester->count();
                    $markPercentages = [];
                    foreach ($markCounts as $mark => $count) {
                        $markPercentages[$mark] = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                    }

                    return [
                        'semester' => $semester,
                        'average_mark' => $averageMark ? round($averageMark, 2) : 'Нет данных',
                        'marks_count' => $marksForSemester->count(),
                        'mark_percentages' => $markPercentages // Добавляем проценты оценок
                    ];
                });

                return [
                    'group_id' => $group->id,
                    'group_name' => $group->group_name,
                    'course_number' => $group->course_number,
                    'semesters' => $semesterStats,
                    'overall_average' => $semesterStats->filter(function ($semester) {
                        return is_numeric($semester['average_mark']);
                    })->avg('average_mark') ?: 'Нет данных'
                ];
            }),
        ];
    });

    return view('dashboard.admin', [
        'subjectStatistics' => $subjectStatistics,
        'groupStatistics' => $groupStatistics,
        'groups' => $groups,
        'subjects' => Subject::all()
    ]);
}

}
