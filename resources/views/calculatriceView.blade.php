<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
</head>
<body>
    <h2>Calculatrice</h2>
    <form method="post" action="/calculer">
        @csrf
        <input type="number" name="a" placeholder="0"><br>
        <select name="operator" id="">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br>
        <input type="number" name="b" placeholder="0"><br>
        <input type="submit" name="submit" value="Ok"><br>
    </form>
    @isset($result)
        <h2>Le résultat : {{ $result }}</h2>
    @endisset
</body>
</html>