<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Laravel</title>
</head>
<body>
    <h1>Kalkulator DevOps</h1>
    <form method="POST" action="/kalkulator">
        @csrf
        <input type="number" step="any" name="a" value="{{ $a ?? 10 }}" required>
        <select name="operasi">
            <option value="tambah">+</option>
            <option value="kurang">-</option>
            <option value="kali">*</option>
            <option value="bagi">/</option>
        </select>
        <input type="number" step="any" name="b" value="{{ $b ?? 2 }}" required>
        <button type="submit">Hitung</button>
    </form>

    @isset($hasil)
        <p>Hasil: <strong>{{ $hasil }}</strong></p>
    @endisset
</body>
</html>