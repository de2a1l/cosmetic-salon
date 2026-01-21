<!DOCTYPE html>
<html>
<head>
    <title>Сеансы</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
<h1>Список сеансов</h1>

<!-- ПРОСТАЯ НАДПИСЬ -->
<a href="{{ route('seansy.create') }}">Новый сеанс</a>

<table>
    <tr>
        <th>ID</th>
        <th>Клиент</th>
        <th>Косметолог</th>
        <th>Начало</th>
        <th>Конец</th>
        <th>Услуги</th>
        <th>Действия</th>
    </tr>
    @foreach($seansy as $seans)
        <tr>
            <td>{{ $seans->id }}</td>
            <td>
                {{ $seans->klient->familiya ?? $seans->klient->fio ?? $seans->id_klienta ?? 'N/A' }}
                {{ $seans->klient->imya ?? '' }}
            </td>
            <td>
                {{ $seans->kosmetolog->familiya ?? $seans->kosmetolog->fio ?? $seans->id_kosmetologa ?? 'N/A' }}
                {{ $seans->kosmetolog->imya ?? '' }}
            </td>
            <td>{{ \Carbon\Carbon::parse($seans->data_nachala)->format('H:i d.m.Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($seans->data_okonchaniya)->format('H:i d.m.Y') }}</td>
            <td>
                @forelse($seans->uslugi_list as $usluga)
                    {{ $usluga->nazvanie }} ({{ $usluga->stoimost }}₽)<br>
                @empty
                    -
                @endforelse
            </td>
            <td>
                <a href="{{ route('seansy.edit', $seans->id) }}">Редактировать</a> |
                <form action="{{ route('seansy.destroy', $seans->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Удалить сеанс?')">Удалить</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
