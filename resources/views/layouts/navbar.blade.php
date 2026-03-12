<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title')</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<link rel="stylesheet" href="{{ asset('css/berita.css') }}">

</head>

<body>

<nav class="navbar">

<div class="logo">MyShop</div>

<ul class="menu">
<li><a href="/">Home</a></li>
<li><a href="/pageberita">Berita</a></li>
<li><a href="/login">Login</a></li>
</ul>

</nav>

@yield('content')

</body>
</html>