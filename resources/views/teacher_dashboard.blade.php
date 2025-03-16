<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Панель учителя</h1>

        <!-- Перебираем все предметы -->
        @foreach($subjectsData as $data)
            <div class="mt-4">
                <!-- Информация о предмете -->
                <h2>Предмет: {{ $data['subject']->full_name }}</h2>

                <!-- Список групп -->
                <h3 class="mt-3">Группы, изучающие этот предмет:</h3>
                <ul>
                    @foreach($data['groups'] as $group)
                        <li>{{ $group->group_name }}</li>
                    @endforeach
                </ul>

                <!-- Список студентов -->
                <h3 class="mt-3">Студенты для выставления оценок:</h3>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Имя студента</th>
                            <th>Email</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['students'] as $student)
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
</body>
</html>
