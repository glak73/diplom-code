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
        // Получаем группу студента
        $group = StudentGroup::find($user->group_id);

        if (!$group) {
            return redirect()->route('dashboard')->with('error', 'Группа не найдена.');
        }

        // Извлекаем предметы из JSON-поля
        $subjects = collect(json_decode($group->subjects, true));

        // Группируем предметы по семестрам
        $subjectsBySemester = $subjects->groupBy('semester');

        // Получаем оценки студента
        $marks = $user->marks()
            ->with('subject')
            ->get()
            ->keyBy('subject_id');

        // Передаем данные в представление
        return view('dashboard.student', compact('subjectsBySemester', 'marks'));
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

        return [
            'subject' => $subject,
            'groups' => $groups,
            'students' => $students,
            'semesters' => json_decode($subject->semesters, true),
        ];
    });

    // Если у преподавателя есть курируемая группа
    $groupStatistics = null;
    if ($user->curated_group_id) {
        $group = StudentGroup::with(['students.marks' => function($query) {
            $query->with('subject');
        }])->find($user->curated_group_id);

        if ($group) {
            $groupStatistics = $this->prepareGroupStatistics($group);
        }
    }

    return view('dashboard.teacher', compact('subjectsData', 'groupStatistics', 'user'));
}

private function prepareGroupStatistics($group)
{
    // Получаем всех студентов группы с их оценками
    $students = $group->students->map(function ($student) {
        // Получаем все оценки студента с информацией о предметах
        $marks = $student->marks->load('subject');

        // Группируем оценки по семестрам (1-8)
        $semesters = collect(range(1, 8))->map(function ($semester) use ($marks) {
            $semesterMarks = $marks->where('semester', $semester);

            return [
                'semester' => $semester,
                'average' => $semesterMarks->avg('mark') ? round($semesterMarks->avg('mark'), 2) : null,
                'has_debts' => $semesterMarks->where('mark', '<', 3)->isNotEmpty()
            ];
        });

        // Фильтруем только плохие оценки (2)
        $badMarks = $marks->where('mark', '<', 3);

        return [
            'id' => $student->id,
            'name' => $student->name,
            'email' => $student->email,
            'is_budgetary' => $student->is_budgetary,
            'semesters' => $semesters,
            'marks' => $marks, // Все оценки для таблицы должников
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
