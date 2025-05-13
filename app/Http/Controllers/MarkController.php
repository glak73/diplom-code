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
    public function create(Request $request)
    {
        $student = User::findOrFail($request->student_id);
        $subject = Subject::findOrFail($request->subject_id);

        return view('marks.create', compact('student', 'subject'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'student_id' => 'required|exists:users,id',
        'subject_id' => 'required|exists:subjects,id',
        'mark' => 'required|integer|min:2|max:5',
        'semester' => 'required|integer|min:1|max:8',
    ]);

    // Находим оценку для данного студента, предмета и семестра
    $mark = Mark::firstOrNew([
        'student_id' => $validated['student_id'],
        'subject_id' => $validated['subject_id'],
        'semester' => $validated['semester'],
    ]);

    // Обновляем только оценку
    $mark->mark = $validated['mark'];
    $mark->save();

    return redirect()->back()->with('success', 'Оценка сохранена');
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
