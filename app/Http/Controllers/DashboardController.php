<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use App\Models\StudentGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StudentRequest;
use App\Http\Requests\GroupRequest;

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
        // Получаем группу студента с предметами
        $group = StudentGroup::with('subjects')->find($user->group_id);

        if (!$group) {
            return redirect()->route('dashboard')->with('error', 'Группа не найдена.');
        }

        // Группируем предметы по семестрам
        $subjectsBySemester = $group->subjects->groupBy('semester');

        // Получаем оценки студента
        $marks = $user->marks()
            ->with('subject')
            ->get()
            ->keyBy('subject_id');

        // Передаем данные в представление
        return view('dashboard', compact('subjectsBySemester', 'marks'));
    }

    /**
     * Логика для учителя.
     */
    protected function teacherDashboard($user)
    {
        // Получаем все предметы, которые ведет учитель
        $subjects = Subject::where('teacher_id', $user->id)->get();

        if ($subjects->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Предметы не найдены.');
        }

        // Формируем данные для представления
        $subjectsData = $subjects->map(function ($subject) {
            // Получаем группы, в которых изучается этот предмет
            $groups = StudentGroup::whereJsonContains('subjects', [['subject_id' => $subject->id]])
                ->get();

            // Получаем студентов из этих групп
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

        return view('teacher_dashboard', compact('subjectsData'));
    }

    /**
     * Логика для администратора.
     */
    protected function adminDashboard()
    {
        // Получаем все предметы и группы с жадной загрузкой
        $subjects = Subject::with('marks.student.group')->get();
        $groups = StudentGroup::all();

        // Формируем статистику по успеваемости
        $statistics = $subjects->map(function ($subject) use ($groups) {
            return [
                'subject_name' => $subject->full_name,
                'groups' => $groups->map(function ($group) use ($subject) {
                    $averageMark = $subject->marks
                        ->where('student.group_id', $group->id)
                        ->avg('mark');

                    return [
                        'group_name' => $group->group_name,
                        'average_mark' => $averageMark ? round($averageMark, 2) : 'Нет данных',
                    ];
                }),
            ];
        });

        return view('admin_dashboard', compact('statistics', 'groups'));
    }
    public function createGroup(GroupRequest $request)
    {
        // Валидация данных выполняется автоматически в GroupRequest

        // Создание новой группы
        StudentGroup::create([
            'group_name' => $request->group_name,
            'course_number' => $request->course_number,
            'after_9th_grade' => $request->after_9th_grade,
            'subjects' => $request->subjects,
        ]);

        return redirect()->route('dashboard')->with('success', 'Группа успешно создана.');
    }
    public function registerStudent(StudentRequest $request)
    {
        // Валидация данных выполняется автоматически в StudentRequest

        // Создание нового студента
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
            'group_id' => $request->group_id,
            'is_budgetary' => true, // По умолчанию студент бюджетник
        ]);

        return redirect()->route('dashboard')->with('success', 'Студент успешно зарегистрирован.');
    }
}
