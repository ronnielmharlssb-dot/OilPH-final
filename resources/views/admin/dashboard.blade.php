<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OilPH Admin</title>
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
        .top { display:flex; justify-content:space-between; gap:14px; align-items:center; margin-bottom:14px; }
        h1 { font-size:clamp(1.65rem,3vw,2.5rem); margin:0; letter-spacing:0; }
        .btn,button,a.button { border:0; border-radius:var(--radius); background:var(--green); color:white; padding:10px 13px; font-weight:900; text-decoration:none; cursor:pointer; transition:.2s; } .light { background:white; color:#344054; border:1px solid var(--line); }
        .btn:hover,button:hover,a.button:hover { transform:translateY(-2px); box-shadow:0 12px 24px rgba(22,163,74,.24); background:var(--green-dark); }
        .light:hover { background:#fff; color:var(--green); }
        .hero,.station { background:#fff; border:1px solid var(--line); border-radius:var(--radius); box-shadow:0 12px 30px rgba(16,24,40,.06); padding:18px; animation:rise .45s ease both; }
        .hero { display:grid; grid-template-columns:auto minmax(0,1fr); gap:18px; align-items:end; margin-bottom:14px; background:#fff; padding:14px; }
        .hero h2 { margin:0 0 6px; font-size:1.05rem; }
        .locator { display:grid; grid-template-columns:1fr 1fr 1.15fr auto auto; gap:10px; align-items:end; } label { display:grid; gap:6px; color:var(--muted); font-size:.78rem; font-weight:900; text-transform:uppercase; }
        input { border:1px solid var(--line); border-radius:var(--radius); padding:10px 12px; font:inherit; width:100%; } input:focus { outline:none; border-color:var(--green); box-shadow:0 0 0 3px rgba(22,163,74,.12); }
        .radius-line { color:var(--muted); font-weight:900; font-size:.78rem; text-transform:uppercase; margin:0 0 10px; }
        .list { display:grid; gap:14px; } .station { display:grid; grid-template-columns:0.85fr 1.55fr; gap:18px; }
        .prices { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; } .reports { margin-top:10px; color:var(--muted); font-size:.9rem; }
        .details { display:grid; grid-template-columns:repeat(2,1fr); gap:8px; margin-bottom:10px; }
        .wide { grid-column:1 / -1; }
        .check { display:flex; align-items:center; gap:8px; color:var(--muted); font-size:.78rem; font-weight:900; text-transform:uppercase; margin-top:10px; }
        .check input { width:auto; }
        .status { padding:12px 14px; border-radius:var(--radius); background:#ecfdf3; color:#027a48; margin-bottom:14px; }
        .tools { display:grid; grid-template-columns:minmax(220px,1fr) auto; gap:12px; align-items:end; margin:0 0 14px; }
        .tools input { background:#fff; }
        .count { color:var(--muted); font-weight:900; font-size:.82rem; text-transform:uppercase; white-space:nowrap; padding-bottom:11px; }
        .empty { background:#fff; border:1px solid var(--line); border-radius:var(--radius); padding:18px; color:var(--muted); font-size:1rem; }
        .station[hidden], .empty[hidden] { display:none !important; }
        @keyframes rise { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:none; } }
        @media (max-width:920px) { .topbar { align-items:flex-start; flex-direction:column; padding:12px 16px; } .user { width:100%; justify-content:space-between; } .top { align-items:flex-start; flex-direction:column; } .hero,.locator,.station,.tools { grid-template-columns:1fr; } .prices { grid-template-columns:1fr; } .count { padding-bottom:0; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">O</span> OilPH</a>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">Home</a>
            <a class="active" href="{{ route('admin.dashboard') }}">Admin</a>
        </nav>
        <div class="user">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <strong>{{ auth()->user()->name }}</strong>
            <form method="post" action="{{ route('logout') }}">@csrf <button type="submit">Logout</button></form>
        </div>
    </header>
    <main class="shell">
        <div class="top">
            <div>
                <h1>Admin Price Console</h1>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="button light" href="{{ route('dashboard', array_filter(['lat' => $lat, 'lng' => $lng, 'radius' => min($radius, 25)])) }}">User Dashboard</a>
            </div>
        </div>
        @if (session('status')) <div class="status">{{ session('status') }}</div> @endif
        <section class="hero">
            <div>
                <h2>Remote Admin Location</h2>
            </div>
            <form class="locator" method="get" action="{{ route('admin.stations.index') }}">
                <label>Latitude <input id="admin-lat" name="lat" value="{{ $lat }}"></label>
                <label>Longitude <input id="admin-lng" name="lng" value="{{ $lng }}"></label>
                <label>Search Radius <strong><span id="admin-radius-label">{{ $radius }}</span> km</strong><input id="admin-radius" name="radius" type="range" min="1" max="50" value="{{ $radius }}"></label>
                <button type="button" id="use-location">Use my location</button>
                <button>Apply Location</button>
            </form>
        </section>
        @if ($lat !== null && $lng !== null)
            <p class="radius-line">Showing stations within {{ $radius }} km of {{ number_format($lat, 6) }}, {{ number_format($lng, 6) }}</p>
        @endif
        <section class="tools" aria-label="Admin station tools">
            <label>Search Stations <input id="station-search" type="search" placeholder="Name, brand, city, address, distance"></label>
            <div class="count" id="station-count">{{ $stations->count() }} station{{ $stations->count() === 1 ? '' : 's' }}</div>
        </section>
        <section class="list">
            <div class="empty" id="search-empty" hidden>No stations match your search.</div>
            @forelse ($stations as $station)
                <article class="station" data-station-card data-search="{{ strtolower($station->name.' '.$station->brand.' '.$station->city.' '.$station->address.' '.($station->distance_km ?? '').' km') }}" style="animation-delay:{{ $loop->index * 70 }}ms">
                    <div>
                        <h2 style="margin:0 0 6px;">{{ $station->name }}</h2>
                        <p style="color:var(--muted);">{{ $station->brand }} &bull; {{ $station->address }}</p>
                        @isset($station->distance_km)
                            <p style="color:var(--green);font-weight:900;">{{ $station->distance_km }} km from selected location</p>
                        @endisset
                        <div class="reports">
                            <strong>Latest user reports</strong>
                            @forelse ($station->priceReports->take(2) as $report)
                                <div>
                                    {{ $report->reporter_name }}:
                                    R {{ $report->regular_price ?? 'N/A' }},
                                    P {{ $report->premium_price ?? 'N/A' }},
                                    D {{ $report->diesel_price ?? 'N/A' }},
                                    Service {{ $report->serviceLabel() }},
                                    Queue {{ $report->queue_time_minutes !== null ? $report->queue_time_minutes.' min' : 'N/A' }}
                                    @if ($report->amenities)
                                        <br>Amenities: {{ implode(', ', $report->amenities) }}
                                    @endif
                                </div>
                            @empty
                                <div>No reports yet.</div>
                            @endforelse
                        </div>
                    </div>
                    <form method="post" action="{{ route('admin.stations.update', $station) }}">
                        @csrf @method('PATCH')
                        <div class="details">
                            <label>Name <input name="name" value="{{ $station->name }}" required></label>
                            <label>Brand <input name="brand" value="{{ $station->brand }}" required></label>
                            <label>City <input name="city" value="{{ $station->city }}" required></label>
                            <label>Rating <input name="rating" type="number" step="0.1" min="0" max="5" value="{{ $station->rating }}" required></label>
                            <label class="wide">Address <input name="address" value="{{ $station->address }}" required></label>
                            <label>Latitude <input name="latitude" type="number" step="0.000001" value="{{ $station->latitude }}" required></label>
                            <label>Longitude <input name="longitude" type="number" step="0.000001" value="{{ $station->longitude }}" required></label>
                        </div>
                        <div class="prices">
                            <label>Regular <input name="regular_price" type="number" step="0.01" min="0" value="{{ $station->regular_price }}"></label>
                            <label>Premium <input name="premium_price" type="number" step="0.01" min="0" value="{{ $station->premium_price }}" placeholder="Not offered"></label>
                            <label>Diesel <input name="diesel_price" type="number" step="0.01" min="0" value="{{ $station->diesel_price }}" placeholder="Not offered"></label>
                        </div>
                        <label style="margin-top:10px;">Amenities <input name="amenities" value="{{ implode(', ', $station->amenities ?? []) }}"></label>
                        <label class="check"><input name="open_24_hours" type="checkbox" value="1" @checked($station->open_24_hours)> Open 24 hours</label>
                        <button style="margin-top:10px;">Save Station</button>
                    </form>
                </article>
            @empty
                <div class="empty">No monitored stations are within this admin search radius yet. Go to the user dashboard, scan nearby stations, then return here with the same location.</div>
            @endforelse
        </section>
    </main>
    <script>
        document.getElementById('use-location')?.addEventListener('click', () => {
            if (!navigator.geolocation) return alert('Geolocation is not supported.');
            navigator.geolocation.getCurrentPosition((position) => {
                document.getElementById('admin-lat').value = position.coords.latitude.toFixed(6);
                document.getElementById('admin-lng').value = position.coords.longitude.toFixed(6);
            }, () => alert('Location permission was denied.'));
        });
        const adminRadius = document.getElementById('admin-radius');
        const adminLocationForm = document.querySelector('.locator');

        adminRadius?.addEventListener('input', (event) => {
            document.getElementById('admin-radius-label').textContent = event.target.value;
        });
        adminRadius?.addEventListener('change', () => {
            adminLocationForm?.requestSubmit();
        });
        const stationSearch = document.getElementById('station-search');
        const stationCount = document.getElementById('station-count');
        const searchEmpty = document.getElementById('search-empty');
        const stationCards = Array.from(document.querySelectorAll('[data-station-card]'));

        stationSearch?.addEventListener('input', () => {
            const query = stationSearch.value.trim().toLowerCase();
            let visible = 0;

            stationCards.forEach((card) => {
                const matches = !query || card.dataset.search.includes(query);
                card.hidden = !matches;
                if (matches) visible++;
            });

            if (searchEmpty) {
                searchEmpty.hidden = visible > 0 || !query;
            }

            if (stationCount) {
                stationCount.textContent = `${visible} station${visible === 1 ? '' : 's'}`;
            }
        });
    </script>
</body>
</html>
