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

    return view('dashboard.teacher', compact('subjectsData'));
}

    /**
     * Логика для администратора.
     */
    protected function adminDashboard()
{
    // Получаем все предметы с жадной загрузкой оценок, студентов и групп
    $subjects = Subject::with(['marks.student.group'])->get();

    // Получаем все группы
    $groups = StudentGroup::all();

    // Формируем статистику по успеваемости
    $statistics = $subjects->map(function ($subject) use ($groups) {
        return [
            'subject_name' => $subject->full_name,
            'groups' => $groups->map(function ($group) use ($subject) {
                // Фильтруем оценки по группе
                $marksForGroup = $subject->marks->filter(function ($mark) use ($group) {
                    // Проверяем, что у студента есть группа и она совпадает с текущей
                    return $mark->student && $mark->student->group_id === $group->id;
                });

                // Вычисляем средний балл для группы
                $averageMark = $marksForGroup->avg('mark');

                return [
                    'group_id' => $group->id, // Добавляем ID группы
                    'group_name' => $group->group_name,
                    'average_mark' => $averageMark ? round($averageMark, 2) : 'Нет данных',
                ];
            }),
        ];
    });

    // Получаем все предметы для формы добавления группы
    $subjects = Subject::all();

    // Возвращаем представление с данными
    return view('dashboard.admin', compact('statistics', 'groups', 'subjects'));
}


}
