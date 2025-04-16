@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Подробная статистика группы: {{ $group->group_name }}
    </h2>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Статистика группы: {{ $group->group_name }}</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Назад
        </a>
    </div>

    @if($studentsStatistics->isEmpty())
        <div class="alert alert-info">
            В этой группе пока нет студентов или данных об успеваемости.
        </div>
    @else
        <!-- Навигация по семестрам -->
        <ul class="nav nav-tabs mb-4" id="semesterTabs" role="tablist">
            @foreach(range(1, 8) as $semester)
            <li class="nav-item">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                   id="sem{{ $semester }}-tab"
                   data-toggle="tab"
                   href="#sem{{ $semester }}"
                   role="tab"
                   aria-controls="sem{{ $semester }}"
                   aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                    {{ $semester }} семестр
                </a>
            </li>
            @endforeach
        </ul>

        <!-- Контент семестров -->
        <div class="tab-content" id="semesterContent">
            @foreach(range(1, 8) as $semester)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                 id="sem{{ $semester }}"
                 role="tabpanel"
                 aria-labelledby="sem{{ $semester }}-tab">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Студент</th>
                                <th>Предметы и оценки</th>
                                <th>Средний балл</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentsStatistics as $studentStat)
                                @php
                                    $semesterData = $studentStat['semesters']->firstWhere('semester', $semester);
                                @endphp
                                <tr>
                                    <td class="font-weight-bold">{{ $studentStat['student_name'] }}</td>
                                    <td>
                                        @if($semesterData && $semesterData['subjects'])
                                            @foreach($semesterData['subjects'] as $subject)
                                                <div>
                                                    <span class="font-weight-bold">{{ $subject['subject_name'] }}:</span>
                                                    {{ $subject['mark'] }}
                                                </div>
                                            @endforeach
                                        @else
                                            Нет данных
                                        @endif
                                    </td>
                                    <td class="font-weight-bold">
                                        {{ $semesterData ? number_format($semesterData['semester_average'], 2) : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Подключаем необходимые библиотеки -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .nav-tabs .nav-link {
        padding: 0.75rem 1.25rem;
        font-size: 0.95rem;
        color: #495057;
        border: 1px solid transparent;
        border-top-left-radius: 0.25rem;
        border-top-right-radius: 0.25rem;
    }
    .nav-tabs .nav-link:hover {
        border-color: #e9ecef #e9ecef #dee2e6;
    }
    .nav-tabs .nav-link.active {
        color: #0056b3;
        background-color: #fff;
        border-color: #dee2e6 #dee2e6 #fff;
        font-weight: bold;
    }
    .table th {
        white-space: nowrap;
        background-color: #f8f9fa;
    }
    .table td {
        vertical-align: middle;
    }
</style>

<script>
$(document).ready(function() {
    // Инициализация табов
    $('#semesterTabs a').on('click', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });

    // Активируем первую вкладку при загрузке
    $('#semesterTabs a:first').tab('show');
});
</script>
@endsection
