<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#09254b">
    <title>Entrar — SIGEP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sigep-login { margin:0; color:#0c2549; background:#f6f9fe; font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif; -webkit-font-smoothing:antialiased; }
        .sigep-login *, .sigep-login *::before, .sigep-login *::after { box-sizing:border-box; }
        .login-shell { display:grid; grid-template-columns:minmax(0,44fr) minmax(0,56fr); min-height:100vh; min-height:100svh; }
        .login-hero { position:relative; isolation:isolate; display:flex; align-items:center; justify-content:center; overflow:hidden; padding:36px; color:white; background:linear-gradient(132deg,#123e71 0%,#08264d 42%,#061d3a 100%); }
        .login-hero::before { content:''; position:absolute; z-index:-1; inset:0; background:linear-gradient(125deg,#ffffff04,#1770c319); clip-path:polygon(0 40%,100% 100%,0 100%); }
        .login-hero::after { content:''; position:absolute; z-index:-1; inset:0; background:linear-gradient(35deg,#1378c32a,#3175b107); clip-path:polygon(100% 14%,100% 75%,13% 100%,0 67%); }
        .login-brand { width:100%; display:flex; align-items:center; flex-direction:column; text-align:center; }
        .login-logo { display:block; width:auto; height:auto; max-width:min(86%,460px); max-height:calc(100svh - 200px); object-fit:contain; }
        .login-brand-name { margin:20px 0 0; font-size:clamp(36px,3.8vw,58px); font-weight:650; letter-spacing:2px; line-height:1.1; }
        .login-brand-description { margin:10px 0 0; font-size:clamp(14px,1.3vw,20px); color:#d1e1f6; letter-spacing:.3px; line-height:1.5; }
        .login-main { position:relative; isolation:isolate; overflow:hidden; display:flex; align-items:center; justify-content:center; padding:48px 54px; background:radial-gradient(ellipse at 25% 8%,#ffffff 0%,#f8fbff 48%,#edf4fc 100%); }
        .login-watermark { position:absolute; z-index:-1; width:640px; height:800px; top:-80px; right:-355px; color:#e5effb; pointer-events:none; }
        .login-card { width:100%; max-width:580px; background:#fffffff7; border:1px solid #e4ecf8; border-radius:22px; padding:40px; box-shadow:0 23px 55px -20px #23539530; }
        .login-form-title { margin:0; font-size:32px; font-weight:600; letter-spacing:-.8px; line-height:1.25; color:#08234b; }
        .login-form-intro { margin:10px 0 35px; font-size:15px; line-height:1.65; color:#718aad; }
        .login-form { display:flex; flex-direction:column; gap:23px; }
        .login-field-label { display:block; margin:0 0 9px; font-size:13px; font-weight:600; color:#152b4d; }
        .login-field-wrap { position:relative; }
        .login-field-icon { position:absolute; width:19px; height:19px; left:16px; top:50%; transform:translateY(-50%); color:#7189ad; pointer-events:none; }
        .login-input { display:block; width:100%; min-height:50px; padding:13px 16px 13px 48px; border:1px solid #d6e2f3; border-radius:9px; background:#ffffffb3; color:#152b4d; font:inherit; font-size:14px; transition:border-color .15s,box-shadow .15s; }
        .login-input::placeholder { color:#8fa4c3; }
        .login-input:focus { outline:none; border-color:#347de6; background:white; box-shadow:0 0 0 3px #e0edff; }
        .login-password { padding-right:54px; }
        .login-password-toggle { position:absolute; right:4px; top:50%; transform:translateY(-50%); display:flex; align-items:center; justify-content:center; width:44px; height:44px; border:0; border-radius:8px; background:transparent; color:#7189ad; cursor:pointer; }
        .login-password-toggle svg { width:19px; height:19px; }
        .login-password-toggle [hidden] { display:none; }
        .login-password-toggle:hover { color:#125fca; background:#eff5fd; }
        .login-password-toggle:focus-visible, .login-submit:focus-visible { outline:3px solid #76a8ef; outline-offset:3px; }
        .login-remember { display:inline-flex; align-items:center; gap:10px; width:fit-content; color:#29456d; font-size:12px; cursor:pointer; }
        .login-remember input { width:18px; height:18px; accent-color:#0960e6; cursor:pointer; }
        .login-submit { display:flex; align-items:center; justify-content:center; gap:15px; min-height:52px; margin-top:1px; border:0; border-radius:9px; background:linear-gradient(110deg,#0869ed,#0759d5); color:white; font:inherit; font-size:15px; font-weight:600; box-shadow:0 5px 14px #0d69e81a; transition:background .15s,box-shadow .15s; cursor:pointer; }
        .login-submit svg { width:20px; height:20px; }
        .login-submit:hover { background:linear-gradient(110deg,#065bd3,#074ebc); box-shadow:0 8px 20px #0d69e829; }
        .login-card-note { display:flex; align-items:center; justify-content:center; gap:12px; margin:27px 0 0; padding-top:22px; border-top:1px solid #e8eef8; color:#7a92b5; font-size:11px; line-height:1.6; text-align:center; }
        .login-card-note svg { width:23px; height:26px; flex-shrink:0; }
        .login-error { display:flex; align-items:flex-start; gap:9px; margin:0 0 20px; padding:12px; border:1px solid #f2cccc; border-radius:9px; background:#fff5f5; color:#b33d3d; font-size:12px; line-height:1.5; }
        .login-error svg { width:17px; height:17px; flex-shrink:0; }
        @media (min-width:1600px) { .login-card { max-width:676px; padding:44px; } .login-form-title { font-size:35px; } .login-logo { max-width:490px; } }
        @media (max-width:1100px) and (min-width:900px) { .login-main { padding:38px 28px; } .login-card { padding:30px; } .login-form-title { font-size:29px; } .login-hero { padding:28px; } }
        @media (max-width:899px) {
            .login-shell { display:block; }
            .login-hero { padding:25px 20px 44px; }
            .login-logo { width:128px; max-width:100%; max-height:none; }
            .login-brand-name { margin-top:9px; font-size:31px; letter-spacing:1.5px; }
            .login-brand-description { margin-top:5px; font-size:13px; }
            .login-main { padding:0 20px 30px; margin-top:-23px; background:transparent; overflow:visible; }
            .login-watermark { display:none; }
            .login-card { max-width:460px; padding:28px 25px; border-radius:19px; background:white; }
            .login-form-title { font-size:27px; letter-spacing:-.7px; }
            .login-form-intro { font-size:13px; margin-bottom:27px; }
            .login-form { gap:20px; }
            .login-input { font-size:16px; }
            .login-card-note { font-size:10px; margin-top:24px; padding-top:19px; gap:9px; }
            .login-card-note svg { width:20px; height:22px; }
        }
        @media (max-width:360px) { .login-main { padding-left:14px; padding-right:14px; } .login-card { padding:25px 20px; } .login-form-title { font-size:25px; } }
        @media (prefers-reduced-motion:reduce) { .sigep-login * { transition:none !important; } }
    </style>
</head>
<body class="sigep-login">
    <div class="login-shell">
        <aside class="login-hero" aria-label="Identificação do SIGEP">
            <div class="login-brand">
                <img class="login-logo" src="{{ asset('images/sigep-login-logo.png') }}" alt="Logótipo do SIGEP" width="1173" height="1341">
                <h1 class="login-brand-name">SIGEP</h1>
                <p class="login-brand-description">Sistema de Gestão Prisional</p>
            </div>
        </aside>
        <main class="login-main">
            <svg class="login-watermark" viewBox="0 0 560 680" fill="none" aria-hidden="true"><path d="M280 34C212 91 129 121 53 135v217c0 151 104 231 227 292 123-61 227-141 227-292V135C431 121 348 91 280 34Z" stroke="currentColor" stroke-width="28"/></svg>
            <section class="login-card" aria-labelledby="login-title">
                @include('auth.partials.login-form')
                <p class="login-card-note"><svg viewBox="0 0 24 28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 3 21 7v7c0 5-4 9-9 12-5-3-9-7-9-12V7l9-4Z"/></svg><span>Acesso restrito a utilizadores autorizados</span></p>
            </section>
        </main>
    </div>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        if (togglePassword && password) {
            togglePassword.addEventListener('click', () => {
                const reveal = password.type === 'password';
                password.type = reveal ? 'text' : 'password';
                togglePassword.setAttribute('aria-pressed', String(reveal));
                togglePassword.setAttribute('aria-label', reveal ? 'Ocultar palavra-passe' : 'Mostrar palavra-passe');
                togglePassword.querySelector('[data-eye-open]').hidden = reveal;
                togglePassword.querySelector('[data-eye-closed]').hidden = !reveal;
            });
        }
    </script>
</body>
</html>
