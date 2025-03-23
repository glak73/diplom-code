@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Подробная статистика группы: {{ $group->group_name }}
    </h2>
@endsection

@section('content')
    <div class="container mt-5">
        <h1>Статистика успеваемости группы: {{ $group->group_name }}</h1>

        <!-- Статистика по каждому студенту -->
        @foreach($studentsStatistics as $studentStat)
            <div class="mt-4">
                <h3>Студент: {{ $studentStat['student_name'] }}</h3>
                <p>Процент семестров без троек: {{ number_format($studentStat['percentage_without_threes'], 2) }}%</p>

                <!-- Таблица успеваемости по предметам -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Предмет</th>
                            <th>Средний балл</th>
                            <th>Оценок выше тройки</th>
                            <th>Оценок тройки и ниже</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentStat['subjects_statistics'] as $subjectStat)
                            <tr>
                                <td>{{ $subjectStat['subject_name'] }}</td>
                                <td>{{ number_format($subjectStat['average_mark'], 2) }}</td>
                                <td>{{ $subjectStat['marks_above_3'] }}</td>
                                <td>{{ $subjectStat['marks_below_4'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        <!-- Кнопка для возврата -->
        <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-4">Назад</a>
    </div>
@endsection
