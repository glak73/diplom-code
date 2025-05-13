@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        <i class="fas fa-user-shield mr-2"></i>Панель администратора
    </h2>
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container py-4">
    <!-- Приветствие и сообщения -->
    <div class="card bg-light mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h1 class="h3 mb-0 text-primary">
                <i class="fas fa-tachometer-alt mr-2"></i>Панель управления
            </h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Основные элементы управления -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <button class="btn btn-block btn-primary" id="toggleStatistics">
                <i class="fas fa-chart-bar mr-2"></i>Статистика успеваемости
            </button>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-block btn-success" id="toggleGroupForm">
                <i class="fas fa-users mr-2"></i>Управление группами
            </button>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-block btn-info" id="toggleUserForm">
                <i class="fas fa-user-plus mr-2"></i>Регистрация пользователей
            </button>
        </div>
    </div>

    <!-- Статистика по успеваемости -->
    <div id="statisticsSection" class="mb-5" style="display: none;">
        <!-- Общая статистика по предметам -->
        <div class="card shadow mb-5">
            <div class="card-header bg-gradient-primary text-white">
                <h2 class="h4 mb-0">
                    <i class="fas fa-book-open mr-2"></i>Общая статистика по предметам
                </h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Предмет</th>
                                <th>Средний балл</th>
                                <th>Оценок</th>
                                <th>Распределение</th>
                                <th>Бюджет</th>
                                <th>Внебюджет</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjectStatistics as $stat)
                            <tr>
                                <td class="font-weight-bold">{{ $stat['subject_name'] }}</td>
                                <td>
                                    <span class="badge badge-{{ getMarkColor($stat['total_average']) }} p-2">
                                        {{ $stat['total_average'] }}
                                    </span>
                                </td>
                                <td>{{ $stat['marks_count'] }}</td>
                                <td>
                                    @if($stat['marks_count'] > 0)
                                        <div class="progress" style="height: 25px;">
                                            <div class="progress-bar bg-danger" style="width: {{ $stat['mark_percentages']['2'] }}%">
                                                <small>2: {{ $stat['mark_percentages']['2'] }}%</small>
                                            </div>
                                            <div class="progress-bar bg-warning" style="width: {{ $stat['mark_percentages']['3'] }}%">
                                                <small>3: {{ $stat['mark_percentages']['3'] }}%</small>
                                            </div>
                                            <div class="progress-bar bg-info" style="width: {{ $stat['mark_percentages']['4'] }}%">
                                                <small>4: {{ $stat['mark_percentages']['4'] }}%</small>
                                            </div>
                                            <div class="progress-bar bg-success" style="width: {{ $stat['mark_percentages']['5'] }}%">
                                                <small>5: {{ $stat['mark_percentages']['5'] }}%</small>
                                            </div>
                                        </div>
                                    @else
                                        Нет данных
                                    @endif
                                </td>
                                <td>{{ $stat['budgetary_average'] }}</td>
                                <td>{{ $stat['non_budgetary_average'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Детальная статистика по группам -->
        <div class="card shadow">
            <div class="card-header bg-gradient-info text-white">
                <h2 class="h4 mb-0">
                    <i class="fas fa-users-class mr-2"></i>Детальная статистика по группам
                </h2>
            </div>
            <div class="card-body">
                @foreach($groupStatistics as $subjectStat)
                <div class="mb-4">
                    <!-- Заголовок предмета -->
                    <h3 class="font-semibold text-lg mb-2">
                        <i class="fas fa-book mr-2"></i>{{ $subjectStat['subject_name'] }}
                    </h3>

                    <!-- Содержимое -->
                    <div class="row">
                        @foreach($subjectStat['groups'] as $groupStat)
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0">
                                        <i class="fas fa-user-graduate mr-2"></i>{{ $groupStat['group_name'] }}
                                    </h4>
                                    <a href="{{ route('admin.group.detailed-statistics', ['group' => $groupStat['group_id']]) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-search mr-1"></i>Подробнее
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Семестр</th>
                                                    <th>Средний</th>
                                                    <th>Оценок</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($groupStat['semesters'] as $semesterStat)
                                                <tr>
                                                    <td>{{ $semesterStat['semester'] }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ getMarkColor($semesterStat['average_mark']) }}">
                                                            {{ $semesterStat['average_mark'] }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $semesterStat['marks_count'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="card-footer bg-light">
                                    <small class="text-muted">Общий средний: <strong>{{ $groupStat['overall_average'] }}</strong></small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Форма добавления группы -->
    <div id="groupFormSection" class="card shadow mb-5" style="display: none;">
        <div class="card-header bg-gradient-success text-white">
            <h2 class="h4 mb-0">
                <i class="fas fa-plus-circle mr-2"></i>Добавить новую группу
            </h2>
        </div>
        <div class="card-body">
            <form action="{{ route('group.create') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="group_name" class="font-weight-bold">Название группы</label>
                            <input type="text" name="group_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="course_number" class="font-weight-bold">Номер курса</label>
                            <select name="course_number" class="form-control" required>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="after_9th_grade" class="font-weight-bold">После 9 класса?</label>
                            <select name="after_9th_grade" class="form-control" required>
                                <option value="1">Да</option>
                                <option value="0">Нет</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subjects" class="font-weight-bold">Предметы</label>
                    <select name="subjects[]" id="subjects" class="form-control select2" multiple="multiple" required style="width: 100%;">
                        @foreach($subjects as $subject)
                            @php
                                // Получаем семестры - если это строка, декодируем, если массив - используем как есть
                                $semesters = is_array($subject->semesters)
                                    ? $subject->semesters
                                    : json_decode($subject->semesters, true);
                                $semestersStr = is_array($semesters) ? implode(', ', $semesters) : $semesters;
                            @endphp
                            <option value="{{ $subject->id }}" data-semesters="{{ json_encode($semesters) }}">
                                {{ $subject->full_name }} (Семестры: {{ $semestersStr }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i>Создать группу
                </button>
            </form>
        </div>
    </div>

    <!-- Форма регистрации пользователя -->
    <div id="userFormSection" class="card shadow mb-5" style="display: none;">
        <div class="card-header bg-gradient-info text-white">
            <h2 class="h4 mb-0">
                <i class="fas fa-user-plus mr-2"></i>Регистрация нового пользователя
            </h2>
        </div>
        <div class="card-body">
            <form id="registrationForm" action="{{ route('user.register') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="role" class="font-weight-bold">Роль</label>
                            <select name="role" id="role" class="form-control" required>
                                <option value="student">Студент</option>
                                <option value="teacher">Преподаватель</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Имя</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password" class="font-weight-bold">Пароль</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="font-weight-bold">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div id="studentFields" class="border-top pt-3 mt-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="group_id" class="font-weight-bold">Группа</label>
                                <select name="group_id" id="group_id" class="form-control">
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="course_number" class="font-weight-bold">Номер курса</label>
                                <input type="number" name="course_number" id="course_number" class="form-control" min="1" max="5">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="is_budgetary" class="font-weight-bold">Бюджетная основа?</label>
                                <select name="is_budgetary" id="is_budgetary" class="form-control">
                                    <option value="1">Да</option>
                                    <option value="0">Нет</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-check mr-2"></i>Зарегистрировать
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Подключаем необходимые библиотеки -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Инициализация Select2
        $('.select2').select2({
            placeholder: "Выберите предметы",
            allowClear: true
        });

        // Управление отображением секций
        $('#toggleStatistics').click(function() {
            $('#statisticsSection').slideToggle();
            $(this).find('i').toggleClass('fa-chart-bar fa-eye-slash');
        });

        $('#toggleGroupForm').click(function() {
            $('#groupFormSection').slideToggle();
            $(this).find('i').toggleClass('fa-users fa-eye-slash');
        });

        $('#toggleUserForm').click(function() {
            $('#userFormSection').slideToggle();
            $(this).find('i').toggleClass('fa-user-plus fa-eye-slash');
        });

        // Управление полями формы в зависимости от роли
        $('#role').change(function() {
            if ($(this).val() === 'student') {
                $('#studentFields').slideDown();
            } else {
                $('#studentFields').slideUp();
            }
        }).trigger('change');

        // Обработка выбора предметов для группы
        $('#subjects').on('change', function() {
            const selectedSubjects = $(this).val();
            const container = $('#semesters-container');
            container.empty();

            if (selectedSubjects && selectedSubjects.length > 0) {
                // Получаем данные о предметах
                const subjectsData = @json($subjects->keyBy('id'));

                selectedSubjects.forEach(function(subjectId) {
                    const subject = subjectsData[subjectId];
                    if (subject) {
                        const subjectDiv = $(`
                            <div class="card mb-3 subject-semester-card" data-subject-id="${subjectId}">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">${subject.full_name}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="semester-checkboxes">
                                        <label class="font-weight-bold">Выберите семестры:</label>
                                        <div class="row">
                                            ${[1, 2, 3, 4, 5, 6, 7, 8].map(semester => `
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input semester-checkbox"
                                                               type="checkbox"
                                                               name="subjects[${subjectId}][semesters][]"
                                                               value="${semester}"
                                                               id="subject-${subjectId}-semester-${semester}">
                                                        <label class="form-check-label" for="subject-${subjectId}-semester-${semester}">
                                                            Семестр ${semester}
                                                        </label>
                                                    </div>
                                                </div>
                                            `).join('')}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                        container.append(subjectDiv);
                    }
                });
            }
        });

        // Валидация формы перед отправкой
        $('#groupForm').on('submit', function(e) {
            // Проверяем, что для каждого предмета выбран хотя бы один семестр
            let isValid = true;
            $('.subject-semester-card').each(function() {
                const subjectId = $(this).data('subject-id');
                const checkedSemesters = $(this).find('.semester-checkbox:checked').length;

                if (checkedSemesters === 0) {
                    isValid = false;
                    $(this).find('.card-header').addClass('bg-danger text-white');
                } else {
                    $(this).find('.card-header').removeClass('bg-danger text-white');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Для каждого предмета необходимо выбрать хотя бы один семестр!');
            }
        });
    });
</script>
@endsection
