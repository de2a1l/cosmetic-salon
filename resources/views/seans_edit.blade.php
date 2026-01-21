<!DOCTYPE html>
<html>
<head><title>Редактировать сеанс</title></head>
<body>
<h2>Сеанс #{{ $seans->id }}</h2>

<form action="{{ route('seansy.update', $seans->id) }}" method="POST">
    @csrf @method('PUT')

    <label>Клиент:</label>
    <select name="id_klient" required>
        @foreach($klienty as $klient)
            <option value="{{ $klient->id }}"
                {{ $seans->id_klienta == $klient->id ? 'selected' : '' }}>
                {{ $klient->familiya ?? '' }} {{ $klient->imya ?? $klient->fio ?? '' }}
            </option>
        @endforeach
    </select><br><br>

    <label>Косметолог:</label>
    <select name="id_kosmetolog" required>
        @foreach($kosmetologi as $kosmetolog)
            <option value="{{ $kosmetolog->id }}"
                {{ $seans->id_kosmetologa == $kosmetolog->id ? 'selected' : '' }}>
                {{ $kosmetolog->familiya ?? '' }} {{ $kosmetolog->imya ?? $kosmetolog->fio ?? '' }}
            </option>
        @endforeach
    </select><br><br>

    <label>Начало:</label>
    <input type="datetime-local" name="data_nachala" value="{{ $seans->data_nachala }}" required><br><br>

    <label>Конец:</label>
    <input type="datetime-local" name="data_okonchaniya" value="{{ $seans->data_okonchaniya }}" required><br><br>

    <label>Услуги (Ctrl+Click):</label><br>
    <select name="uslugi_id[]" multiple size="8">
        @foreach($uslugi as $usluga)
            <option value="{{ $usluga->id }}">{{ $usluga->nazvanie }} ({{ $usluga->stoimost }}₽)</option>
        @endforeach
    </select><br><br>

    <button type="submit">Сохранить</button>
    <a href="/seansy">Отмена</a>
</form>
</body>
</html>
