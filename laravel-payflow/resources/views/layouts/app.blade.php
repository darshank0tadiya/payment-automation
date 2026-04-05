<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PayFlow')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --navy: #0f172a; --blue: #2563eb; --blue-light: #dbeafe;
            --green: #16a34a; --green-light: #dcfce7;
            --amber: #d97706; --amber-light: #fef3c7;
            --red: #dc2626; --red-light: #fee2e2;
            --purple: #7c3aed; --purple-light: #ede9fe;
            --bg: #f1f5f9; --surface: #fff; --border: #e2e8f0;
            --text: #1e293b; --muted: #64748b;
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; font-size: 14px; }

        /* Navbar */
        .navbar { background: var(--navy); padding: 0 24px; height: 60px; display: flex; align-items: center; justify-content: space-between; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; }
        .logo-icon { width: 34px; height: 34px; background: linear-gradient(135deg, #2563eb, #7c3aed); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: #fff; }
        .navbar-brand span { font-weight: 700; font-size: 18px; color: #fff; }

        /* Container */
        .container { max-width: 1100px; margin: 0 auto; padding: 32px 20px; }

        /* Cards */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }

        /* Buttons */
        .btn { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; transition: all 0.15s; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-success { background: var(--green); color: #fff; }
        .btn-success:hover { background: #15803d; }
        .btn-paypal { background: #ffc439; color: #003087; font-weight: 700; }
        .btn-paypal:hover { background: #f0b72d; }
        .btn-outline { background: #fff; color: var(--text); border: 1px solid var(--border); }
        .btn-outline:hover { background: var(--bg); }

        /* Badges */
        .badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; gap: 5px; }
        .badge-paid { background: var(--green-light); color: var(--green); }
        .badge-pending { background: var(--amber-light); color: var(--amber); }

        /* Forms */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-group input { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; font-family: inherit; outline: none; transition: border-color 0.15s; }
        .form-group input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px var(--blue-light); }

        /* Alert */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; margin-bottom: 20px; }
        .alert-error { background: var(--red-light); color: var(--red); }
        .alert-success { background: var(--green-light); color: var(--green); }

        @yield('styles')
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('products.index') }}" class="navbar-brand">
            <div class="logo-icon">PF</div>
            <span>PayFlow</span>
        </a>
    </nav>

    <div class="container">
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
