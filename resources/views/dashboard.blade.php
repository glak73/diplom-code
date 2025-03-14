<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Ваши оценки</h1>

        @foreach($subjectsBySemester as $semester => $subjects)
            <h2 class="mt-4">Семестр {{ $semester }}</h2>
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
        @endforeach
    </div>
</body>
</html>