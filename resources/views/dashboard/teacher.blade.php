@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Панель учителя
    </h2>
@endsection

@section('content')
    <div class="container mt-5">
        <!-- Статистика курируемой группы -->
        @if($user->curated_group_id && $groupStatistics)
            <div class="card mb-5">
                <div class="card-header bg-primary text-white">
                    <h2>Статистика курируемой группы: {{ $groupStatistics['group']->group_name }}</h2>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card text-white bg-success">
                                <div class="card-body">
                                    <h5 class="card-title">Средний балл (бюджет)</h5>
                                    <p class="card-text display-4">{{ number_format($groupStatistics['budgetary_average'], 2) }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-info">
                                <div class="card-body">
                                    <h5 class="card-title">Средний балл (внебюджет)</h5>
                                    <p class="card-text display-4">{{ number_format($groupStatistics['non_budgetary_average'], 2) }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-danger">
                                <div class="card-body">
                                    <h5 class="card-title">Всего задолженностей</h5>
                                    <p class="card-text display-4">{{ $groupStatistics['total_debts'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="mt-4">Успеваемость студентов</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Студент</th>
                                    @foreach(range(1, 8) as $semester)
                                        <th>Семестр {{ $semester }}</th>
                                    @endforeach
                                    <th>Общий средний</th>
                                    <th>Задолженности</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupStatistics['students'] as $student)
                                    <tr class="{{ $student['debts_count'] > 0 ? 'table-warning' : '' }}">
                                        <td>{{ $student['name'] }}</td>
                                        @foreach($student['semesters'] as $semester)
                                            <td class="{{ $semester['has_debts'] ? 'text-danger' : '' }}">
                                                {{ $semester['average'] ?? '-' }}
                                            </td>
                                        @endforeach
                                        <td class="font-weight-bold">{{ $student['overall_average'] ?? '-' }}</td>
                                        <td class="{{ $student['debts_count'] > 0 ? 'text-danger font-weight-bold' : '' }}">
                                            {{ $student['debts_count'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card mb-5 mt-4">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Список должников группы</h3>
                    <button class="btn btn-sm btn-light toggle-debtors" onclick="toggleDebtorsTable()">
                        Свернуть ▼
                    </button>
                </div>
                <div class="card-body" id="debtorsTable">
                    @php
                        $debtors = $groupStatistics['students']->filter(function($student) {
                            return $student['debts_count'] > 0;
                        });
                    @endphp

                    @if($debtors->isEmpty())
                        <div class="alert alert-info">
                            В группе нет должников
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Студент</th>
                                        <th>Предметы с задолженностью</th>
                                        <th>Оценки</th>
                                        <th>Семестры</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($debtors as $student)
                                        @php
                                            $badMarks = $student['marks']->filter(function($mark) {
                                                return $mark['mark'] < 3;
                                            })->groupBy('subject.full_name');
                                        @endphp
                                        <tr>
                                            <td class="font-weight-bold">{{ $student['name'] }}</td>
                                            <td>
                                                @foreach($badMarks as $subject => $marks)
                                                    <div>{{ $subject }}</div>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($badMarks as $marks)
                                                    <div>{{ $marks->pluck('mark')->implode(', ') }}</div>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($badMarks as $marks)
                                                    <div>{{ $marks->pluck('semester')->implode(', ') }}</div>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Предметы преподавателя -->
        <h2 class="mb-4">Мои предметы</h2>
        @foreach($subjectsData as $data)
            <div class="mt-4">
                <h2>
                    Предмет: {{ $data['subject']->full_name }}
                    <span class="toggle-icon" onclick="toggleCollapse('subject-{{ $data['subject']->id }}')">▼</span>
                </h2>

                <div id="subject-{{ $data['subject']->id }}" class="collapsible">
                    @foreach($data['groups'] as $group)
                        <div class="mt-3">
                            <h3>Группа: {{ $group->group_name }}</h3>

                            @php
                                $groupStudents = collect($data['students'])
                                    ->where('group_id', $group->id)
                                    ->all();
                            @endphp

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
                                                <form action="{{ route('marks.store') }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <input type="hidden" name="subject_id" value="{{ $data['subject']->id }}">

                                                    <div class="input-group" style="width: 200px;">
                                                        <select name="semester" class="form-control" required>
                                                            <option value="" disabled selected>Выберите семестр</option>
                                                            @foreach($data['semesters'] as $semester)
                                                                <option value="{{ $semester }}">Семестр {{ $semester }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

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

    <script>
        function toggleCollapse(elementId) {
            const element = document.getElementById(elementId);
            const icon = document.querySelector(`#${elementId}`).previousElementSibling.querySelector('.toggle-icon');

            if (element.style.display === "none") {
                element.style.display = "block";
                icon.textContent = "▼";
            } else {
                element.style.display = "none";
                icon.textContent = "▶";
            }
        }
        function toggleDebtorsTable() {
        const table = document.getElementById('debtorsTable');
        const button = document.querySelector('.toggle-debtors');

        if (table.style.display === 'none') {
            table.style.display = 'block';
            button.innerHTML = 'Свернуть ▼';
        } else {
            table.style.display = 'none';
            button.innerHTML = 'Развернуть ▶';
        }
    }

    // Инициализация - таблица развернута по умолчанию
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('debtorsTable').style.display = 'block';
    });
    </script>
@endsection
