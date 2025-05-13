@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        <i class="fas fa-user-graduate mr-2"></i>Личный кабинет студента
    </h2>
@endsection

@section('content')
<div class="container py-4">
    <!-- Основная информация студента -->
    <div class="card bg-gradient-primary text-white shadow mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1">{{ $user->name }}</h1>
                    <div class="d-flex align-items-center mt-3">
                        @if($user->group)
                        <span class="badge badge-light mr-2">
                            <i class="fas fa-users mr-1"></i> {{ $user->group->group_name ?? 'Группа не указана' }}
                        </span>
                        @endif
                        <span class="badge badge-light">
                            <i class="fas fa-graduation-cap mr-1"></i> {{ $user->course_number ?? '1' }} курс
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <div class="h2 mb-0">{{ number_format($averageMark ?? 0, 2) }}</div>
                    <small>Средний балл</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Блок с важными уведомлениями -->
    @if(isset($debtSubjects) && $debtSubjects->isNotEmpty())
    <div class="alert alert-danger">
        <h4><i class="fas fa-exclamation-triangle mr-2"></i>У вас есть задолженности!</h4>
        <ul class="mb-0">
            @foreach($debtSubjects as $subject)
            <li>
                {{ $subject['full_name'] }} (Семестр {{ $subject['semester'] }}) -
                Преподаватель: {{ $subject['teacher_name'] }}
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Статистика успеваемости -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-primary shadow h-100">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-book mr-2"></i>Всего предметов
                </div>
                <div class="card-body text-center">
                    <div class="h2">{{ $totalSubjects ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-success shadow h-100">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-check-circle mr-2"></i>Сдано
                </div>
                <div class="card-body text-center">
                    <div class="h2">{{ $passedSubjects ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-danger shadow h-100">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-exclamation-circle mr-2"></i>Долгов
                </div>
                <div class="card-body text-center">
                    <div class="h2">{{ $debtSubjects->count() ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Оценки по семестрам -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h3 class="h5 mb-0">
                <i class="fas fa-calendar-alt mr-2"></i>Успеваемость по семестрам
            </h3>
        </div>
        <div class="card-body p-0">
            @foreach($subjectsBySemester as $semester => $subjects)
            <div class="semester-section border-bottom">
                <div class="semester-header p-3 bg-light" onclick="toggleSemester({{ $semester }})" style="cursor: pointer;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-chevron-down mr-2 text-primary" id="icon-semester-{{ $semester }}"></i>
                            Семестр {{ $semester }}
                        </h4>
                        <div>
                            <span class="badge badge-primary mr-2">
                                Средний: {{ number_format($semesterAverages[$semester] ?? 0, 2) }}
                            </span>
                            @if(($semesterDebts[$semester] ?? 0) > 0)
                            <span class="badge badge-danger">
                                Долгов: {{ $semesterDebts[$semester] }}
                            </span>
                            @else
                            <span class="badge badge-success">
                                Без долгов
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="semester-content" id="content-semester-{{ $semester }}" style="display: none;">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Предмет</th>
                                    <th>Преподаватель</th>
                                    <th>Оценка</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjects as $subject)
                                @php
                                    $mark = $marksBySemester[$subject['subject_id']][$semester] ?? null;
                                    $isDebt = $mark && $mark->mark < 3;
                                @endphp
                                <tr class="{{ $isDebt ? 'table-danger' : '' }}">
                                    <td>
                                        <i class="fas fa-book mr-2"></i>
                                        {{ $subject['full_name'] }}
                                    </td>
                                    <td>{{ $subject['teacher_name'] }}</td>
                                    <td>
                                        @if($mark)
                                            <span class="badge badge-{{ $mark->mark >= 4 ? 'success' : ($mark->mark == 3 ? 'warning' : 'danger') }}">
                                                {{ $mark->mark }}
                                            </span>
                                        @else
                                            <span class="text-muted">Нет оценки</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($isDebt)
                                            <span class="text-danger"><i class="fas fa-times-circle mr-1"></i> Долг</span>
                                        @elseif($mark)
                                            <span class="text-success"><i class="fas fa-check-circle mr-1"></i> Сдано</span>
                                        @else
                                            <span class="text-warning"><i class="fas fa-clock mr-1"></i> В процессе</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(87deg, #2dce89 0, #2dcecc 100%) !important;
    }
    .semester-header:hover {
        background-color: #e9ecef !important;
    }
    .table-danger {
        background-color: rgba(245, 54, 92, 0.05);
    }
    .badge {
        font-size: 0.85rem;
        padding: 0.35em 0.65em;
    }
</style>

<script>
function toggleSemester(semester) {
    const content = document.getElementById(`content-semester-${semester}`);
    const icon = document.getElementById(`icon-semester-${semester}`);

    if (content.style.display === 'none') {
        content.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    } else {
        content.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // По умолчанию открываем первый семестр
    const firstSemester = document.querySelector('.semester-header');
    if (firstSemester) {
        const semesterId = firstSemester.getAttribute('onclick').match(/\d+/)[0];
        toggleSemester(semesterId);
    }
});
</script>
@endsection
