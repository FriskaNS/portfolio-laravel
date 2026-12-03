<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio Fransiska Nada S. (125103074)')</title>
    @vite(['resources/css/portfolio.css', 'resources/js/app.js'])
</head>
<body>

    <header class="header">
        <nav class="navbar">
            <a href="{{ route('home') }}#about" class="logo">Fransiska Nada S.</a>

            <div class="nav-menu">
                <a href="{{ route('home') }}#about">About Me</a>
                <a href="{{ route('home') }}#skills">Skills</a>
                <a href="{{ route('home') }}#education">Education</a>
                <a href="{{ route('projects.index') }}">Projects</a>
                <a href="{{ route('home') }}#contact">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Fransiska Nada S. Portfolio</p>
    </footer>

</body>
</html>