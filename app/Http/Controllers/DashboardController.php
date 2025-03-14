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
        if (!$user || $user->role !== 'student') {
            return redirect()->route('login');
        }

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
}