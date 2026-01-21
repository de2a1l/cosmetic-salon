<!DOCTYPE html>
<html>
<head><title>Создать сеанс</title></head>
<body>
<h2>Новый сеанс</h2>

<form action="{{ route('seansy.store') }}" method="POST">
    @csrf

    <label>Клиент:</label>
    <select name="id_klient" required>
        @foreach($klienty as $klient)
            <option value="{{ $klient->id }}">
                {{ $klient->familiya ?? '' }} {{ $klient->imya ?? $klient->fio ?? '' }}
            </option>
        @endforeach
    </select><br><br>

    <label>Косметолог:</label>
    <select name="id_kosmetolog" required>
        @foreach($kosmetologi as $kosmetolog)
            <option value="{{ $kosmetolog->id }}">
                {{ $kosmetolog->familiya ?? '' }} {{ $kosmetolog->imya ?? $kosmetolog->fio ?? '' }}
            </option>
        @endforeach
    </select><br><br>

    <label>Начало:</label>
    <input type="datetime-local" name="data_nachala" value="{{ $seans->data_nachala ?? '' }}"><br><br>

    <label>Конец:</label>
    <input type="datetime-local" name="data_okonchaniya" value="{{ $seans->data_okonchaniya ?? '' }}"><br><br>

    <label>Услуги (Ctrl+Click):</label><br>
    <select name="uslugi_id[]" multiple size="8">
        @foreach($uslugi as $usluga)
            <option value="{{ $usluga->id }}">
                {{ $usluga->nazvanie }} ({{ $usluga->stoimost ?? '' }} ₽)
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Создать</button>
    <a href="/seansy">Отмена</a>
</form>
</body>
</html>
