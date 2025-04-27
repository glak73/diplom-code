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
    <div class="row mb-4">
        @if(isset($debtSubjects) && $debtSubjects->isNotEmpty())
        <div class="col-md-6 mb-3">
            <div class="card border-danger shadow h-100">
                <div class="card-header bg-danger text-white d-flex justify-content-between">
                    <span><i class="fas fa-exclamation-triangle mr-2"></i>Задолженности</span>
                    <span class="badge badge-light">{{ $debtSubjects->count() }}</span>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($debtSubjects as $subject)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <i class="fas fa-book mr-2 text-danger"></i>
                                {{ $subject['full_name'] ?? 'Неизвестный предмет' }}
                            </div>
                            <div>
                                <span class="badge badge-danger mr-2">Семестр {{ $subject['semester'] ?? 1 }}</span>
                                <button class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                    data-target="#debtDetailsModal"
                                    data-subject="{{ $subject['full_name'] ?? 'Неизвестный предмет' }}"
                                    data-semester="{{ $subject['semester'] ?? 1 }}"
                                    data-teacher="{{ $subject['teacher_name'] ?? 'Не указан' }}">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="col-md-{{ (isset($debtSubjects) && $debtSubjects->isNotEmpty()) ? '6' : '12' }} mb-3">
            <div class="card border-success shadow h-100">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-chart-pie mr-2"></i>Статистика успеваемости
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4 border-right">
                            <div class="h4 mb-0">{{ $totalSubjects ?? 0 }}</div>
                            <small class="text-muted">Предметов</small>
                        </div>
                        <div class="col-4 border-right">
                            <div class="h4 mb-0">{{ $passedSubjects ?? 0 }}</div>
                            <small class="text-muted">Сдано</small>
                        </div>
                        <div class="col-4">
                            <div class="h4 mb-0">{{ ($totalSubjects ?? 0) - ($passedSubjects ?? 0) }}</div>
                            <small class="text-muted">В процессе</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Оценки по семестрам -->
    @if(isset($subjectsBySemester) && $subjectsBySemester->isNotEmpty())
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h3 class="h5 mb-0">
                <i class="fas fa-calendar-alt mr-2"></i>Успеваемость по семестрам
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="accordion" id="semestersAccordion">
                @foreach($subjectsBySemester as $semester => $subjects)
                <div class="border-bottom">
                    <div class="p-3" id="headingSemester{{ $semester }}"
                         style="background-color: #f8f9fa; cursor: pointer;"
                         data-toggle="collapse"
                         data-target="#collapseSemester{{ $semester }}"
                         aria-expanded="true"
                         aria-controls="collapseSemester{{ $semester }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-chevron-down mr-2 text-primary"></i>
                                Семестр {{ $semester }}
                            </h4>
                            <div>
                                <span class="badge badge-primary mr-2">
                                    Средний: {{ number_format($semesterAverages[$semester] ?? 0, 2) }}
                                </span>
                                <span class="badge badge-{{ ($semesterDebts[$semester] ?? 0) > 0 ? 'danger' : 'success' }}">
                                    Долгов: {{ $semesterDebts[$semester] ?? 0 }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div id="collapseSemester{{ $semester }}" class="collapse show"
                         aria-labelledby="headingSemester{{ $semester }}"
                         data-parent="#semestersAccordion">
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
                                        $mark = $marks[$subject['subject_id']] ?? null;
                                        $isDebt = $mark && $mark->mark < 3;
                                    @endphp
                                    <tr class="{{ $isDebt ? 'table-danger' : '' }}">
                                        <td>
                                            <i class="fas fa-book mr-2 text-muted"></i>
                                            {{ $subject['full_name'] ?? 'Неизвестный предмет' }}
                                        </td>
                                        <td>
                                            <small>{{ $subject['teacher_name'] ?? 'Не указан' }}</small>
                                        </td>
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
    @endif
</div>

<!-- Модальное окно с деталями долга -->
<div class="modal fade" id="debtDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Детали задолженности</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Предмет:</label>
                    <input type="text" class="form-control" id="debtSubject" readonly>
                </div>
                <div class="form-group">
                    <label>Семестр:</label>
                    <input type="text" class="form-control" id="debtSemester" readonly>
                </div>
                <div class="form-group">
                    <label>Преподаватель:</label>
                    <input type="text" class="form-control" id="debtTeacher" readonly>
                </div>
                <div class="form-group">
                    <label>Рекомендуемые действия:</label>
                    <textarea class="form-control" rows="3" readonly>1. Свяжитесь с преподавателем для уточнения условий пересдачи
2. Подготовьтесь к дополнительным занятиям
3. Уточните сроки ликвидации задолженности</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<!-- Подключаем необходимые библиотеки -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .bg-gradient-primary {
        background: linear-gradient(87deg, #2dce89 0, #2dcecc 100%) !important;
    }
    .card-header {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .card-header:hover {
        opacity: 0.9;
    }
    .badge-danger { background-color: #f5365c; }
    .badge-warning { background-color: #fb6340; }
    .badge-info { background-color: #11cdef; }
    .badge-success { background-color: #2dce89; }
    .badge-primary { background-color: #5e72e4; }
    .list-group-item {
        transition: all 0.3s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
    .table-danger {
        background-color: rgba(245, 54, 92, 0.05);
    }
</style>

<script>
$(document).ready(function() {
    // Обработка модального окна
    $('#debtDetailsModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        $('#debtSubject').val(button.data('subject'));
        $('#debtSemester').val('Семестр ' + button.data('semester'));
        $('#debtTeacher').val(button.data('teacher'));
    });

    // Инициализация аккордеона
    $('.collapse').collapse();

    // Подсветка семестров с долгами
    $('[data-target^="#collapseSemester"]').each(function() {
        if ($(this).find('.badge-danger').length) {
            $(this).css('background-color', 'rgba(245, 54, 92, 0.1)');
        }
    });
});
</script>
@endsection
