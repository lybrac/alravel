<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .logout-btn { background: red; color: white; padding: 5px 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong>{{ auth()->user()->name ?? 'User' }}</strong>!</p>
    <p>Email: {{ auth()->user()->email ?? '-' }}</p>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
    @section('content')
    <h1>{{ __('messages.welcome') }}</h1>
    <p>Halaman ini adalah dashboard.</p>

    <div>
        <p>Ganti Bahasa:</p>
        <a href="{{ route('lang.switch', 'en') }}">English</a> |
        <a href="{{ route('lang.switch', 'id') }}">Indonesia</a>
    </div>
@endsection
</body>
</html>