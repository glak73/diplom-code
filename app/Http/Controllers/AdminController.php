<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\StudentGroup;
use App\Models\User;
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
    public function registerUser(Request $request)
{
    // Валидация данных
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:student,teacher', // Роль может быть только student или teacher
        'group_id' => 'nullable|exists:student_groups,id', // Группа обязательна только для студентов
        'course_number' => 'nullable|integer|min:1|max:5', // Номер курса обязателен только для студентов
        'is_budgetary' => 'nullable|boolean', // Бюджетная основа обязательна только для студентов
    ]);

    // Создание нового пользователя
    $user = User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'password' => Hash::make($validatedData['password']),
        'role' => $validatedData['role'],
        'group_id' => $validatedData['role'] === 'student' ? $validatedData['group_id'] : null,
        'course_number' => $validatedData['role'] === 'student' ? $validatedData['course_number'] : null,
        'is_budgetary' => $validatedData['role'] === 'student' ? $validatedData['is_budgetary'] : true, // По умолчанию true для студентов
    ]);

    // Редирект с сообщением об успехе
    $roleName = $validatedData['role'] === 'student' ? 'Студент' : 'Преподаватель';
    return redirect()->route('dashboard')->with('success', "$roleName успешно зарегистрирован.");
}
}
