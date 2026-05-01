<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Compare Stations - OilPH</title>
    <style>
        :root { --green:#16a34a; --green-dark:#12823c; --ink:#111827; --muted:#667085; --line:#dbe5ef; --bg:#eef4f7; --card:#fff; --red:#ef4444; --amber:#f59e0b; --radius:8px; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; font-family:Inter, ui-sans-serif, system-ui, "Segoe UI", Arial, sans-serif; color:var(--ink); background:var(--bg); font-size:14px; }
        a { color:inherit; text-decoration:none; }
        button,input { font:inherit; }
        .topbar { min-height:52px; display:flex; align-items:center; justify-content:space-between; gap:18px; padding:0 18px; background:rgba(255,255,255,.94); border-bottom:1px solid var(--line); position:sticky; top:0; z-index:20; }
        .brand { display:flex; align-items:center; gap:8px; font-weight:900; font-size:1.05rem; color:#064e3b; }
        .brand-mark { width:22px; height:22px; border-radius:6px; display:grid; place-items:center; color:#fff; background:linear-gradient(135deg,#16a34a,#0f766e); font-size:.72rem; }
        .nav { display:flex; align-items:center; gap:22px; color:#344054; font-weight:800; font-size:.78rem; }
        .nav .active { color:var(--green); }
        .user { display:flex; align-items:center; gap:10px; }
        .avatar { width:28px; height:28px; border-radius:50%; display:grid; place-items:center; background:#dcfce7; color:#166534; font-weight:900; }
        .button { display:inline-flex; align-items:center; justify-content:center; min-height:38px; border:0; border-radius:var(--radius); background:var(--green); color:#fff; font-weight:900; padding:9px 13px; cursor:pointer; }
        .button.dark { background:#111827; }
        .button.light { background:#fff; color:#344054; border:1px solid var(--line); }
        .shell { max-width:1240px; margin:0 auto; padding:18px; }
        .head { display:flex; justify-content:space-between; gap:14px; align-items:end; margin-bottom:16px; }
        h1 { margin:0; font-size:clamp(1.8rem,3vw,2.7rem); }
        .muted { color:var(--muted); line-height:1.45; }
        .tools { display:grid; grid-template-columns:1fr 1fr auto auto; gap:10px; align-items:end; margin-bottom:14px; padding:14px; background:#fff; border:1px solid var(--line); border-radius:var(--radius); box-shadow:0 12px 30px rgba(16,24,40,.06); }
        label { display:grid; gap:6px; color:var(--muted); font-size:.76rem; font-weight:900; text-transform:uppercase; }
        input { width:100%; border:1px solid var(--line); border-radius:var(--radius); padding:10px 12px; outline:none; }
        input:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(22,163,74,.12); }
        .grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
        .station { display:grid; gap:12px; background:var(--card); border:1px solid var(--line); border-radius:var(--radius); padding:14px; box-shadow:0 12px 30px rgba(16,24,40,.06); animation:rise .42s ease both; }
        .station-head { display:flex; justify-content:space-between; gap:12px; }
        .station h2 { margin:0 0 4px; font-size:1.15rem; }
        .score { color:var(--green); font-weight:900; white-space:nowrap; }
        .prices { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; }
        .price { background:#f8fafc; border:1px solid #e8eef5; border-radius:var(--radius); padding:9px; }
        .price span { display:block; color:var(--muted); font-size:.72rem; font-weight:900; }
        .price strong { display:block; margin-top:4px; }
        .split { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .list { margin:0; padding-left:18px; color:var(--muted); line-height:1.45; }
        .list li { margin:5px 0; }
        .pros strong { color:var(--green); }
        .cons strong { color:#b42318; }
        .chips { display:flex; flex-wrap:wrap; gap:6px; }
        .chip { border:1px solid #e8eef5; border-radius:999px; padding:5px 8px; color:var(--muted); background:#f8fafc; font-size:.78rem; }
        .empty { background:#fff; border:1px solid var(--line); border-radius:var(--radius); padding:18px; color:var(--muted); }
        @keyframes rise { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:none; } }
        @media (max-width:980px) { .grid { grid-template-columns:1fr 1fr; } .tools { grid-template-columns:1fr 1fr; } }
        @media (max-width:680px) { .topbar { align-items:flex-start; flex-direction:column; padding:12px 16px; } .nav,.user { width:100%; justify-content:space-between; } .head { align-items:flex-start; flex-direction:column; } .grid,.tools,.split { grid-template-columns:1fr; } .prices { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">O</span> OilPH</a>
        <nav class="nav">
            <a href="{{ route('dashboard', ['lat' => $lat, 'lng' => $lng, 'radius' => $radius]) }}">Home</a>
            <a class="active" href="{{ route('compare', ['lat' => $lat, 'lng' => $lng, 'radius' => $radius]) }}">Compare</a>
            @if (auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}">Admin</a> @endif
        </nav>
        <div class="user">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <strong>{{ auth()->user()->name }}</strong>
            <form method="post" action="{{ route('logout') }}">@csrf <button class="button dark" type="submit">Logout</button></form>
        </div>
    </header>

    <main class="shell">
        <div class="head">
            <div>
                <h1>Station Comparison</h1>
                <div class="muted">Within {{ $radius }} km of {{ number_format($lat, 6) }}, {{ number_format($lng, 6) }}</div>
            </div>
            <a class="button light" href="{{ route('dashboard', ['lat' => $lat, 'lng' => $lng, 'radius' => $radius]) }}">Back to Map</a>
        </div>

        <form class="tools" method="get" action="{{ route('compare') }}">
            <label>Latitude <input name="lat" type="number" step="0.000001" value="{{ $lat }}"></label>
            <label>Longitude <input name="lng" type="number" step="0.000001" value="{{ $lng }}"></label>
            <label>Radius <input name="radius" type="number" min="1" max="25" value="{{ $radius }}"></label>
            <button class="button">Update</button>
        </form>

        @if ($comparisons->isEmpty())
            <div class="empty">No stations are available in this radius yet. Scan stations from the dashboard first.</div>
        @else
            <section class="grid">
                @foreach ($comparisons as $comparison)
                    @php($station = $comparison['station'])
                    <article class="station" style="animation-delay:{{ $loop->index * 60 }}ms">
                        <div class="station-head">
                            <div>
                                <h2>{{ $station->name }}</h2>
                                <div class="muted">{{ $station->brand }} &bull; {{ $station->distance_km }} km away</div>
                            </div>
                            <span class="score">{{ number_format($station->oilph_score, 0) }}</span>
                        </div>

                        <div class="prices">
                            <div class="price"><span>Regular</span><strong>{{ filled($station->regular_price) ? 'PHP '.number_format((float) $station->regular_price, 2) : 'N/A' }}</strong></div>
                            <div class="price"><span>Premium</span><strong>{{ filled($station->premium_price) ? 'PHP '.number_format((float) $station->premium_price, 2) : 'N/A' }}</strong></div>
                            <div class="price"><span>Diesel</span><strong>{{ filled($station->diesel_price) ? 'PHP '.number_format((float) $station->diesel_price, 2) : 'N/A' }}</strong></div>
                        </div>

                        <div class="muted">Rating {{ number_format((float) $station->rating, 1) }} &bull; Service {{ $station->service_summary }} &bull; {{ $station->queue_summary }}</div>

                        <div class="chips">
                            @forelse (collect($station->amenities ?? [])->merge($station->reported_amenities ?? [])->unique()->take(6) as $amenity)
                                <span class="chip">{{ $amenity }}</span>
                            @empty
                                <span class="chip">No amenities listed</span>
                            @endforelse
                        </div>

                        <div class="split">
                            <div class="pros">
                                <strong>Pros</strong>
                                <ul class="list">
                                    @foreach ($comparison['pros'] as $pro)
                                        <li>{{ $pro }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="cons">
                                <strong>Cons</strong>
                                <ul class="list">
                                    @foreach ($comparison['cons'] as $con)
                                        <li>{{ $con }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <a class="button" href="https://www.google.com/maps/dir/?api=1&destination={{ $station->latitude }},{{ $station->longitude }}" target="_blank" rel="noreferrer">Directions</a>
                    </article>
                @endforeach
            </section>
        @endif
    </main>
</body>
</html>
