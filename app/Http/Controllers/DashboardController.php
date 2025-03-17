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
                return redirect()->route('dashboard')->with('error', 'Предметы не найдены.');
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

        // Если пользователь - администратор
        if ($user->role === 'admin') {
            // Получаем статистику по успеваемости для каждого предмета и группы
            $subjects = DB::table('subjects')->get();
            $groups = DB::table('student_groups')->get();

            $statistics = [];

            foreach ($subjects as $subject) {
                $subjectStatistics = [];

                foreach ($groups as $group) {
                    // Получаем средний балл по предмету для группы
                    $averageMark = DB::table('marks')
                        ->join('users', 'marks.student_id', '=', 'users.id')
                        ->where('marks.subject_id', $subject->id)
                        ->where('users.group_id', $group->id)
                        ->avg('marks.mark');

                    $subjectStatistics[] = [
                        'group_name' => $group->group_name,
                        'average_mark' => $averageMark ? round($averageMark, 2) : 'Нет данных',
                    ];
                }

                $statistics[] = [
                    'subject_name' => $subject->full_name,
                    'groups' => $subjectStatistics,
                ];
            }

            // Передаем данные в представление
            return view('admin_dashboard', compact('statistics', 'groups'));
        }

        // Если роль пользователя не определена, перенаправляем на страницу входа
        return redirect()->route('login');
    }
    public function createGroup(Request $request)
    {
        // Валидация данных
        $request->validate([
            'group_name' => 'required|string|max:255',
            'course_number' => 'required|integer|min:1|max:5',
            'after_9th_grade' => 'required|boolean',
            'subjects' => 'required|json',
        ]);

        // Создание новой группы
        StudentGroup::create([
            'group_name' => $request->group_name,
            'course_number' => $request->course_number,
            'after_9th_grade' => $request->after_9th_grade,
            'subjects' => $request->subjects,
        ]);

        return redirect()->route('dashboard')->with('success', 'Группа успешно создана.');
    }
    public function registerStudent(Request $request)
    {
        // Валидация данных
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'group_id' => 'required|exists:student_groups,id',
        ]);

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
