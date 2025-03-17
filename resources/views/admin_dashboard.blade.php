<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>Панель администратора</h1>

        <!-- Кнопка для сворачивания/разворачивания статистики -->
        <button class="btn btn-secondary mb-3" id="toggleStatistics">Свернуть статистику</button>

        <!-- Статистика по успеваемости -->
        <div id="statisticsSection">
            <h2 class="mt-4">Статистика по успеваемости</h2>
            @foreach($statistics as $subjectStat)
                <div class="mt-3">
                    <h3>Предмет: {{ $subjectStat['subject_name'] }}</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Группа</th>
                                <th>Средний балл</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjectStat['groups'] as $groupStat)
                                <tr>
                                    <td>{{ $groupStat['group_name'] }}</td>
                                    <td>{{ $groupStat['average_mark'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                    <label for="subjects" class="form-label">Предметы (JSON)</label>
                    <textarea name="subjects" class="form-control" required></textarea>
                    @error('subjects')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Создать группу</button>
            </form>
        </div>

        <!-- Кнопка для сворачивания/разворачивания формы регистрации студента -->
        <button class="btn btn-secondary mb-3" id="toggleStudentForm">Свернуть форму регистрации студента</button>

        <!-- Форма для регистрации нового студента -->
        <div id="studentFormSection">
            <h2 class="mt-4">Зарегистрировать нового студента</h2>
            <form action="{{ route('student.register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Имя студента</label>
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
                <div class="mb-3">
                    <label for="group_id" class="form-label">Группа</label>
                    <select name="group_id" class="form-control" required>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                        @endforeach
                    </select>
                    @error('group_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Зарегистрировать студента</button>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Сворачивание/разворачивание статистики
            $('#toggleStatistics').click(function() {
                $('#statisticsSection').toggle();
                $(this).text(function(i, text) {
                    return text === "Свернуть статистику" ? "Развернуть статистику" : "Свернуть статистику";
                });
            });

            // Сворачивание/разворачивание формы добавления группы
            $('#toggleGroupForm').click(function() {
                $('#groupFormSection').toggle();
                $(this).text(function(i, text) {
                    return text === "Свернуть форму добавления группы" ? "Развернуть форму добавления группы" : "Свернуть форму добавления группы";
                });
            });

            // Сворачивание/разворачивание формы регистрации студента
            $('#toggleStudentForm').click(function() {
                $('#studentFormSection').toggle();
                $(this).text(function(i, text) {
                    return text === "Свернуть форму регистрации студента" ? "Развернуть форму регистрации студента" : "Свернуть форму регистрации студента";
                });
            });
        });
    </script>
</body>
</html>
