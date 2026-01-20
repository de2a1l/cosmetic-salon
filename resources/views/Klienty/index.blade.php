<!DOCTYPE html>
<html>
<head>
    <title>Клиенты</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<h1>Клиенты косметического салона</h1>


@if($klienty->count() > 0)
    <table>
        <tr>
            <th>ID</th>
            <th>ФИО клиента</th>
            <th>Количество сеансов</th>
        </tr>
        @foreach($klienty as $klient)
            <tr>
                <td>{{ $klient->id }}</td>
                <td>{{ $klient->fio }}</td>
                <td>{{ $klient->seansy->count() }}</td>
            </tr>
        @endforeach
    </table>
@else
    <p>Клиентов пока нет</p>
@endif
</body>
</html>
