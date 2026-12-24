<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>تسجيل الدخول — منظومة إنجاز المالية</title>
    {{-- معاينة الرابط في واتساب وغيره: أي رابط في المنظومة يصل بالزائر إلى هذه الصفحة --}}
    <meta name="description" content="إدارة العهد والمصروفات">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="منظومة إنجاز المالية">
    <meta property="og:title" content="منظومة إنجاز المالية">
    <meta property="og:description" content="إدارة العهد والمصروفات">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:image" content="{{ asset('share.jpg') }}?v=2">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="600">
    <meta property="og:image:height" content="315">
    <meta property="og:image:alt" content="شعار منظومة إنجاز المالية">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0a1c33">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="icon" href="{{ asset('Enjaz-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0a1c33;
            --navy-2: #14365c;
            --gold: #d9b768;
            --green: #3ecf8e;
            --ink: #0f1f33;
            --mute: #5d6b7e;
            --line: #d5dde7;
            --field: #f5f8fb;
            --danger: #b42318;
            --panel: min(390px, 84vw, 50vh);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        [hidden] { display: none !important; }

        body {
            position: relative;
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: hidden;
            font-family: 'Cairo', sans-serif;
            color: var(--ink);
            background: radial-gradient(circle at 50% 24%, #1b4675 0%, var(--navy-2) 22%, var(--navy) 62%) var(--navy);
        }

        /* نقشة العملة الورقية في الخلفية */
        .backdrop { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
        .backdrop svg { position: absolute; top: 24vh; left: 50%; width: max(900px, 78vw); aspect-ratio: 1; translate: -50% -50%; opacity: .24; }
        .backdrop path { fill: none; stroke: var(--gold); stroke-width: .7; }
        .spin { transform-origin: 0 0; animation: spin 200s linear infinite; }
        .spin.rev { animation-direction: reverse; animation-duration: 150s; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .desk {
            position: relative;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: max(20px, env(safe-area-inset-top)) 20px max(20px, env(safe-area-inset-bottom));
        }

        /* ---------- لوحة المنظومة: وجهها التعريف، وظهرها القفل ---------- */
        .holder { width: var(--panel); aspect-ratio: 1.75; margin-bottom: calc(var(--panel) * -.05); perspective: 1100px; animation: rise .85s cubic-bezier(.2, 1.1, .3, 1) both; }
        @keyframes rise { from { transform: translateY(88%); } }
        .holder.declined { animation: rise .8s cubic-bezier(.2, 1.2, .3, 1) both, declined .45s .75s; }
        @keyframes declined { 20%, 60% { transform: translateX(-8px); } 40%, 80% { transform: translateX(8px); } }
        .holder.insert { animation: insert .6s cubic-bezier(.55, -.2, .4, 1) forwards; }
        @keyframes insert { to { transform: translateY(95%); } }

        .panel { position: relative; width: 100%; height: 100%; transform-style: preserve-3d; transform: rotateX(var(--rx, 0deg)) rotateY(calc(var(--ry, 0deg) + var(--flip, 0deg))); transition: transform .75s cubic-bezier(.3, 1.15, .4, 1); }
        .panel.back-up { --flip: 180deg; }
        .face {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 0 6% 4%;
            border-radius: 22px;
            color: #fff;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            background: radial-gradient(circle at 78% 20%, #2d6dac, #17406b 48%, #0d2746);
            box-shadow: inset 0 0 0 1.5px var(--gold), inset 0 0 0 7px rgba(10, 28, 51, .35), inset 0 0 0 8px rgba(217, 183, 104, .35), 0 26px 50px -18px rgba(0, 0, 0, .65);
        }
        .front { gap: 5%; }
        .front img { flex: none; width: 35%; border-radius: 22%; box-shadow: 0 10px 22px -6px rgba(0, 0, 0, .55); }
        .front strong { display: block; font-size: calc(var(--panel) * .072); font-weight: 800; line-height: 1.45; }
        .front span { display: block; margin-top: 3%; font-size: calc(var(--panel) * .043); font-weight: 600; color: var(--gold); }
        .front::after { content: ''; position: absolute; inset: 0; background: linear-gradient(110deg, transparent 40%, rgba(255, 255, 255, .16) 50%, transparent 60%); translate: 100%; animation: shine 6s 1.2s infinite; }
        @keyframes shine { 0% { translate: 100%; } 22%, 100% { translate: -100%; } }

        .back { flex-direction: column; gap: 9%; transform: rotateY(180deg); }
        .back svg { width: 25%; overflow: visible; }
        .lock { fill: none; stroke: var(--gold); stroke-width: 6; stroke-linecap: round; }
        .shackle { transition: transform .4s cubic-bezier(.3, 1.6, .5, 1); }
        .ready .shackle { transform: translateY(-9px); }
        .ticks { display: flex; gap: calc(var(--panel) * .017); direction: ltr; }
        .tick { width: calc(var(--panel) * .043); height: 6px; border-radius: 9px; background: rgba(255, 255, 255, .18); transition: background .25s, box-shadow .25s; }
        .tick.lit { background: var(--green); box-shadow: 0 0 10px rgba(62, 207, 142, .6); }

        /* ---------- القارئ ---------- */
        .reader { position: relative; z-index: 1; width: min(440px, 100%); padding: 36px 32px 26px; border-radius: 26px; background: #fff; box-shadow: 0 36px 70px -26px rgba(0, 0, 0, .65); }
        .slot { position: absolute; top: 0; left: 50%; width: calc(var(--panel) + 16px); max-width: 96%; height: 9px; translate: -50%; border-radius: 0 0 9px 9px; background: #06101e; }
        .light { position: absolute; top: 19px; left: 24px; width: 10px; height: 10px; border-radius: 50%; background: var(--gold); box-shadow: 0 0 0 4px rgba(217, 183, 104, .22); transition: background .3s, box-shadow .3s; }
        .light.ready { background: #1fae70; box-shadow: 0 0 0 4px rgba(62, 207, 142, .25); }
        .light.bad { background: #dc3b2e; box-shadow: 0 0 0 4px rgba(220, 59, 46, .2); }

        .date { font-size: 13px; font-weight: 600; color: var(--mute); }
        h1 { position: relative; width: fit-content; margin-bottom: 20px; padding-bottom: 7px; font-size: 27px; font-weight: 800; line-height: 1.45; }
        h1::before, h1::after { content: ''; position: absolute; inset: auto 0 0; height: 4px; border-radius: 4px; background: #e6ebf1; }
        h1::after { background: var(--gold); transform: scaleX(var(--fill, 0)); transform-origin: right; transition: transform .5s cubic-bezier(.3, 1.2, .4, 1), background .3s; }
        h1.ready::after { background: #1fae70; }

        .alert { padding: 11px 14px; margin-bottom: 16px; border-radius: 12px; font-size: 14px; font-weight: 600; }
        .alert-danger { background: #fef1f0; color: var(--danger); }
        .alert-success { background: #e9f9f1; color: #0b6b42; }

        form { display: grid; gap: 15px; }
        .lbl { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; }
        .box { position: relative; }
        .box input { width: 100%; height: 52px; padding: 0 16px; border: 1.5px solid var(--line); border-radius: 14px; background: linear-gradient(var(--gold), var(--gold)) 50% 100% / 0 2px no-repeat var(--field); color: var(--ink); font: 600 16px 'Cairo', sans-serif; outline: none; transition: border-color .2s, background-size .32s, box-shadow .2s; }
        .box input:focus { background-color: #fff; background-size: 100% 2px; border-color: var(--navy-2); box-shadow: 0 0 0 4px rgba(20, 54, 92, .12); }
        .box #login { text-align: right; }
        .box #password { padding-inline-end: 56px; }

        .toggle { position: absolute; inset-inline-end: 4px; top: 4px; width: 44px; height: 44px; display: grid; place-items: center; border: 0; border-radius: 10px; background: none; color: var(--mute); cursor: pointer; }
        .toggle:hover { color: var(--ink); }
        .toggle .slash { display: none; }
        .toggle[aria-pressed="true"] .slash { display: inline; }
        .caps { margin-top: 7px; font-size: 13px; font-weight: 600; color: #8a5a00; }

        .remember { display: inline-flex; align-items: center; justify-self: start; gap: 9px; min-height: 32px; font-size: 14px; color: var(--mute); cursor: pointer; }
        .remember input { width: 18px; height: 18px; accent-color: var(--navy-2); }

        .submit { height: 54px; display: flex; align-items: center; justify-content: center; gap: 10px; border: 0; border-radius: 14px; background: var(--navy); color: #fff; font: 800 17px 'Cairo', sans-serif; cursor: pointer; box-shadow: inset 0 1px 0 rgba(255, 255, 255, .2), 0 12px 22px -12px rgba(10, 28, 51, .8); transition: background .2s, scale .15s; }
        .submit:hover { background: var(--navy-2); }
        .submit:active { scale: .98; }
        .submit svg { transition: transform .2s; }
        .submit:hover svg { transform: translateX(-4px); }
        .submit:disabled { cursor: progress; opacity: .85; }

        .toggle:focus-visible, .submit:focus-visible, .remember input:focus-visible, #installPWAButton:focus-visible { outline: 3px solid var(--green); outline-offset: 2px; }
        #installPWAButton { height: 46px; border: 1.5px solid var(--line); border-radius: 14px; background: #fff; color: var(--ink); font: 700 14px 'Cairo', sans-serif; cursor: pointer; }

        /* موبايل: النموذج يملأ أسفل الشاشة */
        @media (max-width: 560px) {
            :root { --panel: min(330px, 84vw, 46vh); }
            .desk { justify-content: flex-start; padding: max(26px, env(safe-area-inset-top)) 0 0; }
            .reader { flex: 1; width: 100%; padding: 34px 22px max(22px, env(safe-area-inset-bottom)); border-radius: 26px 26px 0 0; }
        }
        @media (max-height: 720px) {
            h1 { margin-bottom: 10px; font-size: 23px; }
            form { gap: 11px; }
            .reader { padding-top: 28px; padding-bottom: 20px; }
            .box input { height: 48px; } .toggle { top: 2px; } .submit { height: 50px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>
    <div class="backdrop" aria-hidden="true"><svg viewBox="-300 -300 600 600" id="rosette"></svg></div>

    <main class="desk">
        <div class="holder {{ $errors->any() || session('error') ? 'declined' : '' }}" id="holder">
            <div class="panel" id="panel">
                <div class="face front">
                    <img src="{{ asset('Enjaz-192.png') }}" alt="">
                    <div>
                        <strong>منظومة إنجاز المالية</strong>
                        <span>إدارة العهد والمصروفات</span>
                    </div>
                </div>
                <div class="face back" aria-hidden="true">
                    <svg viewBox="-42 -46 84 88">
                        <g class="lock">
                            <path class="shackle" d="M-17 -8V-22a17 17 0 0 1 34 0V-8"/>
                            <rect x="-28" y="-8" width="56" height="44" rx="9" fill="#0b2240"/>
                            <path d="M0 10v9"/>
                        </g>
                    </svg>
                    <div class="ticks" id="ticks"></div>
                </div>
            </div>
        </div>

        <section class="reader">
            <span class="slot" aria-hidden="true"></span>
            <span class="light {{ $errors->any() || session('error') ? 'bad' : '' }}" id="light" aria-hidden="true"></span>

            <p class="date">{{ now()->locale('ar')->translatedFormat('l، d F Y') }}</p>
            <h1 id="title">تسجيل الدخول</h1>

            @if(session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                <div>
                    <label class="lbl" for="login">الاسم بالعربي أو الإنجليزي، أو البريد</label>
                    <div class="box">
                        <input id="login" name="login" type="text" dir="auto" value="{{ old('login') }}" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false">
                    </div>
                </div>
                <div>
                    <label class="lbl" for="password">كلمة المرور</label>
                    <div class="box">
                        <input id="password" name="password" type="password" required autocomplete="current-password">
                        <button class="toggle" type="button" id="togglePass" aria-label="إظهار كلمة المرور" aria-pressed="false">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/>
                            </svg>
                        </button>
                    </div>
                    <p class="caps" id="capsHint" role="status" hidden>زر Caps Lock مفعّل</p>
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember" id="remember_me">
                    تذكرني على هذا الجهاز
                </label>
                <button class="submit" type="submit" id="submitBtn">
                    <span>دخول</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6"/></svg>
                </button>
                <button type="button" id="installPWAButton" hidden>تثبيت التطبيق على الجهاز</button>
            </form>
        </section>
    </main>

    <script>
        const $ = (id) => document.getElementById(id);

        // منحنيات متداخلة على طريقة نقوش العملات الورقية
        [
            { radius: 250, wave: 34, petals: 16, lines: 12, cls: 'spin' },
            { radius: 178, wave: 32, petals: 10, lines: 10, cls: 'spin rev' },
        ].forEach(({ radius, wave, petals, lines, cls }) => {
            const ns = 'http://www.w3.org/2000/svg';
            const group = document.createElementNS(ns, 'g');
            group.setAttribute('class', cls);
            for (let k = 0; k < lines; k++) {
                let d = '';
                for (let i = 0; i < 480; i++) {
                    const a = (i / 480) * Math.PI * 2;
                    const r = radius + wave * Math.sin(petals * a + (k / lines) * Math.PI * 2);
                    d += (i ? 'L' : 'M') + (r * Math.cos(a)).toFixed(1) + ' ' + (r * Math.sin(a)).toFixed(1);
                }
                const path = document.createElementNS(ns, 'path');
                path.setAttribute('d', d + 'Z');
                group.appendChild(path);
            }
            $('rosette').appendChild(group);
        });

        const login = $('login'), pass = $('password'), panel = $('panel'), holder = $('holder');
        // علامات تحت القفل تضيء مع كل حرف
        $('ticks').innerHTML = '<i class="tick"></i>'.repeat(12);
        const ticks = [...document.querySelectorAll('.tick')];

        function mirror() {
            const ready = login.value.trim() !== '' && pass.value !== '';
            ticks.forEach((tick, i) => tick.classList.toggle('lit', i < pass.value.length));
            panel.classList.toggle('ready', ready);
            $('light').classList.toggle('ready', ready);
            // خط العنوان: نصفه لاسم المستخدم ونصفه لكلمة المرور
            $('title').style.setProperty('--fill', ((login.value.trim() !== '') + (pass.value !== '')) / 2);
            $('title').classList.toggle('ready', ready);
        }
        // الوجه: تعريف المنظومة، وعند كلمة المرور تنقلب اللوحة على القفل
        function turn() {
            panel.classList.toggle('back-up', [pass, $('togglePass')].includes(document.activeElement));
        }
        [login, pass].forEach((el) => ['input', 'change'].forEach((ev) => el.addEventListener(ev, () => {
            $('light').classList.remove('bad');
            mirror();
            if (ev === 'input') turn();
        })));
        mirror();
        setTimeout(mirror, 600); // الملء التلقائي من المتصفح

        $('loginForm').addEventListener('focusin', turn);
        if (login.value) pass.focus();

        // ميل خفيف مع حركة الماوس
        if (matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches) {
            addEventListener('pointermove', (e) => {
                panel.style.setProperty('--ry', ((e.clientX / innerWidth - .5) * 16).toFixed(1) + 'deg');
                panel.style.setProperty('--rx', ((.5 - e.clientY / innerHeight) * 10).toFixed(1) + 'deg');
            });
        }

        const toggle = $('togglePass');
        toggle.addEventListener('click', () => {
            const show = pass.type === 'password';
            pass.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show);
            toggle.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
            pass.focus();
        });

        const caps = $('capsHint');
        ['keydown', 'keyup'].forEach((ev) => pass.addEventListener(ev, (e) => {
            caps.hidden = !(e.getModifierState && e.getModifierState('CapsLock'));
        }));
        pass.addEventListener('blur', () => { caps.hidden = true; });

        const submit = $('submitBtn'), submitText = submit.querySelector('span');
        $('loginForm').addEventListener('submit', () => {
            submit.disabled = true;
            submitText.textContent = 'جارٍ الدخول…';
            panel.classList.remove('back-up');
            holder.classList.remove('declined');
            holder.classList.add('insert');
        });
        addEventListener('pageshow', (e) => {
            submit.disabled = false;
            submitText.textContent = 'دخول';
            if (e.persisted) holder.classList.remove('insert');
        });

        let deferredPrompt;
        const installBtn = $('installPWAButton');
        addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            installBtn.hidden = false;
        });
        installBtn.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            installBtn.hidden = true;
        });

        if ('serviceWorker' in navigator) {
            addEventListener('load', () => {
                navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(() => {});
            });
        }
    </script>
</body>
</html>
