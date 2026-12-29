<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- AdSense: samo potvrda vlasništva; oglasi se prikazuju na sadržajnim stranicama (alati, novosti, vodiči) --}}
    <meta name="google-adsense-account" content="ca-pub-3054841074530422">

    <title>plačko.app — Fakturiranje i računovodstvo za obrtnike u Hrvatskoj</title>
    <meta name="description" content="plačko.app je moderna web aplikacija za izdavanje računa, fiskalizaciju, eRačun (UBL 2.1), praćenje pretplata i porezne obrasce za paušalne obrtnike i male tvrtke u Hrvatskoj.">
    <meta name="keywords" content="fakturiranje, računi, obrtnik, paušalni obrtnik, fiskalizacija, eRačun, UBL 2.1, PO-SD, IRA, Hrvatska, računovodstvo">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://plačko.app/">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://plačko.app/">
    <meta property="og:title" content="plačko.app — Fakturiranje za obrtnike u Hrvatskoj">
    <meta property="og:description" content="Računi, fiskalizacija, eRačun, pretplate i porezni obrasci. Sve na jednom mjestu, jednostavno i brzo.">
    <meta property="og:image" content="/img/placko-icon.svg">
    <meta property="og:locale" content="hr_HR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="plačko.app — Fakturiranje za obrtnike">
    <meta name="twitter:description" content="Računi, fiskalizacija, eRačun i porezni obrasci za hrvatske obrtnike.">

    <!-- Favicon -->
    <link rel="icon" href="/img/placko-icon.svg" type="image/svg+xml">

    <!-- PWA -->
    @include('partials.pwa-head')

    <!-- Schema.org -->
    <script type="application/ld+json">
    @verbatim
    {
        "@context": "https://schema.org",
        "@type": "SoftwareApplication",
        "name": "plačko.app",
        "description": "Aplikacija za fakturiranje, fiskalizaciju i računovodstvo za paušalne obrtnike i male tvrtke u Hrvatskoj.",
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web",
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "EUR"
        },
        "url": "https://plačko.app",
        "inLanguage": "hr"
    }
    @endverbatim
    </script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --p:      #2ba99b;
            --pd:     #1f8a7e;
            --pl:     #d1f5f0;
            --acc:    #7ef0a0;
            --text:   #162433;
            --muted:  #4b5563;
            --light:  #8da4a0;
            --bg:     #f7fafa;
            --white:  #ffffff;
            --border: #e2ece9;
            --radius: 16px;
            --shadow: 0 2px 16px rgba(43,169,155,.10);
            --shadow-lg: 0 8px 40px rgba(43,169,155,.16);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        img { display: block; }

        /* ── NAVIGATION ─────────────────────────────────── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(247,250,250,.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            padding: 0 6%;
            display: flex; align-items: center; justify-content: space-between;
            height: 66px;
        }
        .nav-logo img { height: 32px; }
        .nav-links { display: flex; align-items: center; gap: 10px; }
        .nav-link {
            padding: 7px 16px; color: var(--muted);
            font-size: 14px; font-weight: 500;
            border-radius: 8px; transition: color .2s;
        }
        .nav-link:hover { color: var(--p); }
        .btn-nav-outline {
            padding: 7px 18px; border: 1.5px solid var(--border);
            color: var(--text); border-radius: 9px; font-weight: 600;
            font-size: 14px; transition: all .2s;
        }
        .btn-nav-outline:hover { border-color: var(--p); color: var(--p); }
        .btn-nav-solid {
            padding: 8px 20px; background: var(--p); color: white;
            border-radius: 9px; font-weight: 600; font-size: 14px;
            box-shadow: 0 2px 10px rgba(43,169,155,.35);
            transition: all .2s;
        }
        .btn-nav-solid:hover { background: var(--pd); transform: translateY(-1px); }

        /* ── HERO ───────────────────────────────────────── */
        .hero {
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-align: center;
            padding: 120px 6% 80px;
            background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(43,169,155,.13) 0%, transparent 70%),
                        radial-gradient(ellipse 60% 50% at 90% 80%, rgba(150,240,112,.10) 0%, transparent 70%),
                        var(--bg);
            position: relative; overflow: hidden;
        }
        /* Valovi u kutovima (kao na promotivnom banneru), namjerno blagi da ne odvlače od naslova */
        .hero-bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; }
        .hero-bg svg { width: 100%; height: 100%; display: block; }
        .hero > *:not(.hero-bg):not(.hero-deko) { position: relative; z-index: 1; }

        /* Plutajuće kartice (fakturiranje, skladište, radnici...): blijede, sa strane, samo kad ima mjesta */
        .hero-deko { position: absolute; inset: 0; z-index: 0; pointer-events: none; display: none; }
        @@media (min-width: 1280px) { .hero-deko { display: block; } }
        .deko {
            position: absolute; display: flex; align-items: center; gap: 12px;
            padding: 12px 18px 12px 12px; border-radius: 16px;
            background: rgba(255,255,255,.72); border: 1px solid rgba(226,236,233,.9);
            box-shadow: 0 10px 30px rgba(22,36,51,.06); backdrop-filter: blur(4px);
            opacity: .78; transform: rotate(var(--r, 0deg));
            animation: deko-plovi 7s ease-in-out infinite; animation-delay: var(--d, 0s);
        }
        .deko-ico {
            width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: var(--deko-poz); color: var(--deko-boja);
        }
        .deko-ico svg { width: 20px; height: 20px; }
        .deko-tekst { display: flex; flex-direction: column; text-align: left; line-height: 1.25; }
        .deko-tekst b { font-size: 13px; font-weight: 800; color: var(--text); }
        .deko-tekst small { font-size: 11.5px; color: var(--muted); margin-top: 2px; }
        .deko-l1 { left: 7%;  top: 24%; --r: -4deg; --d: 0s; }
        .deko-l2 { left: 4%;  top: 50%; --r: 3deg;  --d: -2.3s; }
        .deko-l3 { left: 9%;  top: 74%; --r: -2deg; --d: -4.6s; }
        .deko-d1 { right: 7%; top: 22%; --r: 4deg;  --d: -1.2s; }
        .deko-d2 { right: 4%; top: 48%; --r: -3deg; --d: -3.5s; }
        .deko-d3 { right: 9%; top: 72%; --r: 2deg;  --d: -5.8s; }
        @@keyframes deko-plovi {
            0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); }
            50%      { transform: translateY(-10px) rotate(var(--r, 0deg)); }
        }
        @@media (prefers-reduced-motion: reduce) { .deko { animation: none; } }
        @@media (max-width: 640px) { .hero-bg { opacity: .7; } }

        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--pl); color: var(--pd);
            font-size: 12.5px; font-weight: 700; letter-spacing: .5px;
            padding: 5px 16px; border-radius: 99px; margin-bottom: 28px;
        }
        .hero-najava {
            display: inline-flex; align-items: center; gap: 10px; flex-wrap: wrap; justify-content: center;
            background: #0f3d3a; color: #fff; text-decoration: none;
            font-size: 13.5px; font-weight: 600; padding: 7px 8px 7px 16px; border-radius: 99px;
            margin: 0 auto 14px; box-shadow: 0 6px 20px rgba(15,61,58,.25); transition: transform .15s;
        }
        .hero-najava:hover { transform: translateY(-1px); }
        @media (max-width: 600px) { .hero-najava { border-radius: 16px; padding: 10px 14px; font-size: 13px; } }
        .hero-najava b { color: #96f070; }
        .hero-najava .vise { background: rgba(255,255,255,.14); padding: 3px 12px; border-radius: 99px; white-space: nowrap; }
        .hero-najava-wrap { display: flex; flex-direction: column; align-items: center; }
        .eracun-lista { list-style: none; margin: 0 0 24px; padding: 0; position: relative; z-index: 1; }
        .eracun-lista li { color: #e6fffb; font-size: .95rem; line-height: 1.6; padding-left: 26px; position: relative; margin-bottom: 8px; }
        .eracun-lista li::before { content: '✓'; position: absolute; left: 0; color: #96f070; font-weight: 800; }
        .eracun-card a.eracun-vise { color: #96f070; font-weight: 700; text-decoration: none; position: relative; z-index: 1; }
        .eracun-card a.eracun-vise:hover { text-decoration: underline; }
        .hero-eyebrow-dot {
            width: 7px; height: 7px; background: var(--p);
            border-radius: 50%; animation: pulse 2.2s ease-in-out infinite;
        }
        @@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.8)} }

        .hero-icon {
            width: 96px; height: 96px; margin: 0 auto 32px;
            filter: drop-shadow(0 10px 28px rgba(43,169,155,.32));
            animation: float 5s ease-in-out infinite;
        }
        @@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }

        h1 {
            font-size: clamp(2.4rem, 5.5vw, 3.8rem);
            font-weight: 900; line-height: 1.1;
            letter-spacing: -1.5px; margin-bottom: 22px;
            color: var(--text);
        }
        h1 em {
            font-style: normal;
            background: linear-gradient(135deg, var(--p) 0%, #52d4b0 50%, var(--acc) 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-sub {
            font-size: clamp(1rem, 2vw, 1.18rem);
            color: var(--muted); max-width: 580px; margin: 0 auto 40px;
            line-height: 1.75;
        }
        .hero-cta {
            display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .btn-primary {
            padding: 14px 34px; background: var(--p); color: white;
            border-radius: 12px; font-size: 16px; font-weight: 700;
            box-shadow: 0 4px 22px rgba(43,169,155,.42);
            transition: all .25s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary:hover { background: var(--pd); transform: translateY(-2px); box-shadow: 0 8px 32px rgba(43,169,155,.48); }
        .btn-ghost {
            padding: 14px 34px; background: var(--white); color: var(--text);
            border: 1.5px solid var(--border); border-radius: 12px;
            font-size: 16px; font-weight: 600; transition: all .25s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-ghost:hover { border-color: var(--p); color: var(--p); transform: translateY(-2px); }

        /* Mobilne aplikacije: Android = Google Play (app.placko.mobile), iPhone još uskoro. Bez službenih Google Play / App Store oznaka. */
        .hero-apps { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 48px; }
        .hero-app {
            display: inline-flex; align-items: center; gap: 10px; text-align: left;
            padding: 9px 14px; border-radius: 12px; border: 1.5px dashed var(--border);
            background: var(--white); color: var(--muted); cursor: not-allowed; user-select: none;
        }
        .hero-app svg { width: 24px; height: 24px; flex-shrink: 0; }
        .hero-app-mali { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: .8px; color: var(--light); line-height: 1.2; }
        .hero-app-ime { display: block; font-size: 14px; font-weight: 700; color: var(--text); line-height: 1.2; }
        a.hero-app {
            border-style: solid; border-color: var(--p); color: var(--text);
            cursor: pointer; user-select: auto; text-decoration: none; transition: transform .15s, box-shadow .15s;
        }
        a.hero-app:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.08); }
        a.hero-app svg { color: var(--p); }
        .hero-app-preuzmi {
            margin-left: 4px; padding: 2px 8px; border-radius: 99px;
            background: var(--p); color: #fff;
            font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .6px;
        }
        .hero-app-uskoro {
            margin-left: 4px; padding: 2px 8px; border-radius: 99px;
            background: var(--pl); color: var(--pd);
            font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .6px;
        }

        .hero-trust {
            display: flex; align-items: center; gap: 24px;
            justify-content: center; flex-wrap: wrap;
            font-size: 13px; color: var(--light);
        }
        .hero-trust-item { display: flex; align-items: center; gap: 6px; }
        .hero-trust-item span { color: var(--p); font-size: 15px; }

        /* ── STATS ──────────────────────────────────────── */
        .stats-bar {
            background: var(--white);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 28px 6%;
        }
        .stats-inner {
            max-width: 960px; margin: 0 auto;
            display: flex; justify-content: space-around;
            gap: 24px; flex-wrap: wrap;
        }
        .stat { text-align: center; }
        .stat-num {
            font-size: 2rem; font-weight: 900; color: var(--p); line-height: 1;
            margin-bottom: 4px;
        }
        .stat-label { font-size: .83rem; color: var(--muted); font-weight: 500; }

        /* ── SECTIONS ───────────────────────────────────── */
        section { padding: 88px 6%; }
        .section-inner { max-width: 1120px; margin: 0 auto; }
        .section-tag {
            display: inline-block; background: var(--pl); color: var(--pd);
            font-size: 12px; font-weight: 700; letter-spacing: 1px;
            text-transform: uppercase; padding: 4px 14px; border-radius: 99px;
            margin-bottom: 16px;
        }
        .section-title {
            font-size: clamp(1.7rem, 3.5vw, 2.5rem);
            font-weight: 850; letter-spacing: -.5px; margin-bottom: 14px;
        }
        .section-sub {
            color: var(--muted); font-size: 1.05rem;
            max-width: 560px; line-height: 1.7;
        }
        .section-header { margin-bottom: 56px; }
        .section-header.center { text-align: center; }
        .section-header.center .section-sub { margin: 0 auto; }

        /* ── FEATURES GRID ──────────────────────────────── */
        .features-bg { background: var(--white); }
        .features-grid {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: calc((100% - 48px) / 3);
            gap: 24px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 8px 2px 16px;
            margin: -8px -2px -16px;
        }
        .features-grid::-webkit-scrollbar { display: none; }
        .features-grid > .feature-card { scroll-snap-align: start; }
        @media (max-width: 980px) { .features-grid { grid-auto-columns: calc((100% - 24px) / 2); } }
        @media (max-width: 640px) { .features-grid { grid-auto-columns: 100%; } }
        .klizac { position: relative; }
        .klizac-strelica {
            position: absolute; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--border);
            background: var(--white); color: var(--p); box-shadow: var(--shadow-lg);
            display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 2;
            transition: background .2s, color .2s;
        }
        .klizac-strelica:hover { background: var(--p); color: #fff; }
        .klizac-strelica svg { width: 20px; height: 20px; }
        .klizac-strelica.lijevo { left: -22px; }
        .klizac-strelica.desno { right: -22px; }
        @media (max-width: 980px) { .klizac-strelica { display: none; } }
        .klizac-tocke { display: flex; justify-content: center; gap: 8px; margin-top: 28px; }
        .klizac-tocke button {
            width: 10px; height: 10px; border-radius: 99px; border: 0; padding: 0; cursor: pointer;
            background: var(--p); opacity: .25; transition: width .3s, opacity .3s;
        }
        .klizac-tocke button[aria-current="true"] { width: 32px; opacity: 1; }
        .feature-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px 28px;
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(43,169,155,.3);
        }
        .feature-icon-wrap {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--pl); display: flex; align-items: center;
            justify-content: center; font-size: 24px; margin-bottom: 20px;
        }
        .feature-icon-wrap svg { width: 26px; height: 26px; color: var(--p); stroke-width: 1.7; }
        .feature-card h3 {
            font-size: 1.05rem; font-weight: 750; margin-bottom: 10px;
        }
        .feature-card p { color: var(--muted); font-size: .92rem; line-height: 1.7; }
        .feature-card .feature-tag {
            display: inline-block; margin-top: 16px;
            font-size: 11px; font-weight: 700; letter-spacing: .5px;
            text-transform: uppercase; color: var(--p); background: var(--pl);
            padding: 3px 10px; border-radius: 99px;
        }
        .feature-card.uskoro { border-style: dashed; }
        .feature-card .feature-tag.uskoro { color: #b45309; background: #fef3c7; }
        .plan-features .uskoro-oznaka {
            font-size: 10px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase;
            color: #b45309; background: #fef3c7; padding: 1px 7px; border-radius: 99px; margin-left: 4px;
        }

        /* ── HOW IT WORKS ───────────────────────────────── */
        .how-bg { background: var(--bg); }
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 40px; position: relative;
        }
        .step { text-align: center; position: relative; }
        .step-num {
            width: 60px; height: 60px; border-radius: 50%;
            background: linear-gradient(135deg, var(--p), #52d4b0);
            color: white; font-size: 1.5rem; font-weight: 900;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 4px 16px rgba(43,169,155,.35);
        }
        .step h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 10px; }
        .step p { color: var(--muted); font-size: .92rem; line-height: 1.7; }

        /* ── ERACUN ─────────────────────────────────────── */
        .eracun-section { background: var(--white); }
        .eracun-card {
            background: linear-gradient(135deg, var(--text) 0%, #1a4a44 100%);
            border-radius: 24px;
            padding: 64px 56px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 48px; align-items: center;
            position: relative; overflow: hidden;
        }
        .eracun-card::before {
            content: '';
            position: absolute; top: -80px; right: -80px;
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(43,169,155,.3) 0%, transparent 70%);
            pointer-events: none;
        }
        .eracun-card::after {
            content: '';
            position: absolute; bottom: -60px; left: 30%;
            width: 240px; height: 240px;
            background: radial-gradient(circle, rgba(150,240,112,.15) 0%, transparent 70%);
            pointer-events: none;
        }
        .eracun-badge-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.12); color: #a7f3d0;
            font-size: 11.5px; font-weight: 700; letter-spacing: 1px;
            text-transform: uppercase; padding: 5px 14px; border-radius: 99px;
            margin-bottom: 20px; position: relative; z-index: 1;
        }
        .eracun-card h2 {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 850; color: white; margin-bottom: 16px;
            position: relative; z-index: 1;
        }
        .eracun-card p {
            color: #a7f3d0; font-size: .98rem; line-height: 1.75;
            max-width: 500px; margin-bottom: 28px;
            position: relative; z-index: 1;
        }
        .eracun-features-list {
            display: flex; flex-wrap: wrap; gap: 10px;
            position: relative; z-index: 1;
        }
        .eracun-chip {
            background: rgba(255,255,255,.1); color: white;
            border: 1px solid rgba(255,255,255,.2);
            font-size: 13px; font-weight: 600; padding: 6px 14px;
            border-radius: 8px;
        }
        .eracun-date-box {
            background: rgba(255,255,255,.08);
            border: 1.5px solid rgba(255,255,255,.15);
            border-radius: 20px; padding: 32px 40px;
            text-align: center; flex-shrink: 0;
            position: relative; z-index: 1;
        }
        .eracun-date-box .year {
            font-size: 3.5rem; font-weight: 900; color: white; line-height: 1;
        }
        .eracun-date-box .quarter {
            font-size: 1rem; font-weight: 700;
            background: linear-gradient(90deg, var(--p), var(--acc));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; margin-top: 6px;
        }
        .eracun-date-box .label {
            font-size: .82rem; color: #7dd8d1; margin-top: 4px;
        }
        .progress-wrap { margin-top: 28px; position: relative; z-index: 1; }
        .progress-meta {
            display: flex; justify-content: space-between;
            font-size: .8rem; color: #7dd8d1; margin-bottom: 8px;
        }
        .progress-track { background: rgba(255,255,255,.12); border-radius: 99px; height: 5px; }
        .progress-fill {
            background: linear-gradient(90deg, var(--p), var(--acc));
            border-radius: 99px; height: 5px; width: 55%;
            position: relative;
        }
        .progress-fill::after {
            content: '';
            position: absolute; right: -1px; top: 50%;
            transform: translateY(-50%);
            width: 11px; height: 11px; border-radius: 50%;
            background: var(--acc);
            box-shadow: 0 0 8px rgba(150,240,112,.6);
        }

        /* ── PRICING ────────────────────────────────────── */
        .pricing-bg { background: var(--bg); }
        .plans {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px; align-items: stretch;
        }
        .plan {
            background: var(--white); border: 1.5px solid var(--border);
            border-radius: 20px; padding: 32px 28px;
            transition: transform .2s, box-shadow .2s;
            display: flex; flex-direction: column;
        }
        .plan:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
        .plan.featured {
            border-color: var(--p);
            background: var(--white);
            box-shadow: 0 4px 32px rgba(43,169,155,.16);
            position: relative;
        }
        .plan-badge {
            position: absolute; top: -14px; left: 50%; transform: translateX(-50%);
            background: linear-gradient(135deg, var(--p), #52d4b0);
            color: white; font-size: 11.5px; font-weight: 700;
            letter-spacing: .5px; padding: 4px 16px; border-radius: 99px;
            white-space: nowrap;
        }
        .plan-name {
            font-size: .8rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: var(--light); margin-bottom: 10px;
        }
        .plan.featured .plan-name { color: var(--p); }
        .plan-price {
            font-size: 2.4rem; font-weight: 900; line-height: 1;
            margin-bottom: 4px; color: var(--text);
        }
        .plan-price sub {
            font-size: 1rem; font-weight: 400; color: var(--muted);
            vertical-align: baseline;
        }
        .plan-anchor-price { font-size: .8rem; color: var(--light); margin-bottom: 4px; }
        .plan-yearly { font-size: .88rem; color: var(--ink, #1f2937); margin: 2px 0 6px; }
        .plan-yearly strong { font-weight: 700; }
        .plan-yearly .gratis { display: inline-block; margin-left: 4px; padding: 1px 8px; border-radius: 999px; background: #e3f6f3; color: #1f7a6f; font-size: .75rem; font-weight: 700; }
        .plan-desc { color: var(--muted); font-size: .88rem; margin: 10px 0 22px; min-height: 5.7em; }
        .plan-includes { display: inline-block; margin-top: 6px; font-size: .75rem; font-weight: 700; color: var(--pd); background: var(--pl); padding: 3px 10px; border-radius: 99px; }
        .plan .plan-features { flex: 1; }
        .plan-divider { height: 1px; background: var(--border); margin-bottom: 22px; }
        .plan-features { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .plan-features li {
            font-size: .9rem; display: flex; align-items: flex-start; gap: 10px;
            line-height: 1.45;
        }
        .plan-features li .check { color: var(--p); font-weight: 700; flex-shrink: 0; margin-top: 1px; }
        .plan-features li .cross { color: #d1d5db; flex-shrink: 0; margin-top: 1px; }
        .plan-features li.no { color: #9ca3af; }
        .plan-features li.plan-ads { color: #92400e; font-weight: 600; }
        .plan-features li .ad-mark { flex-shrink: 0; margin-top: 1px; font-size: .62rem; font-weight: 800; letter-spacing: .04em; color: #92400e; background: #fef3c7; border: 1px solid #fcd34d; border-radius: 4px; padding: 1px 4px; line-height: 1.3; }
        .plan-cta {
            display: block; text-align: center; margin-top: 28px;
            padding: 12px; border-radius: 10px; font-weight: 700; font-size: .95rem;
            transition: all .2s;
        }
        .plan-cta-outline {
            border: 1.5px solid var(--border); color: var(--text);
        }
        .plan-cta-outline:hover { border-color: var(--p); color: var(--p); }
        .plan-cta-solid {
            background: var(--p); color: white;
            box-shadow: 0 3px 14px rgba(43,169,155,.38);
        }
        .plan-cta-solid:hover { background: var(--pd); transform: translateY(-1px); }
        .pricing-legal-note {
            max-width: 680px; margin: 20px auto 0; text-align: center;
            font-size: .8rem; color: var(--light); line-height: 1.5;
        }
        .price-table-download {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: .85rem; font-weight: 700; color: var(--p);
        }
        .price-table-download:hover { text-decoration: underline; }
        .price-table-updated { margin-top: 24px; text-align: center; font-size: .8rem; color: var(--light); }

        /* ── BROJKE ─────────────────────────────────────── */
        .brojke {
            padding: 88px 6%;
            background: radial-gradient(ellipse 70% 80% at 50% 0%, rgba(43,169,155,.10) 0%, transparent 70%), var(--bg);
        }
        .brojke-inner { max-width: 1180px; margin: 0 auto; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; }
        @@media (max-width: 1100px) { .brojke-inner { grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: 820px; } }
        .brojka {
            position: relative; overflow: hidden; background: var(--white);
            border: 1px solid var(--border); border-radius: 22px; padding: 34px 30px 30px;
            box-shadow: 0 2px 16px rgba(43,169,155,.08); transition: transform .25s, box-shadow .25s;
        }
        .brojka::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 4px; background: linear-gradient(90deg, var(--p), #52d4b0, var(--acc)); }
        .brojka::after {
            content: ""; position: absolute; right: -60px; bottom: -60px; width: 180px; height: 180px; border-radius: 50%;
            background: radial-gradient(circle, rgba(82,212,176,.18) 0%, transparent 70%);
        }
        .brojka:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(43,169,155,.16); }
        .brojka-ico {
            width: 52px; height: 52px; border-radius: 15px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: center; color: #fff;
            background: linear-gradient(135deg, var(--p), #52d4b0); box-shadow: 0 6px 18px rgba(43,169,155,.32);
        }
        .brojka-ico svg { width: 26px; height: 26px; }
        .brojka-num {
            font-size: clamp(2.4rem, 4.5vw, 3.2rem); font-weight: 900; line-height: 1; letter-spacing: -1.5px;
            font-variant-numeric: tabular-nums; color: var(--text);
        }
        .brojka-num span { background: linear-gradient(135deg, var(--p), #52d4b0); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
        .brojka-label { margin-top: 10px; font-size: 1.05rem; font-weight: 800; color: var(--text); }
        .brojka-opis { margin-top: 4px; font-size: .9rem; color: var(--muted); line-height: 1.55; position: relative; z-index: 1; }
        @@media (max-width: 860px) { .brojke-inner { grid-template-columns: 1fr; max-width: 440px; } .brojke { padding: 64px 6%; } }


        /* ── PARTNERI (ON-CLICK + AgroLog, kao na agro-log.app) ── */
        .partneri { padding: 72px 6%; background: var(--bg); }
        .partneri-inner { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
        .partner {
            background: var(--white); border: 1px solid var(--border); border-radius: 22px; padding: 32px;
            display: flex; flex-direction: column; gap: 18px; box-shadow: 0 2px 16px rgba(43,169,155,.08);
            transition: transform .25s, box-shadow .25s;
        }
        .partner:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(43,169,155,.16); }
        .partner img { height: 38px; width: auto; align-self: flex-start; }
        .partner h3 { font-size: 1.15rem; font-weight: 800; color: var(--text); margin-bottom: 6px; }
        .partner p { font-size: .95rem; color: var(--muted); line-height: 1.6; }
        .partner ul { list-style: none; display: flex; flex-wrap: wrap; gap: 8px; }
        .partner li { font-size: .8rem; font-weight: 700; color: var(--pd); background: var(--pl); border-radius: 999px; padding: 4px 12px; }
        .partner .btn-partner {
            margin-top: auto; align-self: flex-start; padding: 11px 22px; border-radius: 12px; font-weight: 800; font-size: 15px;
            background: var(--text); color: #fff; transition: background .2s;
        }
        .partner .btn-partner:hover { background: #0b1520; }
        @@media (max-width: 860px) { .partneri-inner { grid-template-columns: 1fr; max-width: 520px; } .partneri { padding: 56px 6%; } }

        /* ── FINAL CTA ──────────────────────────────────── */
        .cta-section { background: var(--bg); }
        .cta-card {
            background: linear-gradient(135deg, var(--p) 0%, #52d4b0 50%, #7ef0a0 100%);
            border-radius: 24px; padding: 64px 48px;
            text-align: center;
        }
        .cta-card h2 {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 900; color: white; margin-bottom: 16px;
            letter-spacing: -.5px;
        }
        .cta-card p { color: rgba(255,255,255,.85); font-size: 1.05rem; margin-bottom: 36px; }
        .btn-cta {
            padding: 15px 40px; background: white; color: var(--pd);
            border-radius: 12px; font-size: 17px; font-weight: 800;
            box-shadow: 0 4px 24px rgba(0,0,0,.15);
            transition: all .25s; display: inline-block;
        }
        .btn-cta:hover { transform: translateY(-3px); box-shadow: 0 10px 36px rgba(0,0,0,.2); }

        /* ── FOOTER ─────────────────────────────────────── */
        footer {
            background: var(--text);
            padding: 56px 6% 32px;
        }
        .footer-inner {
            max-width: 1120px; margin: 0 auto;
        }
        .footer-top {
            display: grid;
            grid-template-columns: 1.8fr 1fr 1fr 1fr;
            gap: 40px; margin-bottom: 48px;
        }
        .footer-brand img { height: 28px; margin-bottom: 16px; filter: brightness(0) invert(1) opacity(.7); }
        .footer-brand p { color: #7dd8d1; font-size: .88rem; line-height: 1.7; max-width: 260px; }
        .footer-col h4 {
            color: white; font-size: .85rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .8px;
            margin-bottom: 16px;
        }
        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .footer-col ul li a {
            color: #7dd8d1; font-size: .88rem; transition: color .2s;
        }
        .footer-col ul li a:hover { color: white; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.08);
            padding-top: 24px;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 12px;
        }
        .footer-bottom p { color: #4b7772; font-size: .83rem; }
        .footer-bottom a { color: #7dd8d1; }
        .footer-bottom a:hover { color: white; }
        .footer-hr-badge {
            display: flex; flex-direction: column; align-items: flex-end; gap: 2px;
            color: #4b7772; font-size: .83rem;
        }
        .footer-hr-badge a { text-decoration: none; }

        /* ── RESPONSIVE ─────────────────────────────────── */
        @@media (max-width: 900px) {
            .eracun-card { grid-template-columns: 1fr; }
            .eracun-date-box { display: none; }
            .footer-top { grid-template-columns: 1fr 1fr; }
        }
        @@media (max-width: 640px) {
            nav { padding: 0 4%; }
            .nav-link { display: none; }
            section { padding: 64px 4%; }
            .eracun-card { padding: 36px 28px; }
            .cta-card { padding: 44px 24px; }
            .footer-top { grid-template-columns: 1fr; gap: 28px; }
            .footer-bottom { flex-direction: column; text-align: center; }
            .footer-hr-badge { align-items: center; }
        }
    </style>
@if (\App\Support\Aplikacija::bezRegistracije())
{{-- iPhone/iPad aplikacija: bez registracije (App Store 3.1.1) – poveznice na registraciju se ne prikazuju --}}
<style>a[href="/admin/register"],a[href$="/admin/register"]{display:none!important}</style>
@endif
</head>
<body>

<!-- ══ NAVIGATION ═════════════════════════════════════ -->
<nav>
    <a href="/" class="nav-logo">
        <img src="/img/placko-logo.svg" alt="plačko.app">
    </a>
    <div class="nav-links">
        <a href="#znacajke" class="nav-link">Značajke</a>
        @unless (\App\Support\Aplikacija::bezCijena())<a href="#cijene" class="nav-link">Cijene</a>@endunless
        <a href="/alati" class="nav-link">Alati</a>
        <a href="/novosti" class="nav-link">Novosti</a>
        <a href="/upute" class="nav-link">Upute</a>
        <a href="/novosti#faq" class="nav-link">FAQ</a>
        <a href="/kontakt" class="nav-link">Kontakt</a>
        <a href="/admin" class="btn-nav-outline">Prijava</a>
        <a href="/admin/register" class="btn-nav-solid">Regaj se</a>
    </div>
</nav>

<!-- ══ HERO ═══════════════════════════════════════════ -->
<header class="hero">
    <div class="hero-bg" aria-hidden="true">
        <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="val-tirkiz" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#2ba99b"/><stop offset="1" stop-color="#52d4b0"/>
                </linearGradient>
                <linearGradient id="val-zelen" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#52d4b0"/><stop offset="1" stop-color="#96f070"/>
                </linearGradient>
            </defs>
            <path d="M1440 0H840c90 110 200 165 350 180 120 12 200 80 250 170z" fill="url(#val-tirkiz)" opacity=".13"/>
            <path d="M1440 0h-330c60 80 150 110 230 130 50 13 85 45 100 80z" fill="url(#val-zelen)" opacity=".2"/>
            <path d="M1440 900V540c-70 90-150 170-280 225-100 42-190 85-240 135z" fill="url(#val-zelen)" opacity=".18"/>
            <path d="M1440 900V700c-60 70-140 140-260 200z" fill="url(#val-tirkiz)" opacity=".14"/>
            <path d="M0 900V610c70 80 170 160 310 205 70 22 110 55 130 85z" fill="url(#val-tirkiz)" opacity=".1"/>
            <path d="M0 0v230c60-60 150-100 260-120 60-11 95-60 100-110z" fill="url(#val-zelen)" opacity=".1"/>
        </svg>
    </div>
    {{-- Ukrasne kartice oko naslova: fakturiranje, fiskalizacija, skladište, radnici, poslovanje (samo široki ekrani) --}}
    <div class="hero-deko" aria-hidden="true">
        @foreach ([
            ['l1', 'document-text', '#2ba99b', '#e3f6f3', 'Račun 14-1-1', '160,00 €'],
            ['l2', 'cube', '#d97706', '#fef3e2', 'Skladište', 'primka · 24 kom'],
            ['l3', 'banknotes', '#16a34a', '#e8f7ec', 'Plaćeno', 'HUB-3 uplatnica'],
            ['d1', 'check-badge', '#0d9488', '#e0f5f2', 'Fiskalizirano', 'JIR i ZKI'],
            ['d2', 'user-group', '#7c3aed', '#f1ebfd', 'Radni nalog', 'na terenu · potpis'],
            ['d3', 'chart-bar', '#2563eb', '#e8f0fe', 'Poslovanje', 'KPR i PO-SD'],
        ] as [$mjesto, $ikona, $boja, $pozadina, $naslov, $opis])
            <div class="deko deko-{{ $mjesto }}" style="--deko-boja: {{ $boja }}; --deko-poz: {{ $pozadina }};">
                <span class="deko-ico">@svg('heroicon-o-'.$ikona)</span>
                <span class="deko-tekst"><b>{{ $naslov }}</b><small>{{ $opis }}</small></span>
            </div>
        @endforeach
    </div>
    <div class="hero-najava-wrap">
        <a class="hero-najava" href="{{ route('novosti.show', 'placko-spreman-za-fiskalizaciju-2-0') }}">
            <span><b>Novo:</b> spreman za Fiskalizaciju 2.0 i eRačun od 01.01.2027.</span>
            <span class="vise">Saznaj više →</span>
        </a>
        <div class="hero-eyebrow">
            <span class="hero-eyebrow-dot"></span>
            Besplatno za paušalne obrtnike
        </div>
    </div>

    <img src="/img/placko-icon.svg" class="hero-icon" alt="plačko.app ikona" width="96" height="96">

    <h1>Fakturiranje bez<br><em>muke i suza.</em></h1>

    <p class="hero-sub">
        plačko.app je moderna aplikacija za izdavanje računa, fiskalizaciju,
        eRačun i porezne obrasce — napravljena za paušalne obrtnike i male
        tvrtke u Hrvatskoj.
    </p>

    <div class="hero-cta">
        <a href="/admin/register" class="btn-primary">
            ➜ Počni besplatno
        </a>
        <a href="#znacajke" class="btn-ghost">
            Što sve nudi?
        </a>
    </div>

    <div class="hero-apps">
        <a class="hero-app" href="https://play.google.com/store/apps/details?id=app.placko.mobile" target="_blank" rel="noopener" title="Aplikacija za Android: preuzmi s Google Playa">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.2 9.5h9.6c.4 0 .7.3.7.7v6.6c0 .6-.5 1.1-1.1 1.1h-.8v2.4a1 1 0 01-2 0v-2.4h-3.2v2.4a1 1 0 01-2 0v-2.4h-.8c-.6 0-1.1-.5-1.1-1.1v-6.6c0-.4.3-.7.7-.7zM4.6 9.6a1 1 0 011 1v4.6a1 1 0 01-2 0v-4.6a1 1 0 011-1zm14.8 0a1 1 0 011 1v4.6a1 1 0 01-2 0v-4.6a1 1 0 011-1zM8.6 4.2l-.9-1.5a.3.3 0 01.5-.3l.9 1.6A6 6 0 0112 3.4c1 0 2 .2 2.9.6l.9-1.6a.3.3 0 01.5.3l-.9 1.5A5 5 0 0117.6 8.7H6.4a5 5 0 012.2-4.5zM10 6.3a.6.6 0 100 1.2.6.6 0 000-1.2zm4 0a.6.6 0 100 1.2.6.6 0 000-1.2z"/></svg>
            <span>
                <span class="hero-app-mali">Aplikacija za</span>
                <span class="hero-app-ime">Android</span>
            </span>
            <span class="hero-app-preuzmi">Google Play</span>
        </a>
        <span class="hero-app" title="Aplikacija za iPhone: uskoro">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="7" y="2.5" width="10" height="19" rx="2.4"/><path stroke-linecap="round" d="M10.5 5h3M11 18.5h2"/></svg>
            <span>
                <span class="hero-app-mali">Aplikacija za</span>
                <span class="hero-app-ime">iPhone</span>
            </span>
            <span class="hero-app-uskoro">Uskoro</span>
        </span>
    </div>

    <div class="hero-trust">
        <div class="hero-trust-item"><span>✓</span> Bez kreditne kartice</div>
        <div class="hero-trust-item"><span>✓</span> Fiskalizacija 2.0</div>
        <div class="hero-trust-item"><span>✓</span> eRačun s KPD šiframa</div>
        <div class="hero-trust-item"><span>✓</span> 100% Made in Croatia</div>
    </div>
</header>

<!-- ══ STATS ══════════════════════════════════════════ -->
<div class="stats-bar">
    <div class="stats-inner">
        <div class="stat">
            <div class="stat-num">UBL 2.1</div>
            <div class="stat-label">PEPPOL BIS 3.0 standard</div>
        </div>
        <div class="stat">
            <div class="stat-num">EN 16931</div>
            <div class="stat-label">EU norma za eRačun</div>
        </div>
        <div class="stat">
            <div class="stat-num">FINA</div>
            <div class="stat-label">Certifikati + fiskalizacija</div>
        </div>
        <div class="stat">
            <div class="stat-num">HUB-3</div>
            <div class="stat-label">Barkod za uplatu</div>
        </div>
    </div>
</div>

<!-- ══ FEATURES ═══════════════════════════════════════ -->
<section id="znacajke" class="features-bg">
    <div class="section-inner">
        <div class="section-header center">
            <span class="section-tag">Značajke</span>
            <h2 class="section-title">Sve što ti treba, ništa što ne trebaš</h2>
            <p class="section-sub">
                Napravljeno specifično za hrvatsko tržište — OIB, IBAN, PDV stope,
                fiskalizacija i eRačun bez dodatnih komplikacija.
            </p>
        </div>
        <div class="klizac" data-klizac role="region" aria-roledescription="klizač" aria-label="Značajke Plačka">
        <button type="button" class="klizac-strelica lijevo" data-natrag aria-label="Prethodne značajke"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
        <div class="features-grid" data-traka>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-document-text /></div>
                <h3>Izlazni računi (IRA)</h3>
                <p>Izrada računa u sekundi s automatskim izračunom PDV-a, rabata i ukupnog iznosa. PDF preuzimanje, arhiviranje i slanje e-mailom direktno iz aplikacije.</p>
                <span class="feature-tag">HUB-3 barkod</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-lock-closed /></div>
                <h3>Fiskalizacija</h3>
                <p>Računi građanima fiskaliziraju se bez obzira na način plaćanja — gotovina, kartica ili uplata na račun (Zakon o fiskalizaciji, NN 89/2025). FINA certifikat, automatski ZKI i JIR, ispis na računu.</p>
                <span class="feature-tag">Fiskalizacija 2.0</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-paper-airplane /></div>
                <h3>eRačun za 2027.</h3>
                <p>eRačun u hrvatskom formatu CIUS-HR (EN 16931) s KPD šifrom na svakoj stavci. Slanje i primanje preko FINA servisa, prijava naplate Poreznoj jednim klikom i praćenje fiskalizacije.</p>
                <span class="feature-tag">KPD 2025</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-arrow-path /></div>
                <h3>Pretplate klijenata</h3>
                <p>Pratite godišnje, kvartalne i mjesečne pretplate. Automatska e-mail upozorenja prije isteka, jednim klikom produljenje. Vlastiti SMTP server.</p>
                <span class="feature-tag">Automatizacija</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-chart-bar /></div>
                <h3>Porezni obrasci</h3>
                <p>PO-SD obrazac za paušalne obrtnike automatski izračunat iz vaših računa — paušalni izdatci 30%, osobni odbitak, porezna obveza. IRA knjiga po godinama.</p>
                <span class="feature-tag">PO-SD • IRA</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-building-office-2 /></div>
                <h3>Više tvrtki</h3>
                <p>Imaš obrt i d.o.o.? Upravljajte svim tvrtkama iz jednog korisničkog računa, potpuno odvojene financije i dokumenti, brzo prebacivanje između profila.</p>
                <span class="feature-tag">Multi-tenant</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-wrench-screwdriver /></div>
                <h3>Radni nalozi i zaposlenici</h3>
                <p>Nalog stiže zaposleniku mailom, on ga prihvati i na mobitelu upiše dolazak, sate, materijal i potpis klijenta. Ti dobiješ obavijest i iz naloga jednim klikom radiš račun.</p>
                <span class="feature-tag">Pro • Business</span>
            </article>
            <article class="feature-card">
                <div class="feature-icon-wrap"><x-heroicon-o-map /></div>
                <h3>Putni nalozi i loko vožnja</h3>
                <p>Tuzemni i inozemni putni nalog s automatskim obračunom dnevnica (tablica za 106 država) i kilometraže, registracijom vozila, slikama računa i PDF-om za knjigovođu. Loko vožnja puni se sama iz radnih naloga.</p>
                <span class="feature-tag">Novo · Pro • Business</span>
            </article>
        </div>
        <button type="button" class="klizac-strelica desno" data-naprijed aria-label="Sljedeće značajke"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>
        <div class="klizac-tocke" data-tocke></div>
        </div>
    </div>
</section>

<script>
// Klizač značajki: jedan red, sam se vrti u krug (4,5 s), stoji pod mišem/prstom; strelice i točkice
(() => {
    document.querySelectorAll('[data-klizac]').forEach((k) => {
        const traka = k.querySelector('[data-traka]'), tocke = k.querySelector('[data-tocke]');
        let str = 0, ukupno = 1, stoji = false, sat = null;
        const korak = () => traka.clientWidth + parseFloat(getComputedStyle(traka).columnGap || 0);
        const izracunaj = () => {
            const n = Math.max(1, Math.round((traka.scrollWidth - traka.clientWidth) / korak()) + 1);
            str = Math.min(n - 1, Math.round(traka.scrollLeft / korak()));
            if (n !== ukupno || tocke.children.length !== n) {
                ukupno = n; tocke.innerHTML = '';
                for (let i = 0; i < n; i++) {
                    const b = document.createElement('button');
                    b.type = 'button'; b.setAttribute('aria-label', 'Stranica ' + (i + 1));
                    b.addEventListener('click', () => idi(i));
                    tocke.appendChild(b);
                }
            }
            [...tocke.children].forEach((b, i) => b.setAttribute('aria-current', i === str ? 'true' : 'false'));
            tocke.hidden = ukupno < 2;
        };
        const idi = (i) => { i = (i + ukupno) % ukupno; traka.scrollTo({ left: i * korak(), behavior: 'smooth' }); kreni(); };
        const kreni = () => {
            clearInterval(sat);
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            sat = setInterval(() => { if (! stoji && ! document.hidden) idi(str + 1); }, 4500);
        };
        k.querySelector('[data-natrag]').addEventListener('click', () => idi(str - 1));
        k.querySelector('[data-naprijed]').addEventListener('click', () => idi(str + 1));
        let t; traka.addEventListener('scroll', () => { clearTimeout(t); t = setTimeout(izracunaj, 80); }, { passive: true });
        addEventListener('resize', () => { clearTimeout(t); t = setTimeout(izracunaj, 150); });
        k.addEventListener('mouseenter', () => stoji = true);
        k.addEventListener('mouseleave', () => stoji = false);
        k.addEventListener('focusin', () => stoji = true);
        k.addEventListener('focusout', () => stoji = false);
        k.addEventListener('touchstart', () => stoji = true, { passive: true });
        k.addEventListener('touchend', () => setTimeout(() => stoji = false, 3000), { passive: true });
        izracunaj(); kreni();
    });
})();
</script>

<!-- ══ HOW IT WORKS
 ════════════════════════════════════ -->
<section class="how-bg">
    <div class="section-inner">
        <div class="section-header center">
            <span class="section-tag">Kako radi</span>
            <h2 class="section-title">Spreman za rad za 3 minute</h2>
            <p class="section-sub">Nema instalacije, nema konfiguracije. Otvoriš, uneseš podatke i kreneš.</p>
        </div>
        <div class="steps">
            <div class="step">
                <div class="step-num">1</div>
                @if (\App\Support\Aplikacija::bezRegistracije())
                <h3>Podaci o obrtu</h3>
                <p>Unesi podatke o svom obrtu ili tvrtki — naziv, OIB, IBAN, logo.</p>
                @else
                <h3>Registracija</h3>
                <p>Kreiraj besplatan račun, unesi podatke o svom obrtu ili tvrtki — naziv, OIB, IBAN, logo.</p>
                @endif
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <h3>Dodaj klijente i usluge</h3>
                <p>Unesi klijente i cjenik usluga. Kod svakog novog računa birašu iz popisa — bez ponovnog tipkanja.</p>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <h3>Izdaj račun</h3>
                <p>Odaberi klijenta, stavke i pritisni Spremi. PDF je gotov, možeš ga poslati e-mailom ili preuzeti za eRačun.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══ ERACUN ══════════════════════════════════════════ -->
<section class="eracun-section">
    <div class="section-inner">
        <div class="eracun-card">
            <div>
                <div class="eracun-badge-pill">✅ Spremno za 2027.</div>
                <h2>eRačun i Fiskalizacija 2.0</h2>
                <p>
                    Od 01.01.2027. i paušalisti tvrtkama i obrtima izdaju eRačune. plačko.app ima sve
                    što zakon traži od izdavatelja:
                </p>
                <ul class="eracun-lista">
                    <li><strong>KPD 2025 šifra</strong> na svakoj stavci — biraš je na usluzi, na račun se prenosi sama</li>
                    <li>eRačun u formatu <strong>CIUS-HR</strong> (EN 16931), slanje i primanje preko FINA servisa</li>
                    <li><strong>Prijava naplate</strong> Poreznoj jednim klikom kad označiš račun plaćenim (rok 20. u mjesecu)</li>
                    <li>Svakodnevna provjera <strong>fiskalizacije</strong> poslanih eRačuna</li>
                    <li>Računi građanima s JIR-om i ZKI-jem za svaki način plaćanja</li>
                </ul>
                <a class="eracun-vise" href="{{ route('novosti.show', 'eracun-od-2027-kako-ga-izdati-pausalist') }}">Vodič: kako će paušalist izdavati eRačune →</a>
            </div>
            <div class="eracun-date-box">
                <div class="year">2027</div>
                <div class="quarter">od 01.01.2027.</div>
                <div class="label">eRačun i za paušaliste</div>
            </div>
        </div>
    </div>
</section>
<!-- ══ PRICING ═════════════════════════════════════════ -->
@unless (\App\Support\Aplikacija::bezCijena())   {{-- iPhone aplikacija: bez cijena (App Store 3.1.1) --}}
<section id="cijene" class="pricing-bg">
    <div class="section-inner">
        <div class="section-header center">
            <span class="section-tag">Cijene</span>
            <h2 class="section-title">Jednostavne cijene, bez iznenađenja</h2>
            <p class="section-sub">Starter je besplatan zauvijek i ima sve za račune, ponude i fiskalizaciju jedne tvrtke ili obrta. Pro i Business naplaćuju se godišnje – plaćaš 10 mjeseci, a koristiš 12.</p>
        </div>
        @php
            $planStarter = collect($cjenik)->firstWhere('naziv', 'Starter');
            $planPro = collect($cjenik)->firstWhere('naziv', 'Pro');
            $planBusiness = collect($cjenik)->firstWhere('naziv', 'Business');

            // Isti popis u svim karticama: [naziv, Starter, Pro, Business] — uključeno tamno, ostalo sivo
            $mogucnosti = [
                ['Neograničeni računi i ponude', true, true, true],
                ['PDF + HUB-3 barkod', true, true, true],
                ['Slanje e-mailom (SMTP)', true, true, true],
                ['Fiskalizacija', true, true, true],
                ['eRačun (UBL 2.1 XML)', true, true, true],
                ['PO-SD obrazac i IRA knjiga', true, true, true],
                ['Pretplate klijenata', true, true, true],
                ['Skladište i zalihe', true, true, true],
                ['Radni nalozi i zaposlenici', false, true, true],
                ['Putni nalozi i loko vožnja', false, true, true],
                ['Više tvrtki / obrta', false, true, true],
                ['Podrška e-mailom', false, true, true],
                ['Prioritetna podrška (SLA)', false, false, true],
                ['Zahtjevi za nadogradnju', false, false, true],
            ];
            $kartice = [
                ['plan' => $planStarter, 'i' => 1, 'naziv' => 'Starter', 'jed' => 'zauvijek', 'opis' => 'Računi, ponude, fiskalizacija i skladište za jednu tvrtku ili obrt.', 'uklj' => null, 'cta' => 'Počni besplatno', 'href' => '/admin/register', 'klasa' => 'plan-cta-outline', 'featured' => false],
                ['plan' => $planPro, 'i' => 2, 'naziv' => 'Pro', 'jed' => 'mj', 'opis' => 'Za obrte sa zaposlenicima i one koji vode više tvrtki.', 'uklj' => 'Sve iz Starter plana + bez reklama, radni nalozi, više tvrtki i podrška', 'cta' => 'Isprobaj Pro', 'href' => '/admin/register', 'klasa' => 'plan-cta-solid', 'featured' => true],
                ['plan' => $planBusiness, 'i' => 3, 'naziv' => 'Business', 'jed' => 'mj', 'opis' => 'Za tvrtke kojima je važna brza podrška i prilagodbe.', 'uklj' => 'Sve iz Pro plana + SLA i nadogradnje', 'cta' => 'Kontaktiraj nas', 'href' => '/kontakt', 'klasa' => 'plan-cta-outline', 'featured' => false],
            ];
        @endphp
        <div class="plans">
            @foreach ($kartice as $k)
            <div class="plan {{ $k['featured'] ? 'featured' : '' }}">
                @if ($k['featured'])<div class="plan-badge">Najpopularniji</div>@endif
                <div class="plan-name">{{ $k['naziv'] }}</div>
                <div class="plan-price">{{ $k['plan']['cijena_prikaz'] }} <sub>/ {{ $k['jed'] }}</sub></div>
                @if (! empty($k['plan']['godisnje_prikaz']))
                    <div class="plan-yearly">Naplata godišnje: <strong>{{ $k['plan']['godisnje_prikaz'] }}</strong> / god <span class="gratis">2 mjeseca gratis</span></div>
                @endif
                <div class="plan-anchor-price">Bazna (sidrena) cijena: {{ $k['plan']['cijena_prikaz'] }}{{ ! empty($k['plan']['godisnje_prikaz']) ? ' / mj, '.$k['plan']['godisnje_prikaz'].' / god' : '' }}</div>
                <div class="plan-desc">
                    {{ $k['opis'] }}
                    @if ($k['uklj'])<br><span class="plan-includes">{{ $k['uklj'] }}</span>@endif
                </div>
                <div class="plan-divider"></div>
                <ul class="plan-features">
                    @if ($k['i'] === 1)
                        <li class="plan-ads"><span class="ad-mark">AD</span> Reklame (Google oglasi)</li>
                    @else
                        <li><span class="check">✓</span> <strong>Bez reklama</strong></li>
                    @endif
                    @foreach ($mogucnosti as $m)
                        @if ($m[$k['i']])
                            <li><span class="check">✓</span> {{ $m[0] }}@if(($m[4] ?? null) === 'uskoro')<span class="uskoro-oznaka">uskoro</span>@endif</li>
                        @else
                            <li class="no"><span class="cross">○</span> {{ $m[0] }}@if(($m[4] ?? null) === 'uskoro')<span class="uskoro-oznaka">uskoro</span>@endif</li>
                        @endif
                    @endforeach
                </ul>
                <a href="{{ $k['href'] }}" class="plan-cta {{ $k['klasa'] }}">{{ $k['cta'] }}</a>
            </div>
            @endforeach
        </div>

        <p class="pricing-legal-note">
            Bazna (sidrena) cijena je cijena usluge na dan 10. rujna 2026. (Zakon o zaštiti potrošača, čl. 7., NN 59/2026, od 17. 11. 2026.;
            Odluka o isticanju dodatne cijene, NN 101/2026 i NN 110/2026).
            Od tada cijene nismo mijenjali i ne provodimo akcije, pa je bazna cijena jednaka prikazanoj cijeni za svaki plan.
            Plaćeni planovi naplaćuju se godišnje po cijeni 10 mjeseci (12 mjeseci korištenja) – to je redovna godišnja cijena, a ne vremenski ograničena akcija.
        </p>

        <p class="price-table-updated">
            <a href="{{ route('cjenik.csv') }}" class="price-table-download" download>⬇ Cjenik (CSV)</a>
            — ažurirano {{ \Illuminate\Support\Carbon::parse(config('cjenik.azurirano'))->translatedFormat('d.m.Y.') }}
        </p>
    </div>
</section>
@endunless

<!-- ══ BROJKE ═════════════════════════════════════════ -->
@if (! empty($brojke))
<section class="brojke" aria-label="plačko.app u brojkama">
    <div class="section-inner">
        <div class="section-header center">
            <span class="section-tag">U brojkama</span>
            <h2 class="section-title">Obrtnici već fakturiraju s nama</h2>
        </div>
        <div class="brojke-inner">
            @foreach ([
                ['user-group', $brojke['korisnika'], '+', 'korisnika', 'obrtnika i malih tvrtki koristi plačko.app'],
                ['document-text', $brojke['ponuda'] ?? 0, '+', 'izdanih ponuda', 'pripremljeno za kupce izravno iz aplikacije'],
                ['document-check', $brojke['racuna'], '+', 'izdanih računa', 'izdano kupcima izravno iz aplikacije'],
                ['gift', null, $cjenik[0]['cijena_prikaz'] ?? '0 €', 'Starter paket', 'za paušaliste, bez kreditne kartice, zauvijek'],
            ] as [$ikona, $broj, $sufiks, $naslov, $opis])
                <div class="brojka">
                    <div class="brojka-ico">@svg('heroicon-o-'.$ikona)</div>
                    {{-- Konačan broj je već u HTML-u (bez JS-a i za tražilice), animacija ga samo odbroji od nule. --}}
                    <div class="brojka-num">@if ($broj !== null)<b data-brojka="{{ $broj }}" style="font-weight:inherit">{{ number_format($broj, 0, ',', '.') }}</b>@endif<span>{{ $sufiks }}</span></div>
                    <div class="brojka-label">{{ $naslov }}</div>
                    <p class="brojka-opis">{{ $opis }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
<script>
(() => {
    const brojke = document.querySelectorAll('[data-brojka]');
    if (! brojke.length || ! ('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const format = (n) => n.toLocaleString('hr-HR');
    const odbroji = (el) => {
        const cilj = +el.dataset.brojka, pocetak = performance.now(), trajanje = 1800;
        const korak = (t) => {
            const p = Math.min(1, (t - pocetak) / trajanje);
            el.textContent = format(Math.round(cilj * (1 - Math.pow(1 - p, 3))));
            if (p < 1) requestAnimationFrame(korak);
        };
        requestAnimationFrame(korak);
    };
    const promatrac = new IntersectionObserver((unosi) => unosi.forEach((u) => {
        if (! u.isIntersecting) return;
        promatrac.unobserve(u.target);
        odbroji(u.target);
    }), { threshold: 0.4 });
    brojke.forEach((el) => { el.textContent = '0'; promatrac.observe(el); });
})();
</script>
@endif

<!-- ══ PARTNERI: ON-CLICK (izrada stranica i aplikacija) + AgroLog ══ -->
<section class="partneri" aria-label="Iz iste radionice">
    <div class="section-inner">
        <div class="section-header center">
            <span class="section-tag">Iz iste radionice</span>
            <h2 class="section-title">Trebate web stranicu ili aplikaciju?</h2>
        </div>
        <div class="partneri-inner">
            <div class="partner">
                <img src="/img/partneri/on-click.png" alt="ON-CLICK IT Solutions" width="133" height="38" loading="lazy">
                <div>
                    <h3>Izrada web stranica i aplikacija</h3>
                    <p>ON-CLICK izrađuje internet stranice, web trgovine i mobilne aplikacije za Android i iPhone. Tim koji stoji iza plačko.app i AgroLoga.</p>
                </div>
                <ul><li>Web stranice</li><li>Web trgovine</li><li>Mobilne aplikacije</li><li>Hosting i održavanje</li></ul>
                <a href="https://on-click.hr" target="_blank" rel="noopener" class="btn-partner">Pogledaj ON-CLICK →</a>
            </div>
            <div class="partner">
                <img src="/img/partneri/agro-log.png" alt="AgroLog" width="173" height="38" loading="lazy">
                <div>
                    <h3>Vodite OPG? Evidencija na jednom mjestu.</h3>
                    <p>AgroLog je besplatna aplikacija za evidenciju prskanja, gnojidbe, radova i troškova na parcelama, s ARKOD kartom i izvještajima.</p>
                </div>
                <ul><li>Evidencija prskanja</li><li>ARKOD parcele</li><li>Troškovi</li></ul>
                <a href="https://agro-log.app" target="_blank" rel="noopener" class="btn-partner">Isprobaj AgroLog →</a>
            </div>
        </div>
    </div>
</section>

<!-- ══ FINAL CTA ═══════════════════════════════════════ -->
@unless (\App\Support\Aplikacija::bezRegistracije())
<section class="cta-section">
    <div class="section-inner">
        <div class="cta-card">
            <h2>Spreman prestati plaćati previše?</h2>
            <p>Kreni besplatno danas. Bez kreditne kartice, bez skrivenih troškova.</p>
            <a href="/admin/register" class="btn-cta">Registriraj se besplatno →</a>
        </div>
    </div>
</section>
@endunless

<!-- ══ FOOTER ══════════════════════════════════════════ -->
<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="/img/placko-logo.svg" alt="plačko.app">
                <p>Moderna aplikacija za fakturiranje, fiskalizaciju i računovodstvo za paušalne obrtnike i male tvrtke u Hrvatskoj.</p>
            </div>
            <div class="footer-col">
                <h4>Proizvod</h4>
                <ul>
                    <li><a href="#znacajke">Značajke</a></li>
                    @unless (\App\Support\Aplikacija::bezCijena())<li><a href="#cijene">Cijene</a></li>@endunless
                    <li><a href="/novosti">Novosti i vodiči</a></li>
                    <li><a href="/upute">Upute za korištenje</a></li>
                    <li><a href="/novosti#faq">FAQ</a></li>
                    <li><a href="/admin/register">Registracija</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Besplatni alati</h4>
                <ul>
                    <li><a href="/alati/kalkulator-pausalnog-obrta">Kalkulator paušalnog obrta</a></li>
                    <li><a href="/alati/hub3-uplatnica">HUB-3 uplatnica</a></li>
                    <li><a href="/alati/provjera-oib-iban">Provjera OIB-a i IBAN-a</a></li>
                    <li><a href="/alati/pdv-kalkulator">PDV kalkulator</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>O nama</h4>
                <ul>
                    <li><a href="/o-nama">O plačko.app</a></li>
                    <li><a href="/kontakt">Kontakt</a></li>
                    <li><a href="/uvjeti-koristenja">Uvjeti korištenja</a></li>
                    <li><a href="/privatnost">Politika privatnosti</a></li>
                    <li><a href="/brisanje-racuna">Brisanje računa</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} <strong style="color:#7dd8d1;">plačko.app</strong> — Sva prava pridržana</p>
            <div class="footer-hr-badge">
                <span>🇭🇷 Napravljeno u Hrvatskoj</span>
                <a href="https://on-click.hr" target="_blank" rel="noopener">@@on-click.hr</a>
            </div>
        </div>
    </div>
</footer>

@include('partials.puls')
</body>
</html>
