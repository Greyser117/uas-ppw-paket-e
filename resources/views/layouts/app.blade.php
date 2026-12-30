<!DOCTYPE html>
<html>
<head>
    <title>Katalog Dataset Penelitian</title>
</head>
<body>
    <h1>@yield('title', 'Katalog Dataset Penelitian')</h1>

    @auth
        <p>Masuk sebagai {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    @endauth

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>