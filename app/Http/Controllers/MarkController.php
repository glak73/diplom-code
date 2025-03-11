<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($group)
{
    $students = User::where('group_id', $group)->get();
    if ($students->isEmpty()) {
        abort(404, 'Группа не найдена');
    }
    // Получаем все предметы
    $subjects = Subject::all();

    // Фильтруем студентов по группе


    // Передаем данные в представление
    return view('marks.create', compact('subjects', 'students', 'group'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Валидация данных
    $request->validate([
        'student_name' => 'required|exists:users,id', // Проверка, что студент существует
        'subject_name' => 'required|exists:subjects,id', // Проверка, что предмет существует
        'mark' => 'required|integer|min:1|max:5', // Оценка от 1 до 5
    ]);

    // Создание записи в базе данных
    Mark::create([
        'student_id' => $request->input('student_name'), // ID студента
        'subject_id' => $request->input('subject_name'), // ID предмета
        'mark' => $request->input('mark'), // Оценка
    ]);

    // Редирект с сообщением об успехе
    return redirect()->back();
}

    /**
     * Display the specified resource.
     */
    public function show(Mark $mark)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mark $mark)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mark $mark)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mark $mark)
    {
        //
    }
}
