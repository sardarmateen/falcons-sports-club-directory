<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Falcons Sports Club Directory')</title>
    <style>
        :root {
            --bg: #f4f6fb;
            --card: #ffffff;
            --text: #1b2333;
            --muted: #5d6880;
            --brand: #1f4fd8;
            --border: #e2e7f1;
            --star: #e0a100;
            --error: #b42318;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        a { color: var(--brand); }
        header { background: var(--brand); color: #fff; padding: 28px 16px; }
        header a { color: #fff; text-decoration: none; }
        .wrap { max-width: 900px; margin: 0 auto; padding: 0 16px; }
        header h1 { margin: 0 0 4px; font-size: 1.6rem; }
        header p { margin: 0; opacity: .9; }
        main { padding: 24px 0 48px; }
        .notice {
            background: #fff8e1; border: 1px solid #f0dfa0; border-radius: 8px;
            padding: 10px 14px; font-size: .9rem; margin-bottom: 20px;
        }
        .success {
            background: #e7f6ec; border: 1px solid #b7e0c3; border-radius: 8px;
            padding: 10px 14px; font-size: .9rem; margin-bottom: 20px;
        }
        .filters {
            display: grid; gap: 10px; grid-template-columns: 1fr;
            background: var(--card); border: 1px solid var(--border);
            border-radius: 10px; padding: 14px; margin-bottom: 16px;
        }
        @media (min-width: 640px) { .filters { grid-template-columns: 2fr 1.2fr 1.2fr auto; align-items: end; } }
        label { display: block; font-size: .8rem; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
        input[type=text], input[type=email], select, textarea {
            width: 100%; padding: 9px 10px; border: 1px solid var(--border);
            border-radius: 8px; font: inherit; background: #fff; color: var(--text);
        }
        textarea { min-height: 90px; resize: vertical; }
        .btn {
            display: inline-block; background: var(--brand); color: #fff; border: 0;
            border-radius: 8px; padding: 10px 16px; font: inherit; font-weight: 600;
            cursor: pointer; text-decoration: none;
        }
        .btn.secondary { background: #e8eefc; color: var(--brand); }
        .actions { display: flex; gap: 8px; }
        .results { color: var(--muted); font-size: .9rem; margin: 0 0 12px; }
        .grid { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .grid { grid-template-columns: 1fr 1fr; } }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 16px; }
        .card h2 { margin: 0 0 6px; font-size: 1.05rem; }
        .card h2 a { color: var(--text); text-decoration: none; }
        .card h2 a:hover { color: var(--brand); }
        .badge {
            display: inline-block; background: #e8eefc; color: var(--brand);
            font-size: .75rem; font-weight: 600; padding: 2px 10px;
            border-radius: 999px; margin-bottom: 8px;
        }
        .card p { margin: 0; color: var(--muted); font-size: .92rem; }
        .loc { margin-top: 8px; font-size: .8rem; color: var(--muted); }
        .rating { margin-top: 10px; font-size: .9rem; }
        .stars { color: var(--star); letter-spacing: 1px; }
        .muted { color: var(--muted); }
        .empty { text-align: center; color: var(--muted); padding: 40px 0; }
        .pager { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; font-size: .9rem; }
        .pager .disabled { color: #a3acbf; }
        .panel { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 18px; margin-bottom: 18px; }
        .review { border-top: 1px solid var(--border); padding: 12px 0; }
        .review:first-child { border-top: 0; }
        .field { margin-bottom: 12px; }
        .error { color: var(--error); font-size: .82rem; margin-top: 4px; }
        footer { text-align: center; color: var(--muted); font-size: .8rem; padding-bottom: 24px; }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <h1><a href="{{ route('listings.index') }}">Falcons Sports Club Directory</a></h1>
            <p>Teams, coaches and facilities at a glance.</p>
        </div>
    </header>

    <main class="wrap">
        <div class="notice">All listings and reviews shown here are generated sample data, not real people or places.</div>

        @if (session('status'))
            <div class="success">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>Falcons Sports Club &middot; Sample data</footer>
</body>
</html>
