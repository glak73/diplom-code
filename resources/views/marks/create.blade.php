<form action="{{ route('marks.store') }}" method="post">
    @csrf

    <!-- Выпадающий список для названия предмета -->
    <label for="subject_name">Название предмета:</label>
    <select name="subject_name" id="subject_name">
        @foreach($subjects as $subject)
            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
        @endforeach
    </select>

    <!-- Выпадающий список для имени ученика -->
    <label for="student_name">Имя ученика:</label>
    <select name="student_name" id="student_name">
        @foreach($students as $student)
            <option value="{{ $student->id }}">{{ $student->name }}</option>
        @endforeach
    </select>

    <!-- Поле для оценки -->
    <label for="mark">Оценка:</label>
    <input type="number" name="mark" id="mark" placeholder="Оценка">

    <!-- Кнопка отправки формы -->
    <button type="submit">Отправить форму</button>
</form>
