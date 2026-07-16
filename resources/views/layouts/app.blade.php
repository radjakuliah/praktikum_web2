<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>

<h2>Website Portfolio</h2>

<hr>

<a href="/home">Home</a> |
<a href="/profil">Profil</a> |
<a href="/pendidikan">Pendidikan</a> |
<a href="/keahlian">Keahlian</a>

<hr>

@yield('content')

<hr>

<footer>
    Copyright © 2026
</footer>

</body>
</html>