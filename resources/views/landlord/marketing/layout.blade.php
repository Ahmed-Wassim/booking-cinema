<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>@yield('title', 'CineBook') — CineBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @stack('head')
    <style>
        :root{--paper:#FAF8F4;--ink:#13232F;--navy:#13232F;--muted:#6C6A66;--red:#D85F4C;--line:#DDD7CE;--panel:#FFFFFF;--soft:#FBEAE7;}
        html[data-theme="dark"]{--paper:#101A22;--ink:#F2EFEA;--navy:#F2EFEA;--muted:#AAB4BC;--red:#E07A6A;--line:#2A3A46;--panel:#162530;--soft:#2A1E20;}
        *{box-sizing:border-box}
        body{margin:0;background:var(--paper);color:var(--ink);font-family:"Public Sans",sans-serif;line-height:1.5;transition:background .2s ease,color .2s ease}
        img{max-width:100%;display:block}
        a{color:inherit}
        .wrap{max-width:1200px;margin:0 auto;padding:28px 24px 72px}
        .top{display:grid;grid-template-columns:1fr auto;gap:20px;align-items:end;padding-bottom:18px;border-bottom:1px solid var(--line)}
        .brand{font-family:"Fraunces",serif;font-size:30px;font-weight:700;line-height:1;text-decoration:none;color:var(--ink)}
        .brand i{color:var(--red);font-style:normal}
        .nav{display:flex;gap:22px;font-size:14px;align-items:center;flex-wrap:wrap}
        .nav a{color:var(--muted);text-decoration:none;transition:color .15s ease}
        .nav a:hover,.nav a.active{color:var(--ink)}
        .btn{padding:13px 22px;font-size:14px;font-weight:500;text-decoration:none;border:1px solid var(--ink);display:inline-block;transition:background .15s ease,color .15s ease,border-color .15s ease}
        .btn-primary{background:var(--ink);color:var(--paper)}
        .btn-primary:hover{background:var(--red);border-color:var(--red);color:#fff}
        .btn-secondary{background:transparent;color:var(--ink)}
        .btn-secondary:hover{background:var(--ink);color:var(--paper)}
        .btn-accent{background:var(--red);border-color:var(--red);color:#fff}
        .theme-toggle{width:40px;height:40px;border:1px solid var(--line);background:transparent;color:var(--muted);display:inline-flex;align-items:center;justify-content:center;cursor:pointer;font-size:16px;padding:0}
        .theme-toggle:hover{color:var(--ink);border-color:var(--ink)}
        .eyebrow{font-size:13px;color:var(--muted);margin:0 0 20px}
        h1{font-family:"Fraunces",serif;font-size:clamp(46px,7vw,96px);line-height:.9;letter-spacing:-.05em;margin:0 0 28px;font-weight:500;max-width:960px}
        h1 em{font-style:italic;color:var(--red)}
        h2{font-family:"Fraunces",serif;font-size:clamp(30px,4vw,52px);line-height:1;letter-spacing:-.03em;margin:0 0 14px;font-weight:500}
        .lede{font-size:18px;color:var(--muted);max-width:560px;margin:0 0 26px}
        .section{padding:52px 0;border-bottom:1px solid var(--line)}
        .section-label{font-size:13px;color:var(--muted);margin:0 0 18px}
        .hero{padding:56px 0 28px}
        .hero-bottom{display:grid;grid-template-columns:1fr 1fr 1fr;gap:28px;border-top:1px solid var(--line);padding-top:22px;align-items:start}
        .photo{border:1px solid var(--line);overflow:hidden;height:420px;margin-top:34px}
        .photo img{width:100%;height:100%;object-fit:cover;filter:saturate(.6)}
        .film-strip{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;padding:18px 0 30px;border-bottom:1px solid var(--line)}
        .film-still{margin:0;min-width:0}
        .film-still img{display:block;width:100%;aspect-ratio:2/3;object-fit:cover;background:var(--soft)}
        .film-still figcaption{padding-top:8px;font-size:12px;line-height:1.35;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .features{display:grid;grid-template-columns:repeat(3,1fr);gap:0}
        .feature{padding:0 28px 0 0;margin-right:28px;border-right:1px solid var(--line)}
        .feature:last-child{border-right:0;margin-right:0;padding-right:0}
        .feature-num{font-size:13px;color:var(--red);margin-bottom:14px}
        .feature h3{font-family:"Fraunces",serif;font-size:28px;margin:0 0 10px;font-weight:500}
        .feature p{margin:0;color:var(--muted);font-size:15px;max-width:300px}
        .split{display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:center}
        .split .shot{border:1px solid var(--line);height:360px;overflow:hidden}
        .split .shot img{width:100%;height:100%;object-fit:cover;filter:saturate(.55)}
        .journey{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
        .journey-card{background:var(--panel);border:1px solid var(--line);padding:28px 24px;position:relative;overflow:hidden}
        .journey-card:before{content:"";position:absolute;top:-30px;right:-30px;width:110px;height:110px;border-radius:50%;background:rgba(216,95,76,.08)}
        .journey-icon{width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:18px;background:var(--soft);color:var(--red)}
        .journey-card:nth-child(2) .journey-icon{background:#EEF4FB;color:#2B5EA7}
        .journey-card:nth-child(3) .journey-icon{background:#EEF6F0;color:#4E7A5A}
        .journey-card:nth-child(4) .journey-icon{background:#FBF4E6;color:#B07A2A}
        html[data-theme="dark"] .journey-card:nth-child(2) .journey-icon{background:#1D2A36;color:#7FA9DF}
        html[data-theme="dark"] .journey-card:nth-child(3) .journey-icon{background:#1C2A22;color:#8BC09A}
        html[data-theme="dark"] .journey-card:nth-child(4) .journey-icon{background:#2A261D;color:#E0B86A}
        .journey-num{font-size:12px;font-weight:600;color:var(--muted);margin-bottom:10px;letter-spacing:.04em}
        .journey-card h3{font-family:"Fraunces",serif;font-size:28px;margin:0 0 10px;font-weight:500;line-height:1.05}
        .journey-card p{margin:0;color:var(--muted);font-size:15px;max-width:240px}
        .journey-arrow{margin-top:18px;font-size:13px;color:var(--ink);font-weight:500}
        .joy-banner{margin-top:28px;padding:22px 24px;border:1px solid var(--line);background:linear-gradient(135deg,var(--panel) 0%,var(--soft) 100%);display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap}
        .joy-banner p{margin:0;font-size:16px;color:var(--muted)}
        .joy-banner strong{font-family:"Fraunces",serif;font-size:24px;font-weight:500;color:var(--ink)}
        .stats{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--line);background:var(--panel)}
        .stat{padding:22px;border-right:1px solid var(--line)}
        .stat:last-child{border-right:0}
        .stat-value{font-family:"Fraunces",serif;font-size:36px;line-height:1;margin-bottom:8px}
        .stat-label{font-size:13px;color:var(--muted)}
        .plans{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
        .plan{border:1px solid var(--line);background:var(--panel);padding:28px;display:flex;flex-direction:column}
        .plan.featured{border-color:var(--ink);box-shadow:inset 0 3px 0 var(--red)}
        .plan-name{font-family:"Fraunces",serif;font-size:30px;margin:0 0 10px}
        .plan-price{font-size:38px;font-weight:600;margin-bottom:6px}
        .plan-price small{font-size:15px;color:var(--muted);font-weight:400}
        .plan-desc{color:var(--muted);font-size:14px;margin:0 0 20px}
        .plan ul{list-style:none;padding:0;margin:0 0 24px;flex:1}
        .plan li{padding:10px 0;border-top:1px solid var(--line);font-size:14px}
        .cta{display:flex;justify-content:space-between;gap:24px;align-items:end;flex-wrap:wrap}
        .cta p{max-width:520px;color:var(--muted);font-size:17px}
        .footer{padding-top:28px;display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;font-size:14px;color:var(--muted)}
        .signup-path{max-width:980px}
        .signup-path svg{width:100%;height:auto;display:block}
        .signup-path text{text-decoration:none;pointer-events:none}
        .journey-steps-mobile{display:none;margin-top:24px}
        .journey-step{display:flex;gap:16px;padding:18px 0;border-bottom:1px solid var(--line)}
        .journey-step:last-child{border-bottom:0}
        .journey-step-n{width:34px;height:34px;border-radius:50%;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;color:var(--red);font-weight:600;flex:0 0 auto;background:var(--panel)}
        .journey-step h3{font-family:"Fraunces",serif;font-size:24px;margin:0 0 4px;font-weight:500}
        .journey-step p{margin:0;color:var(--muted);font-size:15px}
        @media(max-width:900px){.hero-bottom,.features,.split,.steps,.journey,.stats,.plans{grid-template-columns:1fr}.film-strip{grid-template-columns:repeat(3,minmax(0,1fr))}.feature{border-right:0;border-bottom:1px solid var(--line);padding:0 0 20px;margin:0 0 20px}.feature:last-child{border-bottom:0;margin-bottom:0;padding-bottom:0}.stat{border-right:0;border-bottom:1px solid var(--line)}.stat:last-child{border-bottom:0}.signup-path{display:none}.journey-steps-mobile{display:block}}
    </style>
    <script>
        (function () {
            var saved = localStorage.getItem('landlord-theme');
            if (saved) document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
</head>
<body>
<div class="wrap">
    <header class="top">
        <a class="brand" href="{{ route('landing') }}">Cine<i>Book</i></a>
        <nav class="nav">
            <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Home</a>
            <a href="{{ route('landing.features') }}" class="{{ request()->routeIs('landing.features') ? 'active' : '' }}">Features</a>
            <a href="{{ route('landing.pricing') }}" class="{{ request()->routeIs('landing.pricing') ? 'active' : '' }}">Pricing</a>
            <a href="{{ route('landlord.login') }}">Staff login</a>
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Toggle dark mode">
                <span id="themeIcon">☾</span>
            </button>
            <a class="btn btn-primary" href="{{ route('register') }}" style="padding:10px 18px">Get started</a>
        </nav>
    </header>

    @yield('content')

    <footer class="footer">
        <div>CineBook — cinema booking platform</div>
        <div>Built for cinema operators</div>
    </footer>
</div>
<script>
    (function () {
        var btn = document.getElementById('themeToggle');
        var icon = document.getElementById('themeIcon');
        function current() { return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light'; }
        function apply(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('landlord-theme', theme);
            if (icon) icon.textContent = theme === 'dark' ? '☀' : '☾';
        }
        apply(current());
        if (btn) btn.addEventListener('click', function () { apply(current() === 'dark' ? 'light' : 'dark'); });
    })();
</script>
</body>
</html>
