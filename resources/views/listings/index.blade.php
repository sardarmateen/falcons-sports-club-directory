<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Falcons Sports Club Directory</title>
    <style>
        :root {
            --bg: #f4f6fb;
            --card: #ffffff;
            --text: #1b2333;
            --muted: #5d6880;
            --brand: #1f4fd8;
            --border: #e2e7f1;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        header {
            background: var(--brand);
            color: #fff;
            padding: 28px 16px;
        }
        .wrap { max-width: 900px; margin: 0 auto; padding: 0 16px; }
        header h1 { margin: 0 0 4px; font-size: 1.6rem; }
        header p { margin: 0; opacity: .9; }
        main { padding: 24px 0 48px; }
        .notice {
            background: #fff8e1;
            border: 1px solid #f0dfa0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .9rem;
            margin-bottom: 20px;
        }
        .grid { display: grid; gap: 14px; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .grid { grid-template-columns: 1fr 1fr; } }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px;
        }
        .card h2 { margin: 0 0 6px; font-size: 1.05rem; }
        .badge {
            display: inline-block;
            background: #e8eefc;
            color: var(--brand);
            font-size: .75rem;
            font-weight: 600;
            padding: 2px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .card p { margin: 0; color: var(--muted); font-size: .92rem; }
        .loc { margin-top: 8px; font-size: .8rem; color: var(--muted); }
        .empty { text-align: center; color: var(--muted); padding: 40px 0; }
        footer { text-align: center; color: var(--muted); font-size: .8rem; padding-bottom: 24px; }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <h1>Falcons Sports Club Directory</h1>
            <p>Teams, coaches and facilities at a glance.</p>
        </div>
    </header>

    <main class="wrap">
        <div class="notice">All listings shown here are generated sample data, not real people or places.</div>

        @if ($listings->isEmpty())
            <p class="empty">No listings yet. Run <code>php artisan db:seed</code>.</p>
        @else
            <div class="grid">
                @foreach ($listings as $listing)
                    <article class="card">
                        <span class="badge">{{ $listing->category->name }}</span>
                        <h2>{{ $listing->name }}</h2>
                        <p>{{ $listing->short_description }}</p>
                        @if ($listing->location)
                            <div class="loc">{{ $listing->location }}</div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </main>

    <footer>{{ $listings->count() }} listings &middot; Sample data</footer>
</body>
</html>
