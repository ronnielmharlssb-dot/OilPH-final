<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OilPH Dashboard</title>
    <style>
        :root {
            --green: #16a34a;
            --green-dark: #12823c;
            --ink: #111827;
            --muted: #667085;
            --line: #dbe5ef;
            --soft: #f4f8fb;
            --card: #ffffff;
            --red: #ef4444;
            --amber: #f59e0b;
            --blue: #2563eb;
            --purple: #7c3aed;
            --radius: 8px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #eef4f7;
            font-size: 13px;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }

        .app {
            max-width: 1500px;
            min-height: 100vh;
            margin: 0 auto;
            display: grid;
            grid-template-rows: auto auto 1fr;
            background: #f7fafc;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 0 18px;
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(18px);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 900;
            font-size: 1.05rem;
            color: #064e3b;
        }

        .brand-mark {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, #16a34a, #0f766e);
            font-size: 0.72rem;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 22px;
            color: #344054;
            font-weight: 700;
            font-size: 0.78rem;
        }

        .nav a.active { color: var(--green); }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notifications {
            position: relative;
        }

        .notification-button {
            list-style: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            color: #344054;
            font-weight: 900;
            padding: 7px 10px;
            cursor: pointer;
        }

        .notification-button::-webkit-details-marker {
            display: none;
        }

        .notification-count {
            display: inline-grid;
            place-items: center;
            min-width: 20px;
            height: 20px;
            margin-left: 6px;
            border-radius: 999px;
            background: var(--red);
            color: #fff;
            font-size: 0.7rem;
        }

        .notification-panel {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 30;
            width: min(360px, calc(100vw - 28px));
            display: grid;
            gap: 8px;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            box-shadow: 0 18px 42px rgba(16, 24, 40, 0.16);
        }

        .notification-item {
            display: grid;
            gap: 3px;
            padding: 9px;
            border-radius: var(--radius);
            background: #f8fafc;
            border: 1px solid #e8eef5;
        }

        .notification-item strong {
            font-size: 0.82rem;
        }

        .status {
            margin: 14px 14px 0;
            padding: 12px 14px;
            border: 1px solid #bbf7d0;
            border-radius: var(--radius);
            background: #ecfdf3;
            color: #027a48;
            font-weight: 900;
        }

        .report-station-lock {
            display: grid;
            gap: 4px;
            padding: 10px 12px;
            border: 1px solid #e8eef5;
            border-radius: var(--radius);
            background: #f8fafc;
        }

        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dcfce7;
            color: #166534;
            font-weight: 900;
        }

        .layout {
            display: grid;
            grid-template-columns: 285px minmax(0, 1fr);
            gap: 14px;
            padding: 14px;
            min-height: 0;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: calc(100vh - 80px);
            min-height: 0;
            overflow: hidden;
            position: sticky;
            top: 66px;
        }

        .panel, .station-card, .map-shell, .floating-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: 0 12px 30px rgba(16, 24, 40, 0.06);
        }

        .panel {
            padding: 14px;
            animation: rise 420ms ease both;
        }

        .scan-panel {
            flex: 0 0 auto;
            padding: 12px;
        }

        .scan-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 10px;
        }

        .scan-form .wide {
            grid-column: 1 / -1;
        }

        .scan-form input,
        .scan-form select {
            padding: 7px 8px;
        }

        .scan-form .button {
            min-height: 34px;
            padding: 7px 10px;
        }

        .location-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #027a48;
            background: #ecfdf3;
            border-radius: var(--radius);
            padding: 9px 10px;
            font-weight: 800;
        }

        label {
            display: grid;
            gap: 6px;
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 800;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            color: var(--ink);
            padding: 9px 10px;
            outline: none;
            transition: 160ms ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
        }

        input[type="range"] {
            accent-color: var(--green);
            padding: 0;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            border: 0;
            border-radius: var(--radius);
            background: var(--green);
            color: #fff;
            font-weight: 900;
            padding: 9px 13px;
            cursor: pointer;
            transition: 180ms ease;
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(22, 163, 74, 0.24);
            background: var(--green-dark);
        }

        .button.dark { background: #111827; }
        .button.light { background: #fff; color: #344054; border: 1px solid var(--line); }
        .button.full { width: 100%; }

        .station-list {
            display: grid;
            align-content: start;
            gap: 10px;
            flex: 1 1 auto;
            min-height: 360px;
            max-height: calc(100vh - 430px);
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-color: #94a3b8 transparent;
            scrollbar-width: thin;
        }

        .station-list::-webkit-scrollbar {
            width: 8px;
        }

        .station-list::-webkit-scrollbar-thumb {
            background: #94a3b8;
        }

        .station-list::-webkit-scrollbar-track {
            background: transparent;
        }

        .station-card {
            padding: 12px;
            border-left: 4px solid var(--red);
            animation: pop 360ms ease both;
            transition: 180ms ease;
        }

        .station-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 34px rgba(16, 24, 40, 0.12);
        }

        .station-card.active {
            border-left-color: var(--green);
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.14), 0 16px 34px rgba(16, 24, 40, 0.12);
            transform: translateY(-3px);
        }

        .station-card:nth-child(2n) { border-left-color: var(--amber); }
        .station-card:nth-child(3n) { border-left-color: var(--blue); }

        .station-head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .station-head strong {
            display: block;
            font-size: 0.92rem;
        }

        .rating {
            color: var(--amber);
            font-weight: 900;
            white-space: nowrap;
        }

        .muted {
            color: var(--muted);
            line-height: 1.45;
        }

        .fuel-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            margin-top: 10px;
        }

        .fuel {
            background: #f8fafc;
            border: 1px solid #e8eef5;
            border-radius: var(--radius);
            padding: 7px;
        }

        .fuel span {
            display: block;
            color: var(--muted);
            font-size: 0.68rem;
            font-weight: 800;
        }

        .fuel strong {
            display: block;
            margin-top: 3px;
            font-size: 0.82rem;
        }

        .workspace {
            min-width: 0;
            display: grid;
            grid-template-rows: 520px auto;
            gap: 14px;
        }

        .map-shell {
            position: relative;
            overflow: hidden;
            min-height: 420px;
            animation: rise 420ms ease both 70ms;
        }

        .map-shell.hero-zoom {
            animation: heroZoom 520ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .map-fallback {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(22, 163, 74, 0.08) 1px, transparent 1px),
                linear-gradient(0deg, rgba(37, 99, 235, 0.08) 1px, transparent 1px),
                radial-gradient(circle at 24% 24%, #e0f2fe 0 10%, transparent 11%),
                radial-gradient(circle at 70% 32%, #dcfce7 0 14%, transparent 15%),
                radial-gradient(circle at 48% 75%, #fef3c7 0 11%, transparent 12%),
                #eef6f1;
            background-size: 46px 46px, 46px 46px, auto, auto, auto, auto;
        }

        #station-map {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .map-shell.maps-loaded .map-fallback,
        .map-shell.maps-loaded .marker,
        .map-shell.maps-loaded .marker-price {
            display: none;
        }

        .map-error {
            position: absolute;
            left: 18px;
            bottom: 18px;
            z-index: 8;
            max-width: 420px;
            display: none;
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #fed7aa;
            border-radius: var(--radius);
            padding: 12px 14px;
            box-shadow: 0 12px 30px rgba(16, 24, 40, 0.08);
            font-weight: 800;
        }

        .map-error.visible {
            display: block;
        }

        .marker {
            position: absolute;
            z-index: 2;
            width: 28px;
            height: 28px;
            border-radius: 50% 50% 50% 4px;
            transform: rotate(-45deg);
            background: var(--red);
            box-shadow: 0 8px 18px rgba(16, 24, 40, 0.22);
            animation: markerDrop 520ms ease both;
        }

        .marker::after {
            content: "";
            position: absolute;
            inset: 8px;
            border-radius: 50%;
            background: #fff;
        }

        .marker-price {
            position: absolute;
            z-index: 3;
            transform: translate(18px, -8px);
            background: #fff;
            padding: 7px 9px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: 0 8px 18px rgba(16, 24, 40, 0.12);
            font-weight: 900;
            font-size: 0.72rem;
            white-space: nowrap;
        }

        .zoom {
            position: absolute;
            right: 16px;
            bottom: 18px;
            z-index: 4;
            display: grid;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            overflow: hidden;
        }

        .zoom button {
            width: 34px;
            height: 34px;
            border: 0;
            background: #fff;
            font-weight: 900;
            cursor: pointer;
        }

        .compare {
            position: absolute;
            top: 18px;
            right: 388px;
            z-index: 5;
            width: 390px;
            padding: 14px;
            display: none;
        }

        .compare.visible {
            display: block;
        }

        .compare table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 0.74rem;
        }

        .compare th, .compare td {
            border-bottom: 1px solid #edf2f7;
            padding: 8px 6px;
            text-align: center;
        }

        .compare th:first-child, .compare td:first-child { text-align: left; color: var(--muted); }

        .detail {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 6;
            width: min(340px, calc(100% - 36px));
            padding: 14px;
            transform: translateX(110%);
            transition: 260ms ease;
        }

        .detail.visible {
            transform: translateX(0);
            animation: sheetIn 320ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .detail-brand {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .detail-title strong {
            display: block;
            line-height: 1.25;
        }

        .detail-title .muted {
            margin-top: 2px;
            font-size: 0.82rem;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            color: #fff;
            background: #ef4444;
            font-weight: 900;
        }

        .amenity-icons {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin: 12px 0;
        }

        .amenity-icons span {
            background: #f8fafc;
            border: 1px solid #e8eef5;
            border-radius: var(--radius);
            padding: 8px 9px;
            color: var(--muted);
            font-size: 0.72rem;
            font-weight: 800;
            text-align: center;
        }

        .detail-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin: 12px 0;
        }

        .detail-stat {
            display: grid;
            gap: 2px;
            padding: 9px;
            border: 1px solid #e8eef5;
            border-radius: var(--radius);
            background: #f8fafc;
        }

        .detail-stat span {
            color: var(--muted);
            font-size: 0.68rem;
            font-weight: 900;
        }

        .detail-stat strong {
            font-size: 0.86rem;
        }

        .bottom {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(320px, 0.8fr);
            gap: 14px;
        }

        .chart {
            height: 230px;
            padding: 16px;
        }

        .chart-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .chart-lines {
            height: 150px;
            position: relative;
            border-left: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            overflow: hidden;
        }

        .chart-line {
            position: absolute;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 99px;
            animation: draw 1s ease both;
            transform-origin: left center;
        }

        .chart-line.one { top: 44px; background: var(--green); transform: rotate(3deg); }
        .chart-line.two { top: 74px; background: var(--amber); transform: rotate(-2deg); animation-delay: 130ms; }
        .chart-line.three { top: 100px; background: var(--red); transform: rotate(4deg); animation-delay: 260ms; }

        .chart-grid {
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(0deg, transparent 0 29px, rgba(219, 229, 239, 0.8) 30px);
        }

        .chart-price-label {
            position: absolute;
            z-index: 2;
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: var(--radius);
            box-shadow: 0 8px 18px rgba(16, 24, 40, 0.08);
            padding: 5px 7px;
            color: var(--ink);
            font-size: 0.68rem;
            font-weight: 900;
            line-height: 1.35;
            white-space: nowrap;
            animation: pop 360ms ease both;
        }

        .chart-price-label small {
            display: block;
            color: var(--muted);
            font-size: 0.62rem;
            font-weight: 800;
        }

        .chart-price-label.old { left: 12px; top: 16px; }
        .chart-price-label.last { left: 42%; top: 52px; animation-delay: 120ms; }
        .chart-price-label.today { right: 12px; top: 86px; animation-delay: 240ms; }

        .chart-lines.seven-days .old {
            display: none;
        }

        .chart-lines.seven-days .last {
            left: 18px;
            top: 42px;
        }

        .chart-lines.seven-days .today {
            right: 18px;
            top: 72px;
        }

        .directions {
            padding: 16px;
        }

        .route-map {
            position: relative;
            height: 174px;
            margin-top: 10px;
            background:
                linear-gradient(135deg, transparent 45%, rgba(22, 163, 74, 0.22) 46% 54%, transparent 55%),
                radial-gradient(circle at 28% 74%, var(--green) 0 5px, transparent 6px),
                radial-gradient(circle at 76% 28%, var(--red) 0 6px, transparent 7px),
                #f3f7fb;
            border: 1px solid #e8eef5;
            border-radius: var(--radius);
            overflow: hidden;
        }

        #route-map-canvas {
            position: absolute;
            inset: 0;
        }

        .directions-actions {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            margin-top: 10px;
        }

        .directions.fullscreen {
            position: fixed;
            inset: 14px;
            z-index: 80;
            display: grid;
            grid-template-rows: auto auto minmax(0, 1fr) auto auto;
            background: #fff;
            animation: heroZoom 360ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .directions.fullscreen .route-map {
            height: auto;
            min-height: 360px;
        }

        #exit-fullscreen-directions {
            display: none;
        }

        .directions.fullscreen #exit-fullscreen-directions {
            display: inline-flex;
        }

        .hidden { display: none !important; }

        .report-modal {
            position: fixed;
            inset: 0;
            z-index: 90;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, 0.48);
        }

        .report-modal.visible {
            display: flex;
            animation: modalFade 180ms ease both;
        }

        .report-dialog {
            width: min(560px, 100%);
            max-height: min(720px, calc(100vh - 36px));
            overflow-y: auto;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
            padding: 18px;
        }

        .report-modal.visible .report-dialog {
            animation: modalPresent 280ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .report-dialog form {
            display: grid;
            gap: 10px;
        }

        .report-dialog-head {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .report-dialog-head h3 {
            margin: 0 0 4px;
        }

        .scan-status {
            margin: -2px 0 0;
            color: var(--muted);
            font-size: 0.86rem;
            line-height: 1.45;
            min-height: 0;
        }

        .scan-status.error {
            color: #b45309;
            font-weight: 800;
        }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 3px;
        }

        .star-rating input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .star-rating label {
            display: inline-block;
            color: #cbd5e1;
            cursor: pointer;
            font-size: 1.35rem;
            line-height: 1;
            padding: 0 2px;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #f59e0b;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pop {
            from { opacity: 0; transform: scale(0.98) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes markerDrop {
            from { opacity: 0; transform: translateY(-18px) rotate(-45deg) scale(0.88); }
            to { opacity: 1; transform: rotate(-45deg) scale(1); }
        }

        @keyframes draw {
            from { scale: 0 1; }
            to { scale: 1 1; }
        }

        @keyframes modalFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes modalPresent {
            from { opacity: 0; transform: translateY(18px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes sheetIn {
            from { opacity: 0; transform: translateX(22px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes heroZoom {
            from { transform: scale(0.985); filter: saturate(0.92); }
            to { transform: scale(1); filter: saturate(1); }
        }

        @media (max-width: 1150px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar {
                grid-template-columns: repeat(2, 1fr);
                max-height: none;
                overflow: visible;
                position: static;
                display: grid;
            }
            .station-list {
                min-height: 360px;
                max-height: 520px;
            }
        }

        @media (max-width: 820px) {
            .app { grid-template-rows: auto 1fr; }
            .topbar { align-items: flex-start; flex-direction: column; gap: 12px; padding: 12px 16px; }
            .nav { width: 100%; justify-content: space-between; gap: 12px; }
            .notifications { width: 100%; }
            .notification-button { width: 100%; }
            .notification-panel { left: 0; right: auto; }
            .user { width: 100%; justify-content: space-between; }
            .sidebar, .bottom { grid-template-columns: 1fr; }
            .station-list { min-height: 360px; max-height: 520px; }
            .scan-form { grid-template-columns: 1fr; }
            .workspace { grid-template-rows: 520px auto; }
            .compare { display: none; }
            .detail { top: 12px; right: 12px; width: calc(100% - 24px); }
            .chart { height: auto; min-height: 250px; }
            .chart-lines { height: 170px; }
        }

        @media (max-width: 1280px) {
            .compare {
                left: 18px;
                right: auto;
                width: min(390px, calc(100% - 392px));
            }
        }

        @media (max-width: 1040px) {
            .compare {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $stationPayload = $stations->map(fn ($station) => [
            'id' => $station->id,
            'name' => $station->name,
            'brand' => $station->brand,
            'city' => $station->city,
            'address' => $station->address,
            'lat' => (float) $station->latitude,
            'lng' => (float) $station->longitude,
            'distance' => number_format($station->distance_km ?? 0, 2),
            'score' => number_format($station->oilph_score ?? 0, 0),
            'rating' => number_format((float) $station->rating, 1),
            'regular' => filled($station->regular_price) ? number_format((float) $station->regular_price, 2) : 'N/A',
            'premium' => filled($station->premium_price) ? number_format((float) $station->premium_price, 2) : 'N/A',
            'diesel' => filled($station->diesel_price) ? number_format((float) $station->diesel_price, 2) : 'N/A',
            'url' => route('stations.show', $station),
            'summary_url' => route('stations.summary', $station),
            'report_url' => route('reports.store', $station),
            'directions' => 'https://www.google.com/maps/dir/?api=1&destination='.$station->latitude.','.$station->longitude,
            'amenities' => collect($station->amenities ?? [])->merge($station->reported_amenities ?? [])->unique()->values()->all(),
            'service' => $station->service_summary ?? 'No reports',
            'queue' => $station->queue_summary ?? 'No queue reports',
            'history' => $station->priceHistories
                ->sortBy('recorded_at')
                ->groupBy('fuel_type')
                ->map(fn ($points) => $points->map(fn ($point) => [
                    'price' => (float) $point->price,
                    'label' => $point->recorded_at?->format('M j') ?? '',
                    'date' => $point->recorded_at?->toDateString() ?? '',
                ])->values())
                ->all(),
        ])->values();
        $topStations = $stations->take(3)->values();
    @endphp

    <div class="app">
        <header class="topbar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">O</span>
                OilPH <span style="position:absolute;left:-9999px;">OilPh Recommended Monitored Stations</span>
            </a>
            <nav class="nav">
                <a class="active" href="{{ route('dashboard') }}">Home</a>
                <a href="#map">Map</a>
                <a href="{{ route('compare', ['lat' => $lat, 'lng' => $lng, 'radius' => $radius]) }}">Compare</a>
                @if (auth()->user()->isAdmin()) <a href="{{ route('admin.dashboard') }}">Admin</a> @endif
            </nav>
            <details class="notifications">
                <summary class="notification-button">
                    Fuel Alerts
                    @if (count($priceAlerts))
                        <span class="notification-count">{{ count($priceAlerts) }}</span>
                    @endif
                </summary>
                <div class="notification-panel">
                    @forelse ($priceAlerts as $alert)
                        <div class="notification-item">
                            <strong>{{ $alert['station'] }} {{ $alert['fuel'] }} {{ $alert['direction'] }} by PHP {{ $alert['difference'] }}</strong>
                            <span class="muted">PHP {{ $alert['previous'] }} to PHP {{ $alert['current'] }}</span>
                        </div>
                    @empty
                        <div class="notification-item">
                            <strong>No significant fuel price changes.</strong>
                            <span class="muted">Alerts appear when a fuel price changes by PHP 2.00 or more.</span>
                        </div>
                    @endforelse
                </div>
            </details>
            <div class="user">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <strong>{{ auth()->user()->name }}</strong>
                <form method="post" action="{{ route('logout') }}">@csrf <button class="button dark" type="submit">Logout</button></form>
            </div>
        </header>
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <main class="layout">
            <aside class="sidebar">
                <section class="panel scan-panel">
                    <div class="location-pill">Quezon City, Philippines</div>
                    <form method="get" action="{{ route('dashboard') }}" id="scan-form" class="scan-form">
                        <label>Latitude <input id="lat" name="lat" type="number" step="0.000001" value="{{ $lat }}"></label>
                        <label>Longitude <input id="lng" name="lng" type="number" step="0.000001" value="{{ $lng }}"></label>
                        <label class="wide">Search Radius <strong><span id="radius-label">{{ $radius }}</span> km</strong><input id="radius" name="radius" type="range" min="1" max="25" value="{{ $radius }}"></label>
                        <select class="wide" name="sort" id="sort" aria-label="Sort">
                            <option value="best_match" @selected($sort === 'best_match')>Best Match</option>
                            <option value="lowest_regular_price" @selected($sort === 'lowest_regular_price')>Lowest Regular Price</option>
                            <option value="nearest_station" @selected($sort === 'nearest_station')>Nearest Station</option>
                        </select>
                        <button class="button full" type="button" id="locate">Use My Location</button>
                        <button class="button full" type="submit" id="scan-stations">Scan Stations</button>
                        <p class="scan-status wide" id="scan-status" aria-live="polite"></p>
                        <a class="button light full wide" href="{{ route('compare', ['lat' => $lat, 'lng' => $lng, 'radius' => $radius]) }}">Compare Stations</a>
                    </form>
                </section>

                <section class="station-list">
                    @forelse ($stations as $station)
                        <article class="station-card" data-sidebar-station-id="{{ $station->id }}" style="animation-delay: {{ $loop->index * 60 }}ms">
                            <div class="station-head">
                                <div>
                                    <strong>{{ $station->name }}</strong>
                                    <div class="muted">{{ $station->distance_km }} km away &bull; {{ $station->service_summary ?? 'No reports' }} &bull; {{ $station->queue_summary ?? 'No queue reports' }}</div>
                                </div>
                                <span class="rating">{{ number_format((float) $station->rating, 1) }}</span>
                            </div>
                            <div class="fuel-row">
                                <div class="fuel"><span>Regular</span><strong>{{ filled($station->regular_price) ? 'PHP '.number_format((float) $station->regular_price, 2) : 'N/A' }}</strong></div>
                                <div class="fuel"><span>Premium</span><strong>{{ filled($station->premium_price) ? 'PHP '.number_format((float) $station->premium_price, 2) : 'N/A' }}</strong></div>
                                <div class="fuel"><span>Diesel</span><strong>{{ filled($station->diesel_price) ? 'PHP '.number_format((float) $station->diesel_price, 2) : 'N/A' }}</strong></div>
                            </div>
                        </article>
                    @empty
                        <div class="panel muted">No monitored stations in this radius yet. Google Places scanning will try to import nearby stations.</div>
                    @endforelse
                </section>

            </aside>

            <section class="workspace">
                <div class="map-shell" id="map">
                    <div class="map-fallback"></div>
                    <div id="station-map"></div>
                    <div class="map-error" id="map-error">Google Maps could not load. Check the API key restrictions and enabled APIs.</div>

                    @foreach ($stations->take(8) as $station)
                        @php
                            $positions = [[13, 24], [62, 18], [46, 46], [74, 58], [30, 66], [82, 34], [55, 76], [18, 52]];
                            [$x, $y] = $positions[$loop->index % count($positions)];
                            $colors = ['#ef4444', '#16a34a', '#2563eb', '#7c3aed', '#f59e0b'];
                            $color = $colors[$loop->index % count($colors)];
                        @endphp
                        <button class="marker" type="button" data-station-id="{{ $station->id }}" style="left:{{ $x }}%;top:{{ $y }}%;background:{{ $color }};"></button>
                        <div class="marker-price" style="left:{{ $x }}%;top:{{ $y }}%;">PHP {{ filled($station->regular_price) ? number_format((float) $station->regular_price, 2) : 'N/A' }}<br><span class="muted">{{ $station->distance_km }} km</span></div>
                    @endforeach

                    <div class="zoom"><button>+</button><button>-</button></div>

                    <div class="floating-card compare" id="compare">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <strong>Compare Stations ({{ $topStations->count() }})</strong>
                            <button class="button light" id="close-compare" type="button" style="min-height:30px;padding:4px 9px;">x</button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach ($topStations as $station) <th>{{ $station->brand }}</th> @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Distance</td>@foreach ($topStations as $station)<td>{{ $station->distance_km }} km</td>@endforeach</tr>
                                <tr><td>Rating</td>@foreach ($topStations as $station)<td>{{ number_format((float) $station->rating, 1) }}</td>@endforeach</tr>
                                <tr><td>Regular</td>@foreach ($topStations as $station)<td>{{ filled($station->regular_price) ? 'PHP '.number_format((float) $station->regular_price, 2) : 'N/A' }}</td>@endforeach</tr>
                                <tr><td>Premium</td>@foreach ($topStations as $station)<td>{{ filled($station->premium_price) ? 'PHP '.number_format((float) $station->premium_price, 2) : 'N/A' }}</td>@endforeach</tr>
                                <tr><td>Diesel</td>@foreach ($topStations as $station)<td>{{ filled($station->diesel_price) ? 'PHP '.number_format((float) $station->diesel_price, 2) : 'N/A' }}</td>@endforeach</tr>
                            </tbody>
                        </table>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:12px;">
                            <button class="button light" id="view-on-map" type="button">View on Map</button>
                            <a class="button" href="{{ $topStations->first() ? 'https://www.google.com/maps/dir/?api=1&destination='.$topStations->first()->latitude.','.$topStations->first()->longitude : '#' }}" target="_blank" rel="noreferrer">Get Directions</a>
                        </div>
                    </div>

                    <aside class="floating-card detail" id="station-detail">
                        <div style="display:flex;justify-content:space-between;gap:8px;">
                            <div class="detail-brand">
                                <span class="brand-icon" id="detail-icon">P</span>
                                <div class="detail-title">
                                    <strong id="detail-name">Petron</strong>
                                    <div class="muted" id="detail-address">Scout Borromeo</div>
                                </div>
                            </div>
                            <button class="button light" type="button" id="close-detail">x</button>
                        </div>
                        <div class="fuel-row" style="margin-top:12px;">
                            <div class="fuel"><span>Regular</span><strong id="detail-regular">PHP 0.00</strong></div>
                            <div class="fuel"><span>Premium</span><strong id="detail-premium">PHP 0.00</strong></div>
                            <div class="fuel"><span>Diesel</span><strong id="detail-diesel">PHP 0.00</strong></div>
                        </div>
                        <div class="detail-stats">
                            <div class="detail-stat"><span>Distance</span><strong id="detail-distance">0.00 km</strong></div>
                            <div class="detail-stat"><span>Rating</span><strong id="detail-rating">0.0</strong></div>
                            <div class="detail-stat"><span>Service</span><strong id="detail-service">No reports</strong></div>
                            <div class="detail-stat"><span>Queue</span><strong id="detail-queue">No reports</strong></div>
                        </div>
                        <strong style="display:block;margin-top:4px;">Amenities</strong>
                        <div class="amenity-icons">
                            <span>Shop</span><span>Restroom</span><span>Air</span><span>ATM</span><span>Car Wash</span>
                        </div>
                        <p class="muted" id="detail-score" style="margin:0 0 12px;">Score 0</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                            <a class="button" id="detail-directions" href="#" target="_blank" rel="noreferrer">Directions</a>
                            <button class="button light" id="open-report" type="button">Report update</button>
                        </div>
                    </aside>
                </div>

                <div class="bottom">
                    <section class="panel chart">
                        <div class="chart-head">
                            <strong id="chart-title">Price Movement</strong>
                            <select id="chart-range" style="width:auto;"><option value="30">Last 30 days</option><option value="7">Last 7 days</option></select>
                        </div>
                        <div class="chart-lines" id="static-price-chart">
                            <div class="chart-grid"></div>
                            <div class="chart-line one" data-chart-line="regular"></div>
                            <div class="chart-line two" data-chart-line="premium"></div>
                            <div class="chart-line three" data-chart-line="diesel"></div>
                            <div class="chart-price-label old" data-chart-label="0"></div>
                            <div class="chart-price-label last" data-chart-label="1"></div>
                            <div class="chart-price-label today" data-chart-label="2"></div>
                        </div>
                        <div class="muted" id="static-chart-labels" style="display:flex;justify-content:space-between;margin-top:8px;"><span></span><span></span><span></span></div>
                    </section>

                    <section class="panel directions" id="directions-panel">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                            <strong>Navigation / Directions</strong>
                            <button class="button light" id="fullscreen-directions" type="button" style="min-height:32px;padding:5px 10px;">Fullscreen</button>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px;">
                            <input value="My Location" readonly>
                            <input id="direction-target" value="{{ $topStations->first()?->name ?? 'Select Station' }}" readonly>
                        </div>
                        <div class="route-map" id="route-map">
                            <div id="route-map-canvas"></div>
                        </div>
                        <p class="muted" id="direction-summary"><strong>5 min</strong> estimated route to the selected station.</p>
                        <div class="directions-actions">
                            <a class="button full" id="start-navigation" href="{{ $topStations->first() ? 'https://www.google.com/maps/dir/?api=1&destination='.$topStations->first()->latitude.','.$topStations->first()->longitude : '#' }}" target="_blank" rel="noreferrer">Start Navigation</a>
                            <button class="button light" id="exit-fullscreen-directions" type="button">Close</button>
                        </div>
                    </section>
                </div>
            </section>
        </main>
    </div>

    <div class="report-modal" id="report-modal" aria-hidden="true">
        <div class="report-dialog" role="dialog" aria-modal="true" aria-labelledby="report-title">
            <div class="report-dialog-head">
                <div>
                    <h3 id="report-title">Help update this station?</h3>
                    <p class="muted" style="margin:0;">Your report helps the admin verify prices, amenities, service, and queue time. Only admins can edit station details.</p>
                </div>
                <button class="button light" id="close-report" type="button" style="min-height:32px;padding:5px 10px;">x</button>
            </div>
            <form method="post" id="report-form" action="{{ $stations->first() ? route('reports.store', $stations->first()) : '#' }}">
                @csrf
                <div class="report-station-lock">
                    <span class="muted">Reporting for</span>
                    <strong id="report-station-name">{{ $stations->first()?->name ?? 'Select a station' }}</strong>
                </div>
                <label>Your Name <input name="reporter_name" value="{{ auth()->user()->name }}" @disabled($stations->isEmpty())></label>
                <label>Regular <input name="regular_price" type="number" step="0.01" @disabled($stations->isEmpty())></label>
                <label>Premium <input name="premium_price" type="number" step="0.01" @disabled($stations->isEmpty())></label>
                <label>Diesel <input name="diesel_price" type="number" step="0.01" @disabled($stations->isEmpty())></label>
                <label>Available Amenities
                    <select name="amenities[]" multiple size="4" @disabled($stations->isEmpty())>
                        <option value="Restroom">Restroom</option>
                        <option value="Air pump">Air pump</option>
                        <option value="Convenience store">Convenience store</option>
                        <option value="Card payment">Card payment</option>
                        <option value="ATM">ATM</option>
                        <option value="Car wash">Car wash</option>
                    </select>
                </label>
                <label>Other Amenity <input name="other_amenity" placeholder="EV charger, water station, etc." @disabled($stations->isEmpty())></label>
                <label>Service Rating
                    <span class="star-rating" aria-label="Service star rating">
                        @for ($rating = 5; $rating >= 1; $rating--)
                            <input id="quick-service-{{ $rating }}" name="service_rating" type="radio" value="{{ $rating }}" @disabled($stations->isEmpty())>
                            <label for="quick-service-{{ $rating }}" title="{{ $rating }} star{{ $rating === 1 ? '' : 's' }}">&#9733;</label>
                        @endfor
                    </span>
                </label>
                <label>Queue Time <input name="queue_time_minutes" type="number" min="0" max="180" placeholder="Minutes waited" @disabled($stations->isEmpty())></label>
                <label>Comment <textarea name="comment" rows="3" @disabled($stations->isEmpty())></textarea></label>
                <button class="button full" @disabled($stations->isEmpty())>Submit Report</button>
            </form>
        </div>
    </div>

    <script>
        const stations = @json($stationPayload);
        const mapConfig = {
            lat: Number(@json((float) $lat)),
            lng: Number(@json((float) $lng)),
            hasGoogleKey: @json(filled($googleKey)),
        };
        const scanForm = document.getElementById('scan-form');
        const scanButton = document.getElementById('scan-stations');
        const scanStatus = document.getElementById('scan-status');
        const sortSelect = document.getElementById('sort');
        const radius = document.getElementById('radius');
        radius?.addEventListener('input', () => document.getElementById('radius-label').textContent = radius.value);

        const setScanStatus = (message, isError = false) => {
            if (!scanStatus) return;
            scanStatus.textContent = message;
            scanStatus.classList.toggle('error', isError);
        };

        const reloadDashboardForScan = () => {
            const url = new URL(scanForm?.action || window.location.href);
            url.searchParams.set('lat', document.getElementById('lat')?.value || mapConfig.lat);
            url.searchParams.set('lng', document.getElementById('lng')?.value || mapConfig.lng);
            url.searchParams.set('radius', radius?.value || 8);
            url.searchParams.set('sort', sortSelect?.value || 'best_match');
            window.location.href = url.toString();
        };

        sortSelect?.addEventListener('change', reloadDashboardForScan);
        radius?.addEventListener('change', reloadDashboardForScan);

        document.getElementById('locate')?.addEventListener('click', () => {
            if (!navigator.geolocation) return alert('Geolocation is not supported by this browser.');
            navigator.geolocation.getCurrentPosition((position) => {
                document.getElementById('lat').value = position.coords.latitude.toFixed(6);
                document.getElementById('lng').value = position.coords.longitude.toFixed(6);
            }, () => alert('Location permission was denied.'));
        });

        const detail = document.getElementById('station-detail');
        const comparePanel = document.getElementById('compare');
        const reportModal = document.getElementById('report-modal');
        const showCompare = () => comparePanel?.classList.add('visible');
        const hideCompare = () => comparePanel?.classList.remove('visible');
        const showReport = () => {
            reportModal?.classList.add('visible');
            reportModal?.setAttribute('aria-hidden', 'false');
        };
        const hideReport = () => {
            reportModal?.classList.remove('visible');
            reportModal?.setAttribute('aria-hidden', 'true');
        };
        const directionsPanel = document.getElementById('directions-panel');
        let selectedStation = null;
        let mainMap = null;
        let routeMap = null;
        let directionsService = null;
        let directionsRenderer = null;

        document.getElementById('show-compare-button')?.addEventListener('click', showCompare);
        document.getElementById('close-compare')?.addEventListener('click', hideCompare);
        document.getElementById('open-report')?.addEventListener('click', showReport);
        document.getElementById('close-report')?.addEventListener('click', hideReport);
        reportModal?.addEventListener('click', (event) => {
            if (event.target === reportModal) hideReport();
        });

        const zoomSelectedStationOnMap = () => {
            document.getElementById('map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });

            const target = selectedStation || stations[0];
            if (!mainMap || !target) return;

            const position = { lat: Number(target.lat), lng: Number(target.lng) };
            if (!Number.isFinite(position.lat) || !Number.isFinite(position.lng)) return;

            mainMap.panTo(position);
            mainMap.setZoom(Math.max(mainMap.getZoom() || 13, 16));
            document.getElementById('map')?.classList.remove('hero-zoom');
            requestAnimationFrame(() => document.getElementById('map')?.classList.add('hero-zoom'));
        };

        document.getElementById('view-on-map')?.addEventListener('click', zoomSelectedStationOnMap);

        const updateRoutePreview = (station) => {
            if (!station) return;

            document.getElementById('direction-target').value = station.name;
            document.getElementById('direction-summary').innerHTML = `<strong>${Math.max(3, Math.round(Number(station.distance) * 3))} min</strong> estimated route to ${station.name}.`;
            document.getElementById('start-navigation').href = station.directions;

            if (!routeMap || !directionsService || !directionsRenderer) return;

            const destination = { lat: Number(station.lat), lng: Number(station.lng) };
            if (!Number.isFinite(destination.lat) || !Number.isFinite(destination.lng)) return;

            directionsService.route({
                origin: { lat: mapConfig.lat, lng: mapConfig.lng },
                destination,
                travelMode: google.maps.TravelMode.DRIVING,
            }, (result, status) => {
                if (status === 'OK' && result) {
                    directionsRenderer.setDirections(result);
                    const leg = result.routes?.[0]?.legs?.[0];
                    if (leg?.duration?.text) {
                        document.getElementById('direction-summary').innerHTML = `<strong>${leg.duration.text}</strong> route to ${station.name}.`;
                    }
                    return;
                }

                routeMap.setCenter(destination);
                new google.maps.Marker({ position: destination, map: routeMap, title: station.name });
            });
        };

        const resizeRouteMap = () => {
            if (!routeMap || !window.google?.maps) return;
            google.maps.event.trigger(routeMap, 'resize');
            if (selectedStation) updateRoutePreview(selectedStation);
        };

        const renderPriceMovement = (station) => {
            if (!station?.history) return;

            const range = Number(document.getElementById('chart-range')?.value || 30);
            const cutoff = new Date();
            cutoff.setDate(cutoff.getDate() - range);
            document.getElementById('chart-title').textContent = `Price Movement - ${station.name}`;
            document.getElementById('static-price-chart')?.classList.toggle('seven-days', range === 7);

            const fuels = {
                regular: { label: 'R', color: 'var(--green)' },
                premium: { label: 'P', color: 'var(--amber)' },
                diesel: { label: 'D', color: 'var(--red)' },
            };

            const byDate = new Map();
            Object.entries(fuels).forEach(([fuel, meta]) => {
                const points = (station.history[fuel] || []).filter((point) => {
                    if (!point.date) return true;
                    return new Date(`${point.date}T00:00:00`) >= cutoff;
                });

                points.forEach((point) => {
                    if (!byDate.has(point.date)) {
                        byDate.set(point.date, { label: point.label || point.date });
                    }
                    byDate.get(point.date)[fuel] = Number(point.price);
                });

                const line = document.querySelector(`[data-chart-line="${fuel}"]`);
                if (!line || !points.length) return;

                const first = Number(points[0].price);
                const last = Number(points[points.length - 1].price);
                const trend = Math.max(-10, Math.min(10, first - last));
                const baseTop = fuel === 'regular' ? 44 : fuel === 'premium' ? 74 : 100;
                line.style.background = meta.color;
                line.style.top = `${baseTop}px`;
                line.style.transform = `rotate(${trend / 2}deg)`;
                line.style.display = 'block';
            });

            let rows = Array.from(byDate.values()).slice(-3);
            if (!rows.length) {
                rows = [{ label: 'No history' }];
            }

            document.querySelectorAll('[data-chart-label]').forEach((node, index) => {
                const row = rows[index];
                if (!row) {
                    node.style.display = 'none';
                    return;
                }

                const values = Object.entries(fuels)
                    .map(([fuel, meta]) => row[fuel] !== undefined ? `${meta.label} ${Number(row[fuel]).toFixed(0)}` : null)
                    .filter(Boolean)
                    .join(' / ');

                node.innerHTML = `<small>${row.label}</small>${values || 'No prices'}`;
                node.style.display = 'block';
            });

            const labelNodes = document.querySelectorAll('#static-chart-labels span');
            labelNodes.forEach((node, index) => {
                node.textContent = rows[index]?.label || '';
            });
        };

        document.getElementById('fullscreen-directions')?.addEventListener('click', async () => {
            directionsPanel?.classList.add('fullscreen');
            if (directionsPanel?.requestFullscreen) {
                await directionsPanel.requestFullscreen().catch(() => null);
            }
            setTimeout(resizeRouteMap, 120);
        });

        document.getElementById('exit-fullscreen-directions')?.addEventListener('click', async () => {
            directionsPanel?.classList.remove('fullscreen');
            if (document.fullscreenElement) {
                await document.exitFullscreen().catch(() => null);
            }
            setTimeout(resizeRouteMap, 120);
        });

        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement) {
                directionsPanel?.classList.remove('fullscreen');
            }
            setTimeout(resizeRouteMap, 120);
        });

        const renderStationOverlay = (station) => {
            if (!detail || !station) return;
            selectedStation = station;
            document.getElementById('map')?.classList.remove('hero-zoom');
            requestAnimationFrame(() => document.getElementById('map')?.classList.add('hero-zoom'));
            document.getElementById('detail-icon').textContent = station.brand.slice(0, 1).toUpperCase();
            document.getElementById('detail-name').textContent = `${station.brand} - ${station.name}`;
            document.getElementById('detail-address').textContent = station.address;
            document.getElementById('detail-regular').textContent = `PHP ${station.regular}`;
            document.getElementById('detail-premium').textContent = `PHP ${station.premium}`;
            document.getElementById('detail-diesel').textContent = `PHP ${station.diesel}`;
            document.getElementById('detail-distance').textContent = `${station.distance} km`;
            document.getElementById('detail-rating').textContent = station.rating;
            document.getElementById('detail-service').textContent = station.service;
            document.getElementById('detail-queue').textContent = station.queue;
            document.getElementById('detail-score').textContent = `OilPH Score ${station.score}`;
            document.getElementById('detail-directions').href = station.directions;
            const reportForm = document.getElementById('report-form');
            if (reportForm && station.report_url) reportForm.action = station.report_url;
            document.getElementById('report-station-name').textContent = station.name;
            updateRoutePreview(station);
            renderPriceMovement(station);
            document.querySelector('.amenity-icons')?.replaceChildren(...station.amenities.slice(0, 6).map((amenity) => {
                const span = document.createElement('span');
                span.textContent = amenity;
                return span;
            }));
            document.querySelectorAll('[data-sidebar-station-id]').forEach((card) => {
                card.classList.toggle('active', String(card.dataset.sidebarStationId) === String(station.id));
            });
            detail.classList.add('visible');
        };

        const fetchFreshStation = async (station) => {
            if (!station?.summary_url) return station;

            const url = new URL(station.summary_url, window.location.origin);
            url.searchParams.set('lat', mapConfig.lat);
            url.searchParams.set('lng', mapConfig.lng);

            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) return station;

            const freshStation = await response.json();
            const index = stations.findIndex((item) => String(item.id) === String(freshStation.id));
            if (index >= 0) stations[index] = freshStation;

            return freshStation;
        };

        const selectStation = async (station) => {
            renderStationOverlay(await fetchFreshStation(station));
        };

        document.querySelectorAll('[data-station-id]').forEach((marker) => {
            marker.addEventListener('click', () => {
                selectStation(stations.find((station) => String(station.id) === marker.dataset.stationId));
            });
        });

        document.querySelectorAll('[data-sidebar-station-id]').forEach((card) => {
            card.addEventListener('click', () => {
                selectStation(stations.find((station) => String(station.id) === card.dataset.sidebarStationId));
            });
        });

        document.getElementById('close-detail')?.addEventListener('click', () => detail.classList.remove('visible'));
        document.getElementById('chart-range')?.addEventListener('change', () => {
            if (selectedStation) renderPriceMovement(selectedStation);
        });

        if (stations.length) selectStation(stations[0]);

        window.initOilphMap = () => {
            const mapRoot = document.getElementById('station-map');
            const mapShell = document.getElementById('map');
            const mapError = document.getElementById('map-error');

            if (!mapRoot || !window.google?.maps) {
                mapError?.classList.add('visible');
                return;
            }

            const center = { lat: mapConfig.lat, lng: mapConfig.lng };
            const map = new google.maps.Map(mapRoot, {
                center,
                zoom: 13,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: false,
                clickableIcons: true,
                styles: [
                    { featureType: 'poi.business', stylers: [{ visibility: 'on' }] },
                    { featureType: 'poi.park', elementType: 'geometry', stylers: [{ color: '#dff4e7' }] },
                    { featureType: 'road', elementType: 'geometry', stylers: [{ color: '#ffffff' }] },
                    { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#d7ecff' }] },
                ],
            });
            mainMap = map;

            mapShell?.classList.add('maps-loaded');

            const routeMapRoot = document.getElementById('route-map-canvas');
            if (routeMapRoot) {
                routeMap = new google.maps.Map(routeMapRoot, {
                    center,
                    zoom: 14,
                    mapTypeControl: false,
                    streetViewControl: false,
                    fullscreenControl: false,
                });
                directionsService = new google.maps.DirectionsService();
                directionsRenderer = new google.maps.DirectionsRenderer({
                    map: routeMap,
                    suppressMarkers: false,
                    polylineOptions: {
                        strokeColor: '#16a34a',
                        strokeWeight: 5,
                    },
                });

                if (selectedStation) updateRoutePreview(selectedStation);
            }

            new google.maps.Marker({
                position: center,
                map,
                title: 'Selected OilPH scan location',
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 8,
                    fillColor: '#2563eb',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 3,
                },
            });

            const bounds = new google.maps.LatLngBounds();
            bounds.extend(center);
            const infoWindow = new google.maps.InfoWindow();
            const colors = ['#ef4444', '#16a34a', '#2563eb', '#7c3aed', '#f59e0b'];

            stations.forEach((station, index) => {
                const position = { lat: Number(station.lat), lng: Number(station.lng) };
                if (!Number.isFinite(position.lat) || !Number.isFinite(position.lng)) return;

                const marker = new google.maps.Marker({
                    position,
                    map,
                    title: station.name,
                    label: {
                        text: station.brand.slice(0, 1).toUpperCase(),
                        color: '#ffffff',
                        fontWeight: '900',
                    },
                    icon: {
                        path: google.maps.SymbolPath.BACKWARD_CLOSED_ARROW,
                        scale: 6,
                        fillColor: colors[index % colors.length],
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 2,
                    },
                });

                marker.addListener('click', async () => {
                    const freshStation = await fetchFreshStation(station);
                    renderStationOverlay(freshStation);
                    infoWindow.setContent(`
                        <div style="font-family:Inter,Arial,sans-serif;min-width:170px;">
                            <strong>${freshStation.name}</strong><br>
                            <span>${freshStation.distance} km away</span><br>
                            <span>Regular: PHP ${freshStation.regular}</span><br><br>
                            <a href="${freshStation.directions}" target="_blank" rel="noreferrer" style="color:#16a34a;font-weight:800;">Open directions</a>
                        </div>
                    `);
                    infoWindow.open({ map, anchor: marker });
                });

                bounds.extend(position);
            });

            if (stations.length) {
                map.fitBounds(bounds, 80);
            }

            const scanNearbyStations = async () => {
                if (!window.google?.maps?.places?.PlacesService) {
                    reloadDashboardForScan();
                    return;
                }

                scanButton.disabled = true;
                setScanStatus('Scanning Google Places for nearby stations...');

                const scanCenter = {
                    lat: Number(document.getElementById('lat')?.value || mapConfig.lat),
                    lng: Number(document.getElementById('lng')?.value || mapConfig.lng),
                };

                if (!Number.isFinite(scanCenter.lat) || !Number.isFinite(scanCenter.lng)) {
                    scanButton.disabled = false;
                    setScanStatus('Enter a valid latitude and longitude before scanning.', true);
                    return;
                }

                map.setCenter(scanCenter);

                const service = new google.maps.places.PlacesService(map);
                const request = {
                    location: scanCenter,
                    radius: Math.min(Number(radius?.value || 8) * 1000, 25000),
                    type: 'gas_station',
                };

                service.nearbySearch(request, async (results, status) => {
                    if (status !== google.maps.places.PlacesServiceStatus.OK || !results?.length) {
                        scanButton.disabled = false;
                        setScanStatus('No Google Places gas stations were found in this radius.', true);
                        return;
                    }

                    const payload = results.slice(0, 20).map((place) => ({
                        name: place.name,
                        address: place.vicinity || place.formatted_address || place.name,
                        latitude: place.geometry?.location?.lat(),
                        longitude: place.geometry?.location?.lng(),
                        rating: place.rating,
                        types: place.types || [],
                    })).filter((place) => Number.isFinite(place.latitude) && Number.isFinite(place.longitude));

                    try {
                        const response = await fetch(@json(route('stations.import')), {
                            method: 'POST',
                            headers: {
                                Accept: 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: JSON.stringify({ stations: payload }),
                        });

                        if (!response.ok) throw new Error('Import failed');

                        const data = await response.json();
                        setScanStatus(data.message || 'Stations imported. Refreshing results...');
                        reloadDashboardForScan();
                    } catch (error) {
                        scanButton.disabled = false;
                        setScanStatus('Google Places results were found, but OilPH could not import them.', true);
                    }
                });
            };

            scanForm?.addEventListener('submit', (event) => {
                event.preventDefault();
                scanNearbyStations();
            });
        };

        window.gm_authFailure = () => {
            document.getElementById('map-error')?.classList.add('visible');
        };
    </script>
    @if ($googleKey)
        <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ $googleKey }}&libraries=places&callback=initOilphMap"></script>
    @endif
</body>
</html>
