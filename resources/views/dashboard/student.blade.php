@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Личный кабинет студента
    </h2>
@endsection

@section('content')
    <div class="container mt-5">
        <h1>Ваши оценки</h1>

        @foreach($subjectsBySemester as $semester => $subjects)
            <div class="mt-4">
                <!-- Заголовок семестра с иконкой для сворачивания -->
                <h2 onclick="toggleCollapse('semester-{{ $semester }}')" style="cursor: pointer;">
                    Семестр {{ $semester }}
                    <span class="toggle-icon" id="icon-semester-{{ $semester }}">▼</span>
                </h2>

                <!-- Контейнер для таблицы (можно свернуть/развернуть) -->
                <div id="semester-{{ $semester }}" class="collapsible">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Название предмета</th>
                                <th>Оценка</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $subject)
                                <tr>
                                    <td>{{ $subject['subject_name'] }}</td>
                                    <td>
                                        @if(isset($marks[$subject['subject_id']]))
                                            {{ $marks[$subject['subject_id']]->mark }}
                                        @else
                                            Оценка еще не стоит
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

    <!-- Скрипт для сворачивания/разворачивания -->
    <script>
        function toggleCollapse(elementId) {
            const element = document.getElementById(elementId);
            const icon = document.getElementById(`icon-${elementId}`);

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
