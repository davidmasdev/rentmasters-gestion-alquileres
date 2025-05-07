<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
</head>
<body>
    <h1>Bienvenido, {{ $name }}!</h1>
    <p>Ya has iniciado sesión.</p>
    <form action="{{ url('logout') }}" method="gET">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>