<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KiteLay</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">🪁 KiteLay</div>
    <nav>
        <a href="/">Beranda</a>
        <a href="/pendaftaran">Pendaftaran</a>
        <a href="/detail_event">Detail Event</a>
        <a href="/dokumentasi">Dokumentasi</a>
    </nav>
</header>

@yield('hero')

<main>
    @yield('content')
</main>

<footer class="footer">
    <p>© 2026 KiteLay • Festival Layang-Layang</p>
</footer>

</body>
</html>