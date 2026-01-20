<!DOCTYPE html>
<html>
<head>
    <title>Сеансы косметического салона</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<h1>Сеансы косметического салона</h1>

@if($seansy->count() > 0)
    <table>
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Косметолог</th>
            <th>Начало</th>
            <th>Окончание</th>
            <th>Услуги</th>
            <th>Стоимость</th>
        </tr>
        @foreach($seansy as $seans)
            <tr>
                <td>{{ $seans->id }}</td>
                <td>{{ $seans->klient->fio ?? 'Нет клиента' }}</td>
                <td>{{ $seans->kosmetolog->fio ?? 'Нет косметолога' }}</td>
                <td>{{ $seans->data_nachala }}</td>
                <td>{{ $seans->data_okonchaniya }}</td>
                <td>
                    @forelse($seans->okazannyeUslugi as $usluga)
                        {{ $usluga->usluga->nazvanie }}<br>
                    @empty
                        Нет услуг
                    @endforelse
                </td>
                <td>
                    @php
                        $total = 0;
                        foreach($seans->okazannyeUslugi as $usluga) {
                            $total += $usluga->usluga->stoimost;
                        }
                    @endphp
                    {{ number_format($total, 0, ',', ' ') }} ₽
                </td>

            </tr>
        @endforeach
    </table>
@else
    <p>Сеансов пока нет. <a href="{{ url('/tinker') }}">Создайте тестовые данные в Tinker</a></p>
@endif
</body>
</html>
