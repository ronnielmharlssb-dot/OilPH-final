<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $station->name }} - OilPH</title>
    <style>
        :root { --ink:#111827; --muted:#667085; --line:#dbe5ef; --green:#16a34a; --green-dark:#12823c; --bg:#eef4f7; --radius:8px; }
        * { box-sizing:border-box; } body { margin:0; font-family:Inter, ui-sans-serif, system-ui, "Segoe UI", Arial, sans-serif; background:var(--bg); color:var(--ink); }
        .topbar { min-height:52px; display:flex; align-items:center; justify-content:space-between; gap:18px; padding:0 18px; background:rgba(255,255,255,.94); border-bottom:1px solid var(--line); position:sticky; top:0; z-index:20; }
        .brand { display:flex; align-items:center; gap:8px; font-weight:900; color:#064e3b; text-decoration:none; }
        .brand-mark { width:22px; height:22px; border-radius:6px; display:grid; place-items:center; background:linear-gradient(135deg,#16a34a,#0f766e); color:white; font-size:.72rem; }
        .nav { display:flex; align-items:center; gap:22px; color:#344054; font-weight:800; font-size:.78rem; }
        .nav .active { color:var(--green); }
        .user { display:flex; align-items:center; gap:10px; }
        .avatar { width:28px; height:28px; border-radius:50%; display:grid; place-items:center; background:#dcfce7; color:#166534; font-weight:900; }
        .shell { max-width:1240px; margin:auto; padding:18px; }
        .top { display:flex; justify-content:space-between; gap:12px; align-items:center; margin-bottom:18px; }
        a,.btn { color:inherit; text-decoration:none; } .btn,button { border:0; border-radius:var(--radius); background:var(--green); color:#fff; padding:10px 13px; font-weight:900; cursor:pointer; transition:.2s; } .btn.light { color:#344054; background:#fff; border:1px solid var(--line); }
        .btn:hover,button:hover { transform:translateY(-2px); box-shadow:0 12px 24px rgba(22,163,74,.24); background:var(--green-dark); }
        .btn.light:hover { background:#fff; color:var(--green); }
        .hero,.panel { background:#fff; border:1px solid var(--line); border-radius:var(--radius); box-shadow:0 12px 30px rgba(16,24,40,.06); padding:18px; animation:rise .45s ease both; }
        .hero { display:grid; grid-template-columns:1fr 300px; gap:18px; background:#fff; }
        h1 { font-size:clamp(2rem,4vw,3.6rem); margin:0 0 8px; letter-spacing:0; }
        .muted { color:var(--muted); line-height:1.6; } .grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px; }
        .price-stack { display:grid; gap:10px; } .price { padding:14px; border-radius:var(--radius); background:#f8fafc; border:1px solid #e8eef5; display:flex; justify-content:space-between; }
        .chart { margin-top:18px; height:230px; display:flex; align-items:end; gap:10px; padding:16px; border-radius:var(--radius); background:#f8fafc; border:1px solid #e8eef5; }
        .bar { flex:1; min-height:18px; border-radius:var(--radius) var(--radius) 0 0; background:linear-gradient(180deg,var(--green),#58c7a9); animation:grow .8s ease both; position:relative; }
        .bar span { position:absolute; bottom:100%; left:50%; transform:translateX(-50%); font-size:.72rem; color:var(--muted); margin-bottom:6px; }
        form { display:grid; gap:12px; } label { display:grid; gap:6px; font-weight:900; color:var(--muted); font-size:.8rem; text-transform:uppercase; }
        input,select,textarea { border:1px solid var(--line); border-radius:var(--radius); padding:12px 13px; font:inherit; outline:none; width:100%; }
        input:focus,select:focus,textarea:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(22,163,74,.12); }
        .star-rating { display:flex; flex-direction:row-reverse; justify-content:flex-end; gap:3px; }
        .star-rating input { position:absolute; opacity:0; pointer-events:none; }
        .star-rating label { display:inline-block; color:#cbd5e1; cursor:pointer; font-size:1.5rem; line-height:1; padding:0 2px; }
        .star-rating label:hover,.star-rating label:hover ~ label,.star-rating input:checked ~ label { color:#f59e0b; }
        .report { border-top:1px solid var(--line); padding:14px 0; }
        .status { padding:12px 14px; border-radius:var(--radius); background:#ecfdf3; color:#027a48; margin-bottom:14px; }
        @keyframes rise { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:none; } }
        @keyframes grow { from { height:0; } }
        @media (max-width:860px) { .topbar { align-items:flex-start; flex-direction:column; padding:12px 16px; } .user { width:100%; justify-content:space-between; } .hero,.grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">O</span> OilPH</a>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">Home</a>
            <a class="active" href="#">Station</a>
            @if (auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}">Admin</a> @endif
        </nav>
        <div class="user">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <strong>{{ auth()->user()->name }}</strong>
            <form method="post" action="{{ route('logout') }}">@csrf <button type="submit">Logout</button></form>
        </div>
    </header>
    <main class="shell">
        <div class="top">
            <a class="btn light" href="{{ route('dashboard') }}">Back to Dashboard</a>
            <a class="btn" href="https://www.google.com/maps/dir/?api=1&destination={{ $station->latitude }},{{ $station->longitude }}" target="_blank" rel="noreferrer">Open Directions</a>
        </div>
        @if (session('status')) <div class="status">{{ session('status') }}</div> @endif
        <section class="hero">
            <div>
                <h1>{{ $station->name }}</h1>
                <p class="muted">{{ $station->address }} &bull; {{ $station->brand }} &bull; Verified {{ optional($station->verified_at)->diffForHumans() ?? 'pending admin verification' }}</p>
                <div class="grid">
                    <div>
                        <h2>Price Movement</h2>
                        @php
                            $regular = $station->priceHistories->where('fuel_type', 'regular')->sortBy('recorded_at')->values();
                            $max = max(1, (float) ($regular->max('price') ?? 1));
                        @endphp
                        <div class="chart">
                            @foreach ($regular as $point)
                                <div class="bar" style="height:{{ max(10, ((float) $point->price / $max) * 180) }}px; animation-delay:{{ $loop->index * 80 }}ms"><span>{{ number_format((float) $point->price, 2) }}</span></div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <h2>Amenities</h2>
                        <p class="muted">{{ implode(', ', $station->amenities ?? []) ?: 'No amenities listed yet.' }}</p>
                    </div>
                </div>
            </div>
            <aside class="price-stack">
                <div class="price"><strong>Regular</strong><span>{{ filled($station->regular_price) ? 'PHP '.number_format((float) $station->regular_price, 2) : 'Not offered' }}</span></div>
                <div class="price"><strong>Premium</strong><span>{{ filled($station->premium_price) ? 'PHP '.number_format((float) $station->premium_price, 2) : 'Not offered' }}</span></div>
                <div class="price"><strong>Diesel</strong><span>{{ filled($station->diesel_price) ? 'PHP '.number_format((float) $station->diesel_price, 2) : 'Not offered' }}</span></div>
            </aside>
        </section>

        <section class="grid">
            <div class="panel">
                <h2>Report Station Experience</h2>
                <form method="post" action="{{ route('reports.store', $station) }}">
                    @csrf
                    <label>Your name <input name="reporter_name" required></label>
                    <label>Regular <input name="regular_price" type="number" step="0.01" min="0"></label>
                    <label>Premium <input name="premium_price" type="number" step="0.01" min="0"></label>
                    <label>Diesel <input name="diesel_price" type="number" step="0.01" min="0"></label>
                    <label>Available Amenities
                        <select name="amenities[]" multiple size="6">
                            <option value="Restroom">Restroom</option>
                            <option value="Air pump">Air pump</option>
                            <option value="Convenience store">Convenience store</option>
                            <option value="Card payment">Card payment</option>
                            <option value="ATM">ATM</option>
                            <option value="Car wash">Car wash</option>
                        </select>
                    </label>
                    <label>Other Amenity <input name="other_amenity" placeholder="EV charger, water station, etc."></label>
                    <label>Service Rating
                        <span class="star-rating" aria-label="Service star rating">
                            @for ($rating = 5; $rating >= 1; $rating--)
                                <input id="station-service-{{ $rating }}" name="service_rating" type="radio" value="{{ $rating }}">
                                <label for="station-service-{{ $rating }}" title="{{ $rating }} star{{ $rating === 1 ? '' : 's' }}">&#9733;</label>
                            @endfor
                        </span>
                    </label>
                    <label>Queue Time <input name="queue_time_minutes" type="number" min="0" max="180" placeholder="Minutes waited"></label>
                    <label>Comment <textarea name="comment" rows="3"></textarea></label>
                    <button>Send Station Report</button>
                </form>
            </div>
            <div class="panel">
                <h2>Recent Reports</h2>
                @forelse ($station->priceReports as $report)
                    <div class="report">
                        <strong>{{ $report->reporter_name }}</strong>
                        <p class="muted">Regular {{ $report->regular_price ?? 'N/A' }} &bull; Premium {{ $report->premium_price ?? 'N/A' }} &bull; Diesel {{ $report->diesel_price ?? 'N/A' }}</p>
                        <p class="muted">Service {{ $report->serviceLabel() }} &bull; Queue {{ $report->queue_time_minutes !== null ? $report->queue_time_minutes.' min' : 'N/A' }}</p>
                        @if ($report->amenities) <p class="muted">Amenities: {{ implode(', ', $report->amenities) }}</p> @endif
                        @if ($report->comment) <p>{{ $report->comment }}</p> @endif
                    </div>
                @empty
                    <p class="muted">No user price reports yet.</p>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
