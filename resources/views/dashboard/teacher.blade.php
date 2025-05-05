@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        <i class="fas fa-chalkboard-teacher mr-2"></i>Панель учителя
    </h2>
@endsection

@section('content')
    <div class="container py-4">
        <!-- Статистика курируемой группы -->
        @if($user->curated_group_id && $groupStatistics)
            <div class="card shadow mb-5">
                <div class="card-header bg-gradient-primary text-white">
                    <h3 class="h4 mb-0">
                        <i class="fas fa-users mr-2"></i>Статистика курируемой группы: {{ $groupStatistics['group']->group_name }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="card bg-success text-white shadow-sm">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><i class="fas fa-ruble-sign mr-1"></i>Бюджет</h5>
                                    <p class="card-text h2">{{ number_format($groupStatistics['budgetary_average'], 2) }}</p>
                                    <small>Средний балл</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-info text-white shadow-sm">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><i class="fas fa-money-bill-wave mr-1"></i>Внебюджет</h5>
                                    <p class="card-text h2">{{ number_format($groupStatistics['non_budgetary_average'], 2) }}</p>
                                    <small>Средний балл</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-danger text-white shadow-sm">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i>Задолженности</h5>
                                    <p class="card-text h2">{{ $groupStatistics['total_debts'] }}</p>
                                    <small>Всего</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h4 class="mb-3"><i class="fas fa-chart-line mr-2"></i>Успеваемость студентов</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Студент</th>
                                    @foreach(range(1, 8) as $semester)
                                        <th class="text-center">Сем. {{ $semester }}</th>
                                    @endforeach
                                    <th class="text-center">Средний</th>
                                    <th class="text-center">Долги</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupStatistics['students'] as $student)
                                    <tr class="{{ $student['debts_count'] > 0 ? 'table-warning' : '' }}">
                                        <td>{{ $student['name'] }}</td>
                                        @foreach($student['semesters'] as $semester)
                                            <td class="text-center {{ $semester['has_debts'] ? 'text-danger font-weight-bold' : '' }}">
                                                {{ $semester['average'] ?? '-' }}
                                            </td>
                                        @endforeach
                                        <td class="text-center font-weight-bold">{{ $student['overall_average'] ?? '-' }}</td>
                                        <td class="text-center {{ $student['debts_count'] > 0 ? 'text-danger font-weight-bold' : '' }}">
                                            {{ $student['debts_count'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-5">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="h4 mb-0">
                        <i class="fas fa-exclamation-circle mr-2"></i>Список должников группы
                    </h3>
                    <button class="btn btn-sm btn-light toggle-debtors" onclick="toggleDebtorsTable()">
                        <i class="fas fa-chevron-down mr-1"></i>Свернуть
                    </button>
                </div>
                <div class="card-body p-0" id="debtorsTable">
                    @php
                        $debtors = $groupStatistics['students']->filter(function($student) {
                            return $student['debts_count'] > 0;
                        });
                    @endphp

                    @if($debtors->isEmpty())
                        <div class="alert alert-info m-3">
                            <i class="fas fa-info-circle mr-2"></i>В группе нет должников
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Студент</th>
                                        <th>Предмет</th>
                                        <th>Оценка</th>
                                        <th>Семестр</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($debtors as $student)
                                        @php
                                            $badMarks = $student['marks']->filter(function($mark) {
                                                return $mark['mark'] < 3;
                                            });
                                        @endphp
                                        @foreach($badMarks as $mark)
                                            <tr>
                                                <td class="font-weight-bold">{{ $student['name'] }}</td>
                                                <td>{{ $mark->subject->full_name ?? 'Неизвестный предмет' }}</td>
                                                <td>
                                                    <span class="badge badge-danger">{{ $mark->mark }}</span>
                                                </td>
                                                <td>{{ $mark->semester }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editMarkModal"
                                                        data-mark-id="{{ $mark->id }}"
                                                        data-student-name="{{ $student['name'] }}"
                                                        data-subject-name="{{ $mark->subject->full_name ?? 'Неизвестный предмет' }}"
                                                        data-current-mark="{{ $mark->mark }}"
                                                        data-semester="{{ $mark->semester }}">
                                                        <i class="fas fa-edit"></i> Изменить
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Предметы преподавателя -->
        <div class="card shadow">
            <div class="card-header bg-white">
                <h3 class="h4 mb-0">
                    <i class="fas fa-book-open mr-2"></i>Мои предметы
                </h3>
            </div>
            <div class="card-body">
                @foreach($subjectsData as $data)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded cursor-pointer"
                             onclick="toggleCollapse('subject-{{ $data['subject']->id }}')">
                            <h4 class="mb-0">
                                <i class="fas fa-chevron-down mr-2 text-primary"></i>
                                {{ $data['subject']->full_name }}
                            </h4>
                            <span class="badge badge-primary">
                                {{ count($data['groups']) }} групп
                            </span>
                        </div>

                        <div id="subject-{{ $data['subject']->id }}" class="collapse show">
                            @foreach($data['groups'] as $group)
                                <div class="mt-3">
                                    <h5 class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                                        <span>
                                            <i class="fas fa-users mr-2"></i>{{ $group->group_name }}
                                        </span>
                                        <span class="badge badge-info">
                                            {{ collect($data['students'])->where('group_id', $group->id)->count() }} студентов
                                        </span>
                                    </h5>

                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Студент</th>
                                                    <th>Email</th>
                                                    <th>Оценки</th>
                                                    <th>Добавить оценку</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach(collect($data['students'])->where('group_id', $group->id) as $student)
                                                    <tr>
                                                        <td>{{ $student->name }}</td>
                                                        <td>{{ $student->email }}</td>
                                                        <td>
                                                            @php
                                                                $studentMarks = $student->marks->where('subject_id', $data['subject']->id);
                                                            @endphp
                                                            @if($studentMarks->isNotEmpty())
                                                                @foreach($studentMarks as $mark)
                                                                    <span class="badge badge-{{ $mark->mark >= 4 ? 'success' : ($mark->mark == 3 ? 'warning' : 'danger') }} mr-1">
                                                                        {{ $mark->mark }} (сем. {{ $mark->semester }})
                                                                    </span>
                                                                @endforeach
                                                            @else
                                                                <span class="text-muted">Нет оценок</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <form action="{{ route('marks.store') }}" method="POST" class="form-inline">
                                                                @csrf
                                                                <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                                <input type="hidden" name="subject_id" value="{{ $data['subject']->id }}">

                                                                <select name="semester" class="form-control form-control-sm mr-2" required style="width: 120px;">
                                                                    <option value="" disabled selected>Семестр</option>
                                                                    @foreach($data['semesters'] as $semester)
                                                                        <option value="{{ $semester }}">{{ $semester }}</option>
                                                                    @endforeach
                                                                </select>

                                                                <select name="mark" class="form-control form-control-sm mr-2" required style="width: 80px;">
                                                                    <option value="" disabled selected>Оценка</option>
                                                                    <option value="2">2</option>
                                                                    <option value="3">3</option>
                                                                    <option value="4">4</option>
                                                                    <option value="5">5</option>
                                                                </select>

                                                                <button type="submit" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-plus"></i> Добавить
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Модальное окно редактирования оценки -->
    <div class="modal fade" id="editMarkModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Изменение оценки</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editMarkForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Студент:</label>
                            <input type="text" class="form-control" id="modalStudentName" readonly>
                        </div>
                        <div class="form-group">
                            <label>Предмет:</label>
                            <input type="text" class="form-control" id="modalSubjectName" readonly>
                        </div>
                        <div class="form-group">
                            <label>Семестр:</label>
                            <input type="text" class="form-control" id="modalSemester" readonly>
                        </div>
                        <div class="form-group">
                            <label>Новая оценка:</label>
                            <select name="mark" class="form-control" required>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%) !important;
        }
        .cursor-pointer {
            cursor: pointer;
        }
        .badge-success { background-color: #2dce89; }
        .badge-warning { background-color: #fb6340; }
        .badge-danger { background-color: #f5365c; }
        .badge-info { background-color: #11cdef; }
        .badge-primary { background-color: #5e72e4; }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }
        .form-control-sm {
            height: calc(1.5em + 0.5rem + 2px);
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }
    </style>

    <script>
        function toggleCollapse(elementId) {
            const element = document.getElementById(elementId);
            const icon = element.previousElementSibling.querySelector('i.fa-chevron-down');

            if (element.classList.contains('show')) {
                element.classList.remove('show');
                icon.classList.replace('fa-chevron-down', 'fa-chevron-right');
            } else {
                element.classList.add('show');
                icon.classList.replace('fa-chevron-right', 'fa-chevron-down');
            }
        }

        function toggleDebtorsTable() {
            const table = document.getElementById('debtorsTable');
            const button = document.querySelector('.toggle-debtors');
            const icon = button.querySelector('i');

            if (table.style.display === 'none') {
                table.style.display = 'block';
                button.innerHTML = '<i class="fas fa-chevron-down mr-1"></i>Свернуть';
            } else {
                table.style.display = 'none';
                button.innerHTML = '<i class="fas fa-chevron-right mr-1"></i>Развернуть';
            }
        }

        // Обработка модального окна редактирования оценки
        $('#editMarkModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const markId = button.data('mark-id');
            const studentName = button.data('student-name');
            const subjectName = button.data('subject-name');
            const currentMark = button.data('current-mark');
            const semester = button.data('semester');

            const modal = $(this);
            modal.find('#modalStudentName').val(studentName);
            modal.find('#modalSubjectName').val(subjectName);
            modal.find('#modalSemester').val(semester);
            modal.find('select[name="mark"]').val(currentMark);
            modal.find('#editMarkForm').attr('action', `/marks/${markId}`);
        });

        // Инициализация
        document.addEventListener('DOMContentLoaded', function() {
            // Активируем все collapse-элементы
            $('.collapse').collapse();
        });
    </script>
@endsection
