<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RentMasters')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/">RentMasters</a>
            <a class="navbar-brand" href="/users">Users</a>
            <a class="navbar-brand" href="/properties">Properties</a>
            <a class="navbar-brand" href="/rents">Rent</a>
            <a class="navbar-brand" href="/roles">Roles</a>
            <a class="navbar-brand" href="/reviews">Reviews</a>
            <a class="navbar-brand" href="/mis-reservas">My rents</a>
        </div>
    </nav>

    <div class="mt-4">
        @yield('content')
    </div>
</body>
</html>
