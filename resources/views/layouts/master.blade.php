<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','Halaman UTS')</title>
    {{-- bisa tambahkan link css di sini --}}
</head>
<body>

    {{-- HEADER --}}
    <header>
        <h1>UTS – Sistem Toko</h1>
<nav>
    <a href="{{ url('/') }}">Home</a> |
    <a href="{{ route('uts') }}">UTS</a> |
    <a href="{{ route('uts.web') }}">Menu UTS Pemrograman Web</a> |
    <a href="{{ route('uts.database') }}">Menu UTS Database</a>
</nav>

        <hr>
    </header>

    {{-- BODY / CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} Sistem Toko – Semua Hak Cipta</p>
    </footer>

</body>
</html>