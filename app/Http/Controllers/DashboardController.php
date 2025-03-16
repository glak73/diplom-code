<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        // Если пользователь - студент
        if ($user->role === 'student') {
            // Получаем группу студента
            $group = DB::table('student_groups')->find($user->group_id);

            // Получаем предметы группы, сгруппированные по семестрам
            $subjectsBySemester = collect(json_decode($group->subjects, true))
                ->groupBy('semester');

            // Получаем оценки студента
            $marks = $user->marks()
                ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
                ->select('subjects.id as subject_id', 'marks.mark', 'marks.created_at')
                ->get()
                ->keyBy('subject_id'); // Группируем оценки по subject_id

            // Передаем данные в представление
            return view('dashboard', compact('subjectsBySemester', 'marks'));
        }

        // Если пользователь - учитель
        if ($user->role === 'teacher') {
            // Получаем все предметы, которые ведет учитель
            $subjects = DB::table('subjects')
                ->where('teacher_id', $user->id)
                ->get();

            // Если предметы не найдены, возвращаем ошибку
            if ($subjects->isEmpty()) {
                return redirect()->route('login')->with('error', 'Предметы не найдены.');
            }

            // Массив для хранения данных о группах и студентах для каждого предмета
            $subjectsData = [];

            foreach ($subjects as $subject) {
                // Получаем группы, в которых изучается этот предмет
                $groups = DB::table('student_groups')
                    ->whereJsonContains('subjects', [['subject_id' => $subject->id]])
                    ->get();

                // Получаем студентов из этих групп
                $students = [];
                foreach ($groups as $group) {
                    $groupStudents = DB::table('users')
                        ->where('group_id', $group->id)
                        ->where('role', 'student')
                        ->get();
                    $students = array_merge($students, $groupStudents->toArray());
                }

                // Получаем семестры для данного предмета
                $semesters = json_decode($subject->semesters, true); // Декодируем JSON в массив

                // Сохраняем данные для текущего предмета
                $subjectsData[] = [
                    'subject' => $subject,
                    'groups' => $groups,
                    'students' => $students,
                    'semesters' => $semesters,
                ];
            }

            // Передаем данные в представление
            return view('teacher_dashboard', compact('subjectsData'));
        }

        // Если роль пользователя не определена, перенаправляем на страницу входа
        return redirect()->route('login');
    }
}
