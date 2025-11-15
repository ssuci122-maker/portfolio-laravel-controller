<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Layout CSS -->
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    <!-- Welcome CSS -->
    @if (Request::is('welcome'))
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    @endif

    <!-- Portfolio CSS -->
    @if (Request::is('portfolio'))
        <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    @endif

    <!-- Hobby CSS -->
    @if (Request::is('hobby'))
        <link rel="stylesheet" href="{{ asset('css/hobby.css') }}">
    @endif

    <!-- Journey CSS -->
    @if (Request::is('journey'))
        <link rel="stylesheet" href="{{ asset('css/journey.css') }}">
    @endif
</head>

<body class="@yield('body-class')">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
