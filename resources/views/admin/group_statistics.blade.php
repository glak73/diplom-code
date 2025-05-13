@extends('layouts.app')

@section('header')
<div class="header-container bg-gradient-primary text-white py-4 shadow">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0 font-weight-bold">
                    <i class="fas fa-users-class mr-2"></i>Подробная статистика группы: {{ $group->group_name }}
                </h2>
                <div class="header-stats mt-2">
                    <span class="badge badge-light mr-2">
                        <i class="fas fa-users mr-1"></i> {{ $studentsStatistics->count() }} студентов
                    </span>
                    <span class="badge badge-light">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ $debtors->count() }} должников
                    </span>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-light">
                <i class="fas fa-arrow-left mr-1"></i> Назад
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container py-4">
    @if($studentsStatistics->isEmpty())
        <div class="alert alert-info shadow-sm">
            <i class="fas fa-info-circle mr-2"></i> В этой группе пока нет студентов или данных об успеваемости.
        </div>
    @else
        <!-- Навигация по семестрам -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-2">
                <ul class="nav nav-pills" id="semesterTabs" role="tablist">
                    @foreach(range(1, 8) as $semester)
                    <li class="nav-item">
                        <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                           id="sem{{ $semester }}-tab"
                           data-toggle="pill"
                           href="#sem{{ $semester }}"
                           role="tab"
                           aria-controls="sem{{ $semester }}"
                           aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                            <i class="fas fa-calendar-alt mr-1"></i> {{ $semester }} семестр
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Контент семестров -->
        <div class="tab-content" id="semesterContent">
            @foreach(range(1, 8) as $semester)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                 id="sem{{ $semester }}"
                 role="tabpanel"
                 aria-labelledby="sem{{ $semester }}-tab">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="align-middle sortable-column" data-direction="asc">
                                            <button class="btn btn-link p-0 text-dark font-weight-bold" onclick="sortTable(event, 0)">
                                                <i class="fas fa-user mr-1"></i> Студент
                                            </button>
                                        </th>
                                        <th class="align-middle sortable-column" data-direction="asc">
                                            <button class="btn btn-link p-0 text-dark font-weight-bold" onclick="sortTable(event, 1)">
                                                <i class="fas fa-book mr-1"></i> Предметы и оценки
                                            </button>
                                        </th>
                                        <th class="align-middle sortable-column" data-direction="desc">
                                            <button class="btn btn-link p-0 text-dark font-weight-bold" onclick="sortTable(event, 2)">
                                                <i class="fas fa-chart-line mr-1"></i> Средний балл
                                            </button>
                                        </th>
                                        <th class="align-middle sortable-column" data-direction="asc">
                                            <button class="btn btn-link p-0 text-dark font-weight-bold" onclick="sortTable(event, 3)">
                                                <i class="fas fa-chart-pie mr-1"></i> Распределение
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($studentsStatistics as $studentStat)
                                    @php
                                        $semesterData = $studentStat['semesters']->firstWhere('semester', $semester);
                                    @endphp
                                    <tr class="{{ $studentStat['has_twos'] ? 'table-warning' : '' }}">
                                        <td class="font-weight-bold align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="student-avatar mr-2">
                                                    <i class="fas fa-user-circle fa-lg text-primary"></i>
                                                </div>
                                                <div>
                                                    {{ $studentStat['student_name'] }}
                                                    @if($studentStat['has_twos'])
                                                        <span class="badge badge-danger ml-2">Долги</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            @if($semesterData && $semesterData['subjects'])
                                                @foreach($semesterData['subjects'] as $subject)
                                                <div class="d-flex align-items-center mb-1">
                                                    <span class="text-muted mr-2">{{ $loop->iteration }}.</span>
                                                    <span class="font-weight-bold flex-grow-1">{{ $subject['subject_name'] }}</span>
                                                    <span class="badge badge-{{ $subject['mark'] >= 4 ? 'success' : ($subject['mark'] == 3 ? 'warning' : 'danger') }}">
                                                        {{ $subject['mark'] }}
                                                    </span>
                                                </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Нет данных</span>
                                            @endif
                                        </td>
                                        <td class="font-weight-bold align-middle text-center">
                                            @if($semesterData)
                                            <span class="display-4 text-{{ getMarkColor($semesterData['semester_average']) }}">
                                                {{ number_format($semesterData['semester_average'], 1) }}
                                            </span>
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if($semesterData)
                                                <div class="progress" style="height: 20px;">
                                                    @foreach($semesterData['marks_distribution'] as $mark => $count)
                                                    <div class="progress-bar bg-{{ $mark >= 4 ? 'success' : ($mark == 3 ? 'warning' : 'danger') }}"
                                                         style="width: {{ ($count / array_sum($semesterData['marks_distribution'])) * 100 }}%"
                                                         title="{{ $mark }}: {{ $count }}">
                                                    </div>
                                                    @endforeach
                                                </div>
                                                <small class="text-muted">
                                                    @foreach($semesterData['marks_distribution'] as $mark => $count)
                                                    <span class="mr-2"><span class="font-weight-bold">{{ $mark }}</span>: {{ $count }}</span>
                                                    @endforeach
                                                </small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <!-- Список должников -->
    <div class="card shadow-sm mt-5 border-danger">
        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">
                <i class="fas fa-exclamation-triangle mr-2"></i> Список должников группы
            </h3>
        </div>
        <div class="card-body">
            @if($debtors->isEmpty())
                <div class="alert alert-success mb-0">
                    <i class="fas fa-check-circle mr-2"></i> В этой группе нет студентов с задолженностями!
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th><i class="fas fa-user mr-1"></i> Студент</th>
                                <th><i class="fas fa-book mr-1"></i> Предметы</th>
                                <th><i class="fas fa-graduation-cap mr-1"></i> Оценки</th>
                                <th><i class="fas fa-calendar mr-1"></i> Семестры</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($debtors as $student)
                            <tr>
                                <td class="font-weight-bold">
                                    <div class="d-flex align-items-center">
                                        <div class="student-avatar mr-2">
                                            <i class="fas fa-user-circle fa-lg text-danger"></i>
                                        </div>
                                        <div>{{ $student['student_name'] }}</div>
                                    </div>
                                </td>
                                <td>
                                    @foreach($student['debts'] as $debt)
                                    <div class="mb-2">
                                        <i class="fas fa-book text-muted mr-2"></i>
                                        <span class="font-weight-bold">{{ $debt['subject_name'] }}</span>
                                    </div>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($student['debts'] as $debt)
                                    <div class="mb-2">
                                        @foreach($debt['marks'] as $mark)
                                        <span class="badge badge-danger mr-1">{{ $mark }}</span>
                                        @endforeach
                                    </div>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($student['debts'] as $debt)
                                    <div class="mb-2">
                                        @foreach($debt['semesters'] as $semester)
                                        <span class="badge badge-secondary mr-1">{{ $semester }}</span>
                                        @endforeach
                                    </div>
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
</div>

<!-- Подключаем необходимые библиотеки -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .bg-gradient-primary {
        background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%) !important;
    }
    .nav-pills .nav-link.active {
        background-color: #5e72e4;
        color: white;
    }
    .nav-pills .nav-link {
        color: #495057;
        margin-right: 5px;
    }
    .sortable-column.active .btn-link {
        color: #5e72e4 !important;
        font-weight: bold !important;
    }
    .student-avatar {
        width: 30px;
        text-align: center;
    }
    .progress {
        border-radius: 10px;
        background-color: #e9ecef;
    }
    .progress-bar {
        transition: width 0.6s ease;
    }
    .badge-success { background-color: #2dce89; }
    .badge-warning { background-color: #fb6340; }
    .badge-danger { background-color: #f5365c; }
    .badge-info { background-color: #11cdef; }
    .badge-primary { background-color: #5e72e4; }
    .badge-secondary { background-color: #6c757d; }
    .badge-light { background-color: #f8f9fa; color: #495057; }
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.03);
    }
    .header-container {
        margin-bottom: 20px;
        border-radius: 0 0 10px 10px;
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

function sortTable(event, columnIndex) {
    // Находим активную вкладку семестра
    const activeTab = document.querySelector('#semesterTabs .nav-link.active');
    if (!activeTab) return;

    const semesterId = activeTab.getAttribute('aria-controls');
    const semesterTable = document.querySelector(`#${semesterId}`);

    if (!semesterTable) {
        console.error('Таблица семестра не найдена');
        return;
    }

    // Получаем все кнопки сортировки в текущей таблице
    const sortButtons = semesterTable.querySelectorAll('.sortable-column');

    // Сбрасываем активное состояние у всех кнопок
    sortButtons.forEach(button => {
        button.classList.remove('active');
    });

    // Добавляем активное состояние нажатой кнопке
    const clickedColumn = event.target.closest('.sortable-column');
    clickedColumn.classList.add('active');

    // Получаем текущее направление сортировки
    let direction = clickedColumn.getAttribute('data-direction') === 'asc' ? 'desc' : 'asc';

    // Обновляем направление сортировки для следующего клика
    clickedColumn.setAttribute('data-direction', direction);

    // Получаем все строки таблицы
    const tbody = semesterTable.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));

    // Сортируем строки
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();

        // Специальная обработка для колонки с оценками
        if (columnIndex === 1) {
            const aMarks = Array.from(a.querySelectorAll('.badge'))
                .map(badge => parseInt(badge.textContent))
                .filter(Number.isFinite);
            const bMarks = Array.from(b.querySelectorAll('.badge'))
                .map(badge => parseInt(badge.textContent))
                .filter(Number.isFinite);

            if (aMarks.length > 0 && bMarks.length > 0) {
                const avgAMark = aMarks.reduce((sum, mark) => sum + mark, 0) / aMarks.length;
                const avgBMark = bMarks.reduce((sum, mark) => sum + mark, 0) / bMarks.length;

                return direction === 'asc'
                    ? avgAMark - avgBMark
                    : avgBMark - avgAMark;
            }
        }

        // Специальная обработка для среднего балла
        if (columnIndex === 2) {
            const aNum = parseFloat(aValue) || 0;
            const bNum = parseFloat(bValue) || 0;
            return direction === 'asc' ? aNum - bNum : bNum - aNum;
        }

        // Для остальных колонок
        return direction === 'asc'
            ? aValue.localeCompare(bValue, 'ru')
            : bValue.localeCompare(aValue, 'ru');
    });

    // Очищаем текущее содержимое таблицы
    tbody.innerHTML = '';

    // Добавляем отсортированные строки обратно
    rows.forEach(row => {
        tbody.appendChild(row);
    });

    // Сохраняем состояние сортировки для текущего семестра
    localStorage.setItem(`sort_${semesterId}`, JSON.stringify({
        column: columnIndex,
        direction: direction
    }));
}
</script>
@endsection
