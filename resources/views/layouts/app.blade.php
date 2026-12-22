<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Konsultasi Laboratorium</title>
</head>
<body>
    <h1>Konsultasi Laboratorium</h1>

    @auth
        <p>Login: {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Logout</button>
        </form>
    @endauth

    <p>{{ session('sukses') }}</p>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @yield('isi')
</body>
</html>