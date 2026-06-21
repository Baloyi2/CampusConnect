<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CampusConnect') }}</title>
    <style>
        :root { --ink:#172033; --muted:#64748b; --line:#d9e2ec; --paper:#fff; --soft:#f5f7fb; --brand:#0f766e; --danger:#b91c1c; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:Arial, Helvetica, sans-serif; color:var(--ink); background:var(--soft); }
        a { color:inherit; text-decoration:none; }
        .shell { min-height:100vh; display:grid; grid-template-columns:280px 1fr; }
        .sidebar { background:#10243f; color:#eaf2ff; padding:24px 18px; position:sticky; top:0; height:100vh; overflow:auto; }
        .brand { font-size:25px; font-weight:800; margin-bottom:4px; }
        .tagline { color:#a9bad1; font-size:13px; margin-bottom:22px; line-height:1.5; }
        .nav { display:grid; gap:6px; }
        .nav a { display:flex; justify-content:space-between; gap:10px; align-items:center; padding:10px 11px; border-radius:8px; color:#d9e7f7; font-size:14px; }
        .nav a:hover, .nav a.active { background:rgba(255,255,255,.11); }
        .nav-section { color:#7f95b3; font-size:12px; font-weight:800; letter-spacing:.08em; margin:18px 10px 8px; text-transform:uppercase; }
        .count { color:#a9bad1; font-size:12px; }
        .main { padding:28px; min-width:0; }
        .topbar { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:22px; }
        h1 { font-size:31px; margin:0 0 6px; letter-spacing:0; }
        .subtitle { color:var(--muted); margin:0; line-height:1.5; }
        .button { border:0; background:var(--brand); color:#fff; border-radius:8px; padding:11px 15px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; min-height:42px; }
        .button.secondary { background:#334155; }
        .filters { display:grid; grid-template-columns:1fr 190px 140px; gap:10px; margin-bottom:22px; }
        input, select, textarea { width:100%; border:1px solid var(--line); background:#fff; border-radius:8px; padding:11px 12px; color:var(--ink); font:inherit; }
        textarea { min-height:130px; resize:vertical; }
        label { display:grid; gap:7px; font-weight:700; font-size:13px; color:#334155; }
        .grid { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:14px; }
        .card { background:var(--paper); border:1px solid var(--line); border-radius:8px; padding:16px; display:grid; gap:12px; min-width:0; }
        .card h2 { font-size:18px; margin:0; line-height:1.35; overflow-wrap:anywhere; }
        .meta { display:flex; flex-wrap:wrap; gap:8px; color:var(--muted); font-size:13px; }
        .pill { display:inline-flex; align-items:center; min-height:26px; border-radius:999px; background:#eef2f7; padding:4px 9px; color:#334155; font-size:12px; font-weight:700; }
        .description { color:#475569; line-height:1.55; margin:0; }
        .flash { background:#dcfce7; color:#14532d; padding:12px 14px; border-radius:8px; margin-bottom:16px; }
        .form-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:15px; }
        .span-2 { grid-column:span 2; }
        .errors { background:#fef2f2; color:#7f1d1d; padding:12px 14px; border-radius:8px; margin-bottom:16px; }
        .detail { max-width:980px; }
        .kv { display:grid; grid-template-columns:170px 1fr; gap:10px; padding:10px 0; border-bottom:1px solid var(--line); }
        .kv strong { color:#334155; }
        .pagination { margin-top:18px; }
        @media (max-width:980px) { .shell { grid-template-columns:1fr; } .sidebar { position:static; height:auto; } .grid { grid-template-columns:repeat(2, minmax(0, 1fr)); } .filters { grid-template-columns:1fr; } }
        @media (max-width:640px) { .main { padding:18px; } .topbar { align-items:stretch; flex-direction:column; } .grid, .form-grid { grid-template-columns:1fr; } .span-2 { grid-column:span 1; } .kv { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <a href="{{ route('portal.index') }}">
                <div class="brand">CampusConnect</div>
                <div class="tagline">Smart student community portal for campus services, safety, learning, and student life.</div>
            </a>
            <nav class="nav" aria-label="CampusConnect modules">
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                    <span>System Users</span>
                    <span class="count">roles</span>
                </a>
                <div class="nav-section">Modules</div>
                @foreach ($modules ?? [] as $key => $module)
                    <a href="{{ route('portal.index', ['module' => $key]) }}" class="{{ ($selectedModule ?? '') === $key ? 'active' : '' }}">
                        <span>{{ $module['name'] }}</span>
                        <span class="count">{{ $stats[$key] ?? '' }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>
        <main class="main">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
