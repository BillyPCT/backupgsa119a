<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>@yield('title')</title>

<link rel="stylesheet" href="{{ asset('css/dash.css') }}">
<link rel="stylesheet" href="{{ asset('css/buatberita.css') }}">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

@include('components.sidebar')

<div class="main">

<!-- @include('components.navbar') -->

<div class="content">
@yield('content')
</div>

</div>

<script src="{{ asset('js/dashboard.js') }}"></script>

</body>
</html>