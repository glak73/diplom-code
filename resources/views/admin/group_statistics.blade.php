@extends('layouts.app')

@section('header')
<div class="header-container">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Подробная статистика группы: {{ $group->group_name }}
    </h2>
    <div class="header-stats">
        <span class="stat-item">
            <i class="fas fa-users"></i>
            {{ $studentsStatistics->count() }} студентов
        </span>
        <span class="stat-item">
            <i class="fas fa-book"></i>
            {{ $debtors->count() }} должников
        </span>
    </div>
</div>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Статистика группы: {{ $group->group_name }}</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Назад
        </a>
    </div>

    @if($studentsStatistics->isEmpty())
        <div class="alert alert-info">
            В этой группе пока нет студентов или данных об успеваемости.
        </div>
    @else
        <!-- Навигация по семестрам -->
        <ul class="nav nav-tabs mb-4" id="semesterTabs" role="tablist">
            @foreach(range(1, 8) as $semester)
            <li class="nav-item">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                   id="sem{{ $semester }}-tab"
                   data-toggle="tab"
                   href="#sem{{ $semester }}"
                   role="tab"
                   aria-controls="sem{{ $semester }}"
                   aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                    {{ $semester }} семестр
                </a>
            </li>
            @endforeach
        </ul>

        <!-- Контент семестров -->
        <div class="tab-content" id="semesterContent">
            @foreach(range(1, 8) as $semester)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                 id="sem{{ $semester }}"
                 role="tabpanel"
                 aria-labelledby="sem{{ $semester }}-tab">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th class="align-middle sortable-column" data-direction="asc">
                                    <button class="btn btn-link p-0" onclick="sortTable(event, 0)">
                                        Студент
                                    </button>
                                </th>
                                <th class="align-middle sortable-column" data-direction="asc">
                                    <button class="btn btn-link p-0" onclick="sortTable(event, 1)">
                                        Предметы и оценки
                                    </button>
                                </th>
                                <th class="align-middle sortable-column" data-direction="desc">
                                    <button class="btn btn-link p-0" onclick="sortTable(event, 2)">
                                        Средний балл
                                    </button>
                                </th>
                                <th class="align-middle sortable-column" data-direction="asc">
                                    <button class="btn btn-link p-0" onclick="sortTable(event, 3)">
                                        Распределение оценок
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentsStatistics as $studentStat)
                            @php
                                $semesterData = $studentStat['semesters']->firstWhere('semester', $semester);
                            @endphp
                            <tr class="{{ $studentStat['percentage_without_threes'] < 100 ? 'table-warning' : '' }}">
                                <td class="font-weight-bold align-middle">
                                    {{ $studentStat['student_name'] }}
                                    @if($studentStat['percentage_without_threes'] < 100)
                                        <i class="fas fa-bell text-warning ml-2" title="Имеет задолженности"></i>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if($semesterData && $semesterData['subjects'])
                                        @foreach($semesterData['subjects'] as $subject)
                                        <div class="subject-item">
                                            <span class="font-weight-bold">{{ $subject['subject_name'] }}:</span>
                                            <span class="mark {{ $subject['mark'] <= 3 ? 'text-danger' : 'text-success' }}">
                                                {{ $subject['mark'] }}
                                            </span>
                                        </div>
                                        @endforeach
                                    @else
                                        Нет данных
                                    @endif
                                </td>
                                <td class="font-weight-bold align-middle">
                                    {{ $semesterData ? number_format($semesterData['semester_average'], 2) : '-' }}
                                </td>
                                <td class="align-middle">
                                    @if($semesterData)
                                        @foreach($semesterData['marks_distribution'] as $mark => $count)
                                        <div class="distribution-item">
                                            <span class="mark-{{ $mark }}">{{ $mark }}</span>: {{ $count }}
                                        </div>
                                        @endforeach
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<div class="mt-5">

    <div class="debtors-section mt-5">
        <div class="section-header">
            <h2 class="mb-3 font-weight-bold">Список должников группы</h2>
            <div class="debtors-stats">
                <span class="stat-item">
                    <i class="fas fa-user-times"></i>
                    {{ $debtors->count() }} студентов
                </span>
            </div>
        </div>

        @if($debtors->isEmpty())
            <div class="alert alert-info border-0 shadow-sm">
                <i class="fas fa-check-circle mr-2"></i>
                В этой группе нет студентов с задолженностями
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped debtors-table">
                    <thead class="thead-dark">
                        <tr>
                            <th class="align-middle">Студент</th>
                            <th class="align-middle">Предметы с задолженностью</th>
                            <th class="align-middle">Оценки</th>
                            <th class="align-middle">Семестры</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($debtors as $student)
                        <tr class="table-danger debtors-row">
                            <td class="font-weight-bold align-middle">
                                {{ $student['student_name'] }}
                            </td>
                            <td class="align-middle">
                                @foreach($student['debts'] as $debt)
                                <div class="debt-item">
                                    <span class="subject-name">{{ $debt['subject_name'] }}</span>
                                </div>
                                @endforeach
                            </td>
                            <td class="align-middle">
                                @foreach($student['debts'] as $debt)
                                <div class="marks-item">
                                    {{ implode(', ', $debt['marks']->toArray()) }}
                                </div>
                                @endforeach
                            </td>
                            <td class="align-middle">
                                @foreach($student['debts'] as $debt)
                                <div class="semesters-item">
                                    {{ implode(', ', $debt['semesters']->toArray()) }}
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
<!-- Подключаем необходимые библиотеки -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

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

    const semesterId = activeTab.getAttribute('aria-controls'); // получаем ID типа "sem1"
    const semesterTable = document.querySelector(`#${semesterId}`); // ищем таблицу по этому ID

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
            const aMarks = Array.from(a.querySelectorAll('.mark'))
                .map(mark => parseInt(mark.textContent))
                .filter(Number.isFinite);
            const bMarks = Array.from(b.querySelectorAll('.mark'))
                .map(mark => parseInt(mark.textContent))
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

$(document).ready(function() {
    // Инициализация табов
    $('#semesterTabs a').on('click', function(e) {
        e.preventDefault();
        $(this).tab('show');

        // Восстанавливаем состояние сортировки для нового семестра
        const semesterId = $(this).attr('aria-controls');
        const sortState = localStorage.getItem(`sort_${semesterId}`);

        if (sortState) {
            const {column, direction} = JSON.parse(sortState);
            const buttons = $(`#${semesterId} .sortable-column`);

            buttons.removeClass('active');
            const targetButton = buttons.eq(column);

            targetButton.addClass('active');
            targetButton.attr('data-direction', direction);

            // Имитируем клик для применения сортировки
            targetButton.find('button').trigger('click');
        }
    });

    // Активируем первую вкладку при загрузке
    $('#semesterTabs a:first').tab('show');
});
</script>

@endsection
