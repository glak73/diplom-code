@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Панель администратора
    </h2>
@endsection

@section('content')
<div class="container">
    <h1>Панель управления</h1>

    <!-- Отображение сообщения об успехе -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Остальное содержимое панели управления -->
    <p>Добро пожаловать в панель управления!</p>
</div>
    <div class="container mt-5">
        <!-- Кнопка для сворачивания/разворачивания статистики -->
        <button class="btn btn-secondary mb-3" id="toggleStatistics">Свернуть статистику</button>

        <!-- Статистика по успеваемости -->
        <div id="statisticsSection">
            <!-- Общая статистика по предметам -->
            <h2 class="mt-4">Общая статистика по предметам</h2>
            <div class="table-responsive mb-5">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Предмет</th>
                            <th>Средний балл</th>
                            <th>Количество оценок</th>
                            <th>Средний балл (бюджет)</th>
                            <th>Средний балл (внебюджет)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjectStatistics as $stat)
                        <tr>
                            <td>{{ $stat['subject_name'] }}</td>
                            <td>{{ $stat['total_average'] }}</td>
                            <td>{{ $stat['marks_count'] }}</td>
                            <td>{{ $stat['budgetary_average'] }}</td>
                            <td>{{ $stat['non_budgetary_average'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Детальная статистика по группам -->
            <h2 class="mt-4">Детальная статистика по группам</h2>
            @foreach($groupStatistics as $subjectStat)
                <div class="mt-3">
                    <h3>Предмет: {{ $subjectStat['subject_name'] }}</h3>
                    @foreach($subjectStat['groups'] as $groupStat)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4>Группа: {{ $groupStat['group_name'] }}</h4>
                                <a href="{{ route('admin.group.detailed-statistics', ['group' => $groupStat['group_id']]) }}"
                                    class="btn btn-sm btn-info">
                                     Подробная статистика
                                 </a>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Семестр</th>
                                            <th>Средний балл</th>
                                            <th>Количество оценок</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($groupStat['semesters'] as $semesterStat)
                                            <tr>
                                                <td>{{ $semesterStat['semester'] }}</td>
                                                <td>{{ $semesterStat['average_mark'] }}</td>
                                                <td>{{ $semesterStat['marks_count'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Кнопка для сворачивания/разворачивания формы добавления группы -->
        <button class="btn btn-secondary mb-3" id="toggleGroupForm">Свернуть форму добавления группы</button>

        <!-- Форма для добавления новой группы -->
        <div id="groupFormSection">
            <h2 class="mt-4">Добавить новую группу</h2>
            <form action="{{ route('group.create') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="group_name" class="form-label">Название группы</label>
                    <input type="text" name="group_name" class="form-control" required>
                    @error('group_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="course_number" class="form-label">Номер курса</label>
                    <input type="number" name="course_number" class="form-control" min="1" max="5" required>
                    @error('course_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="after_9th_grade" class="form-label">После 9 класса?</label>
                    <select name="after_9th_grade" class="form-control" required>
                        <option value="1">Да</option>
                        <option value="0">Нет</option>
                    </select>
                    @error('after_9th_grade')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="subjects" class="form-label">Предметы</label>
                    <select name="subjects[]" id="subjects" class="form-control" multiple required>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->full_name }}</option>
                        @endforeach
                    </select>
                    @error('subjects')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Создать группу</button>
            </form>
        </div>

        <!-- Кнопка для сворачивания/разворачивания формы регистрации пользователя -->
        <button class="btn btn-secondary mb-3" id="toggleUserForm">Свернуть форму регистрации пользователя</button>

        <!-- Форма для регистрации нового пользователя -->
        <div id="userFormSection"> <!-- Добавлен div с id="userFormSection" -->
            <form id="registrationForm" action="{{ route('user.register') }}" method="POST">
                @csrf
                <!-- Поле для выбора роли -->
                <div class="mb-3">
                    <label for="role" class="form-label">Роль</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="student">Студент</option>
                        <option value="teacher">Преподаватель</option>
                    </select>
                    @error('role')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Общие поля для всех пользователей -->
                <div class="mb-3">
                    <label for="name" class="form-label">Имя</label>
                    <input type="text" name="name" class="form-control" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <!-- Поля, специфичные для студентов -->
                <div id="studentFields">
                    <div class="mb-3">
                        <label for="group_id" class="form-label">Группа</label>
                        <select name="group_id" id="group_id" class="form-control">
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="course_number" class="form-label">Номер курса</label>
                        <input type="number" name="course_number" id="course_number" class="form-control" min="1" max="5">
                        @error('course_number')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="is_budgetary" class="form-label">Бюджетная основа?</label>
                        <select name="is_budgetary" id="is_budgetary" class="form-control">
                            <option value="1">Да</option>
                            <option value="0">Нет</option>
                        </select>
                        @error('is_budgetary')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Зарегистрировать</button>
            </form>
        </div> <!-- Закрывающий тег div -->
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const studentFields = document.getElementById('studentFields');
            const groupIdInput = document.getElementById('group_id');
            const courseNumberInput = document.getElementById('course_number');
            const isBudgetaryInput = document.getElementById('is_budgetary');
            const registrationForm = document.getElementById('registrationForm');

            // Функция для скрытия/показа полей студентов
            function toggleStudentFields() {
                if (roleSelect.value === 'student') {
                    studentFields.style.display = 'block';
                } else {
                    studentFields.style.display = 'none';
                }
            }

            // Инициализация при загрузке
            toggleStudentFields();

            // Обработка изменения роли
            roleSelect.addEventListener('change', toggleStudentFields);

            // Обработка отправки формы
            registrationForm.addEventListener('submit', function(event) {
                if (roleSelect.value === 'teacher') {
                    // Если роль - преподаватель, устанавливаем значения полей в null
                    groupIdInput.value = '';
                    courseNumberInput.value = '';
                    isBudgetaryInput.value = '1'; // По умолчанию true
                }
            });

            // Сворачивание/разворачивание статистики
            document.getElementById('toggleStatistics').addEventListener('click', function() {
                const statisticsSection = document.getElementById('statisticsSection');
                statisticsSection.style.display = statisticsSection.style.display === 'none' ? 'block' : 'none';
                this.textContent = statisticsSection.style.display === 'none' ? 'Развернуть статистику' : 'Свернуть статистику';
            });

            // Сворачивание/разворачивание формы добавления группы
            document.getElementById('toggleGroupForm').addEventListener('click', function() {
                const groupFormSection = document.getElementById('groupFormSection');
                groupFormSection.style.display = groupFormSection.style.display === 'none' ? 'block' : 'none';
                this.textContent = groupFormSection.style.display === 'none' ? 'Развернуть форму добавления группы' : 'Свернуть форму добавления группы';
            });

            // Сворачивание/разворачивание формы регистрации пользователя
            document.getElementById('toggleUserForm').addEventListener('click', function() {
                const userFormSection = document.getElementById('userFormSection');
                userFormSection.style.display = userFormSection.style.display === 'none' ? 'block' : 'none';
                this.textContent = userFormSection.style.display === 'none' ? 'Развернуть форму регистрации пользователя' : 'Свернуть форму регистрации пользователя';
            });
        });
    </script>
@endsection
