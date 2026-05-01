<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OilPH Login</title>
    <style>
        :root {
            --blue: #16a34a;
            --blue-dark: #12823c;
            --ink: #111827;
            --muted: #667085;
            --line: #dbe5ef;
            --soft: #f5f7fb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #f7fafc;
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .story {
            position: relative;
            padding: clamp(32px, 5vw, 68px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }

        .logo {
            position: absolute;
            top: clamp(28px, 4vw, 68px);
            left: clamp(32px, 5vw, 68px);
            width: 92px;
            height: 92px;
            border-radius: 6px;
            background: var(--blue);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 2.3rem;
            font-weight: 900;
            letter-spacing: -0.04em;
            animation: logoPop 520ms ease both;
        }

        .tagline {
            position: relative;
            z-index: 2;
            max-width: 430px;
            margin-top: 280px;
            font-size: clamp(3.5rem, 6.2vw, 5.3rem);
            line-height: 1.18;
            font-weight: 900;
            letter-spacing: -0.05em;
            animation: rise 560ms ease both;
        }

        .tagline span {
            display: block;
            color: var(--blue);
        }

        .visual-stack {
            position: absolute;
            top: 14%;
            left: 34%;
            width: min(48vw, 530px);
            height: 520px;
            pointer-events: none;
        }

        .phone-card,
        .map-card,
        .price-card,
        .avatar-card,
        .bubble {
            position: absolute;
            border-radius: 18px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, 0.18);
            animation: float 6s ease-in-out infinite;
        }

        .phone-card {
            width: 270px;
            height: 480px;
            right: 30px;
            top: 0;
            background:
                linear-gradient(180deg, rgba(22, 163, 74, 0.2), rgba(22, 163, 74, 0)),
                linear-gradient(155deg, #111827 0%, #0f766e 45%, #f7b955 100%);
            overflow: hidden;
        }

        .phone-card::before {
            content: "";
            position: absolute;
            top: 20px;
            left: 24px;
            width: 86px;
            height: 5px;
            border-radius: 99px;
            background: #fff;
            opacity: 0.95;
            box-shadow: 130px 0 0 rgba(255, 255, 255, 0.55);
        }

        .phone-road {
            position: absolute;
            inset: auto 26px 34px;
            height: 190px;
            border-radius: 100px 100px 0 0;
            border: 5px solid rgba(255, 255, 255, 0.82);
            border-bottom: 0;
            transform: perspective(280px) rotateX(28deg);
        }

        .map-card {
            width: 250px;
            height: 240px;
            left: 0;
            top: 110px;
            background:
                radial-gradient(circle at 28% 24%, #fff 0 5%, transparent 6%),
                linear-gradient(135deg, #eef4ff, #d7f8ee);
            animation-delay: 500ms;
        }

        .map-card::before {
            content: "";
            position: absolute;
            left: 34px;
            right: 26px;
            top: 52px;
            height: 140px;
            border: 12px solid rgba(8, 102, 255, 0.28);
            border-left-color: rgba(15, 118, 110, 0.55);
            border-bottom-color: rgba(245, 158, 11, 0.7);
            border-radius: 34px;
            transform: rotate(-12deg);
        }

        .price-card {
            width: 220px;
            min-height: 230px;
            left: 54px;
            bottom: 4px;
            background: #fff;
            padding: 18px;
            animation-delay: 850ms;
        }

        .price-card strong {
            display: block;
            font-size: 1.15rem;
            margin-bottom: 14px;
        }

        .bar {
            height: 13px;
            border-radius: 99px;
            margin: 13px 0;
            background: #e8edf3;
            overflow: hidden;
        }

        .bar span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: var(--blue);
            animation: fill 1s ease both;
        }

        .avatar-card {
            width: 132px;
            height: 132px;
            right: 100px;
            bottom: 0;
            border: 6px solid #fff;
            background: radial-gradient(circle at 35% 28%, #ffe4b5 0 20%, transparent 21%), linear-gradient(135deg, #36c98b, #0866ff);
            animation-delay: 1s;
        }

        .bubble {
            display: grid;
            place-items: center;
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: #ff2f6d;
            color: #fff;
            font-size: 2rem;
            right: 0;
            top: 360px;
            animation-delay: 300ms;
        }

        .time-badge {
            position: absolute;
            right: 0;
            top: 64px;
            padding: 12px 16px;
            border-radius: 12px;
            color: #fff;
            background: #665cf0;
            font-weight: 800;
            box-shadow: 0 12px 28px rgba(102, 92, 240, 0.28);
            animation: rise 650ms ease both 220ms;
        }

        .login-side {
            border-left: 1px solid var(--line);
            display: grid;
            place-items: center;
            padding: 34px;
        }

        .auth-box {
            width: min(100%, 560px);
            animation: rise 560ms ease both 120ms;
        }

        h1 {
            margin: 0 0 34px;
            font-size: clamp(1.65rem, 2vw, 2rem);
            letter-spacing: -0.03em;
        }

        .form {
            display: grid;
            gap: 20px;
        }

        .field {
            position: relative;
        }

        .field input {
            width: 100%;
            min-height: 64px;
            padding: 24px 18px 12px;
            border: 2px solid #ccd1d8;
            border-radius: 8px;
            font: inherit;
            font-size: 1.08rem;
            outline: none;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        .field label {
            position: absolute;
            left: 18px;
            top: 12px;
            color: #546170;
            font-size: 0.92rem;
            pointer-events: none;
            transition: 160ms ease;
        }

        .field input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 2px rgba(8, 102, 255, 0.08);
        }

        .field input:focus + label,
        .field input:not(:placeholder-shown) + label {
            color: var(--blue);
            font-size: 0.78rem;
            top: 8px;
        }

        .primary {
            min-height: 54px;
            border: 0;
            border-radius: 8px;
            background: var(--blue);
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: 180ms ease;
        }

        .primary:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 16px 34px rgba(8, 102, 255, 0.24);
        }

        .link-button {
            border: 0;
            background: transparent;
            color: #050505;
            font: inherit;
            font-size: 1rem;
            cursor: pointer;
            padding: 18px;
            text-align: center;
        }

        .outline {
            width: 100%;
            min-height: 54px;
            margin-top: 28px;
            border-radius: 8px;
            border: 1.5px solid var(--blue);
            background: #fff;
            color: var(--blue);
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
        }

        .brand-foot {
            margin-top: 34px;
            text-align: center;
            color: #1d2939;
            font-size: 1.7rem;
            font-weight: 700;
        }

        .brand-foot span {
            color: var(--blue);
            margin-right: 6px;
        }

        .error {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            color: #b42318;
            background: #fff1f0;
            font-weight: 700;
        }

        #register-form {
            display: none;
        }

        .register-mode #login-form {
            display: none;
        }

        .register-mode #register-form {
            display: grid;
        }

        .register-mode #create-account {
            display: none;
        }

        .register-mode #show-login {
            display: block;
        }

        #show-login {
            display: none;
            margin-top: 18px;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes logoPop {
            from { opacity: 0; transform: scale(0.82); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-16px); }
        }

        @keyframes fill {
            from { width: 0; }
        }

        @media (max-width: 980px) {
            .page {
                grid-template-columns: 1fr;
            }

            .story {
                min-height: 620px;
            }

            .login-side {
                border-left: 0;
                border-top: 1px solid var(--line);
            }

            .visual-stack {
                left: 30%;
                width: 620px;
            }
        }

        @media (max-width: 640px) {
            .story {
                min-height: 430px;
                padding: 28px;
            }

            .logo {
                width: 62px;
                height: 62px;
                font-size: 1.6rem;
            }

            .visual-stack {
                transform: scale(0.62);
                transform-origin: top left;
                left: 22%;
                top: 18%;
            }

            .tagline {
                margin-top: 250px;
                font-size: 3.1rem;
            }

            .login-side {
                padding: 24px 18px;
            }

            .field input {
                min-height: 72px;
                font-size: 1.1rem;
                border-radius: 18px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="story">
            <div class="logo">OP</div>
            <div class="visual-stack" aria-hidden="true">
                <div class="map-card"></div>
                <div class="phone-card"><div class="phone-road"></div></div>
                <div class="time-badge">16:45</div>
                <div class="price-card">
                    <strong>Nearby prices</strong>
                    <div class="bar"><span style="width:72%"></span></div>
                    <div class="bar"><span style="width:56%;background:#0f766e"></span></div>
                    <div class="bar"><span style="width:84%;background:#f59e0b"></span></div>
                </div>
                <div class="avatar-card"></div>
                <div class="bubble">+</div>
            </div>
            <div class="tagline">
                Explore<br>
                nearby<br>
                fuel deals<span>you trust.</span>
            </div>
        </section>

        <section class="login-side">
            <div class="auth-box" id="auth-box">
                <h1 id="auth-title">Log into OilPH</h1>

                @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <form class="form" id="login-form" method="post" action="{{ route('login.store') }}">
                    @csrf
                    <div class="field">
                        <input id="login-email" name="email" type="email" value="user@oilph.test" placeholder=" " required autofocus>
                        <label for="login-email">Email address</label>
                    </div>
                    <div class="field">
                        <input id="login-password" name="password" type="password" value="password" placeholder=" " required>
                        <label for="login-password">Password</label>
                    </div>
                    <button class="primary" type="submit">Log in</button>
                </form>

                <form class="form" id="register-form" method="post" action="{{ route('register.store') }}">
                    @csrf
                    <div class="field">
                        <input id="register-name" name="name" placeholder=" " required>
                        <label for="register-name">Full name</label>
                    </div>
                    <div class="field">
                        <input id="register-email" name="email" type="email" placeholder=" " required>
                        <label for="register-email">Email address</label>
                    </div>
                    <div class="field">
                        <input id="register-password" name="password" type="password" placeholder=" " minlength="8" required>
                        <label for="register-password">Password</label>
                    </div>
                    <button class="primary" type="submit">Create account</button>
                </form>

                <button class="outline" id="create-account" type="button">Create new account</button>
                <button class="outline" id="show-login" type="button">Back to login</button>
                <div class="brand-foot"><span>O</span>OilPH</div>
            </div>
        </section>
    </main>

    <script>
        const authBox = document.getElementById('auth-box');
        const authTitle = document.getElementById('auth-title');

        document.getElementById('create-account')?.addEventListener('click', () => {
            authBox.classList.add('register-mode');
            authTitle.textContent = 'Create your OilPH account';
        });

        document.getElementById('show-login')?.addEventListener('click', () => {
            authBox.classList.remove('register-mode');
            authTitle.textContent = 'Log into OilPH';
        });
    </script>
</body>
</html>
