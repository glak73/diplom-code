@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Панель учителя
    </h2>
@endsection

@section('content')
    <div class="container mt-5">
        <!-- Перебираем все предметы -->
        @foreach($subjectsData as $data)
            <div class="mt-4">
                <!-- Информация о предмете с иконкой для сворачивания -->
                <h2>
                    Предмет: {{ $data['subject']->full_name }}
                    <span class="toggle-icon" onclick="toggleCollapse('subject-{{ $data['subject']->id }}')">▼</span>
                </h2>

                <!-- Контейнер для групп (можно свернуть/развернуть) -->
                <div id="subject-{{ $data['subject']->id }}" class="collapsible">
                    <!-- Перебираем группы для текущего предмета -->
                    @foreach($data['groups'] as $group)
                        <div class="mt-3">
                            <!-- Название группы -->
                            <h3>Группа: {{ $group->group_name }}</h3>

                            <!-- Получаем студентов из текущей группы -->
                            @php
                                $groupStudents = collect($data['students'])
                                    ->where('group_id', $group->id)
                                    ->all();
                            @endphp

                            <!-- Список студентов в текущей группе -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Имя студента</th>
                                        <th>Email</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groupStudents as $student)
                                        <tr>
                                            <td>{{ $student->name }}</td>
                                            <td>{{ $student->email }}</td>
                                            <td>
                                                <!-- Форма для проставления оценки -->
                                                <form action="{{ route('marks.store') }}" method="POST" style="display: inline;">
                                                    @csrf <!-- CSRF-токен для защиты -->
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <input type="hidden" name="subject_id" value="{{ $data['subject']->id }}">

                                                    <!-- Поле для выбора семестра -->
                                                    <div class="input-group" style="width: 200px;">
                                                        <select name="semester" class="form-control" required>
                                                            <option value="" disabled selected>Выберите семестр</option>
                                                            @foreach($data['semesters'] as $semester)
                                                                <option value="{{ $semester }}">Семестр {{ $semester }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <!-- Поле для ввода оценки -->
                                                    <div class="input-group" style="width: 250px;">
                                                        <input type="number" name="mark" class="form-control" min="2" max="5" required placeholder="Оценка">
                                                        <button type="submit" class="btn btn-primary">
                                                            Сохранить
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Скрипт для сворачивания/разворачивания -->
    <script>
        function toggleCollapse(elementId) {
            const element = document.getElementById(elementId);
            const icon = document.querySelector(`#${elementId}`).previousElementSibling.querySelector('.toggle-icon');

            if (element.style.display === "none") {
                element.style.display = "block"; // Разворачиваем
                icon.textContent = "▼"; // Меняем иконку на "вниз"
            } else {
                element.style.display = "none"; // Сворачиваем
                icon.textContent = "▶"; // Меняем иконку на "вправо"
            }
        }
    </script>
@endsection
