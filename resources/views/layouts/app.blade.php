<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDo App</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f3f4f6; color: #1f2937; line-height: 1.5; }
        .container { max-width: 420px; margin: 80px auto; padding: 0 20px; }
        .card { background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        h1, h2 { margin-bottom: 20px; font-size: 1.5rem; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: 0.875rem; font-weight: 600; color: #374151; }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.95rem;
        }
        input:focus { outline: none; border-color: #2563eb; }
        button { width: 100%; padding: 10px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-size: 0.95rem; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .link { text-align: center; margin-top: 16px; font-size: 0.875rem; }
        .link a { color: #2563eb; text-decoration: none; }
        .link a:hover { text-decoration: underline; }
        .error { color: #dc2626; font-size: 0.85rem; margin-bottom: 12px; }
        .nav { display: flex; justify-content: space-between; align-items: center; padding: 16px 32px; background: #fff; border-bottom: 1px solid #e5e7eb; }
        .nav a { color: #2563eb; text-decoration: none; font-weight: 600; }
        .nav a:hover { text-decoration: underline; }
        .dashboard { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .dashboard .card { padding: 40px; text-align: center; }
    </style>
</head>
<body>
    <nav class="nav">
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #2563eb; font: inherit; cursor: pointer; font-weight: 600;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Înregistrare</a>
        @endauth
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
