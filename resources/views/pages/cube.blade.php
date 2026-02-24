<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Playbook Cube — Next Gen Sports Gaming</title>
  <script>
    (function(){
      var s; try { s = localStorage.getItem('playbook-cube-theme'); } catch(e){}
      if (s === 'light' || s === 'dark') { document.documentElement.setAttribute('data-theme', s); return; }
      if (typeof matchMedia !== 'undefined' && matchMedia('(prefers-color-scheme: light)').matches) document.documentElement.setAttribute('data-theme', 'light');
      else document.documentElement.setAttribute('data-theme', 'dark');
    })();
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400&family=Barlow+Condensed:wght@600;700;900&display=swap" rel="stylesheet"/>
  <style>
    /* ══════════════════════════════════════
       THEME VARIABLES
    ══════════════════════════════════════ */
    [data-theme="dark"] {
      --bg:         #111827;
      --bg-2:       #1F2937;
      --bg-3:       #1E293B;
      --bg-4:       #334155;
      --text:       #F1F5F9;
      --muted:      #9CA3AF;
      --label-txt:  #9CA3AF;
      --border:     #2D3748;
      --border-2:   rgba(255,255,255,0.12);
      --nav-bg:     rgba(17,24,39,0.97);
      --label-line: rgba(255,255,255,0.08);
      --shadow:     rgba(0,0,0,0.4);
      --pub-hover:  #1E293B;
      --divider:    #2D3748;
      --footer-txt: #6B7280;
    }
    [data-theme="light"] {
      --bg:         #F9FAFB;
      --bg-2:       #FFFFFF;
      --bg-3:       #FFFFFF;
      --bg-4:       #F3F4F6;
      --text:       #111827;
      --muted:      #4B5563;
      --border:     rgba(0,0,0,0.08);
      --border-2:   rgba(0,0,0,0.12);
      --nav-bg:     rgba(255,255,255,0.98);
      --label-line: rgba(0,0,0,0.08);
      --label-txt:  #4B5563;
      --shadow:     rgba(0,0,0,0.06);
      --pub-hover:  #F9FAFB;
      --divider:    rgba(0,0,0,0.1);
      --footer-txt: #4B5563;
    }
    :root {
      --orange:        #E07400;
      --orange-bright: #FF8C00;
      --cashapp:       #00D244;
      --paypal:        #0070F3;
      --zelle:         #6D1ED4;
      --font-weight-data: 600;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Barlow', sans-serif;
      font-weight: 400;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      transition: background 0.3s, color 0.3s;
    }
    [data-theme="dark"] body { font-weight: 500; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
      html { scroll-behavior: auto; }
    }

    /* SCREENS */
    .screen { display: none; min-height: 100vh; flex-direction: column; }
    .screen.active { display: flex; }

    /* NAV */
    .top-nav {
      background: var(--nav-bg);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(224,116,0,0.18);
      height: 58px;
      position: relative;
      display: flex; align-items: center;
      justify-content: space-between;
      padding: 0 1.25rem;
      position: sticky; top: 0; z-index: 50;
      flex-shrink: 0; gap: 0.75rem;
      transition: background 0.3s;
    }
    [data-theme="dark"] .top-nav { box-shadow: 0 1px 0 var(--border); }
    .nav-logo {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.5rem; letter-spacing: 0.08em;
      color: var(--text); flex-shrink: 0;
      transition: color 0.3s;
    }
    .nav-logo em { color: var(--orange); font-style: normal; }
    .nav-right { display: flex; align-items: center; gap: 0.75rem; }
    [data-theme="light"] .top-nav { background: linear-gradient(180deg, #FFFFFF 0%, rgba(255,251,245,0.97) 50%, var(--nav-bg) 100%); }

    /* THEME TOGGLE */
    .theme-toggle {
      display: flex; align-items: center;
      background: var(--bg-3);
      border: 1px solid var(--border-2);
      border-radius: 20px; padding: 3px; gap: 2px;
      transition: background 0.3s;
    }
    .theme-btn {
      width: 28px; height: 28px; border-radius: 16px;
      font-size: 0.8rem; border: none;
      background: transparent; cursor: pointer;
      transition: all 0.22s; color: var(--muted);
      display: flex; align-items: center; justify-content: center;
    }
    .theme-btn:not(.active) { opacity: 0.85; }
    .theme-btn.active {
      background: var(--orange); color: #fff;
      box-shadow: 0 2px 8px rgba(224,116,0,0.35);
    }
    .theme-btn:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }

    .nav-back {
      font-size: 0.73rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: var(--orange); cursor: pointer;
      border: 1px solid rgba(224,116,0,0.35);
      padding: 0.32rem 0.8rem; border-radius: 4px;
      transition: all 0.2s;
      background: rgba(224,116,0,0.06); flex-shrink: 0;
    }
    .nav-back:hover { background: rgba(224,116,0,0.14); border-color: var(--orange); }
    .nav-back:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }

    .nav-login {
      font-size: 0.72rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: #fff; background: var(--orange);
      border: none; padding: 0.42rem 1rem;
      border-radius: 4px; cursor: pointer;
      transition: all 0.2s; flex-shrink: 0;
    }
    .nav-login:hover { background: var(--orange-bright); transform: translateY(-1px); }

    /* HERO */
    .hero-banner {
      position: relative; overflow: hidden;
      background: var(--bg-2);
      border-bottom: 1px solid rgba(224,116,0,0.12);
      transition: background 0.3s;
    }
    [data-theme="dark"] .hero-banner {
      border-bottom: 1px solid rgba(255,255,255,0.12);
      box-shadow: 0 4px 24px rgba(0,0,0,0.25), 0 1px 0 rgba(255,255,255,0.06) inset, 0 1px 0 0 rgba(255,255,255,0.08);
      background: linear-gradient(180deg, var(--bg-2) 0%, var(--bg) 100%);
    }
    [data-theme="dark"] .hero-banner::after {
      content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 1px;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
      pointer-events: none;
    }
    [data-theme="light"] .hero-banner {
      background: #FFFFFF;
      border-bottom: 1px solid rgba(0,0,0,0.06);
      box-shadow: 0 1px 0 rgba(255,255,255,0.9) inset;
    }
    [data-theme="light"] .hero-grid-bg {
      background-image:
        linear-gradient(rgba(0,0,0,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,0,0,0.03) 1px, transparent 1px);
    }
    [data-theme="light"] .hero-glow { background: radial-gradient(circle, rgba(0,0,0,0.02) 0%, transparent 70%); }
    .hero-grid-bg {
      position: absolute; inset: 0;
      background-image:
        linear-gradient(rgba(224,116,0,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(224,116,0,0.04) 1px, transparent 1px);
      background-size: 32px 32px;
    }
    .hero-glow {
      position: absolute; right: -60px; top: 50%;
      transform: translateY(-50%);
      width: 280px; height: 280px;
      background: radial-gradient(circle, rgba(224,116,0,0.16) 0%, transparent 70%);
      border-radius: 50%; pointer-events: none;
    }
    .hero-inner {
      position: relative; z-index: 2;
      display: flex; align-items: center;
      gap: 1.5rem; padding: 1.75rem 1.25rem;
      max-width: 860px;
    }
    .hero-phone {
      flex-shrink: 0; width: 76px; height: 134px;
      background: #111; border-radius: 14px;
      border: 1.5px solid rgba(255,255,255,0.1);
      display: flex; flex-direction: column; overflow: hidden;
      box-shadow: 0 12px 40px rgba(0,0,0,0.45);
    }
    .hero-phone-header {
      background: var(--orange); height: 13px;
      display: flex; align-items: center; justify-content: center;
    }
    .hero-phone-header span {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 0.35rem; letter-spacing: 0.08em; color: #fff;
    }
    .hero-phone-grid {
      display: grid; grid-template-columns: repeat(3,1fr);
      gap: 1px; background: #111; flex: 1;
    }
    .hp-tile {
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      font-size: 0.28rem; font-weight: 700;
      text-transform: uppercase;
      color: rgba(255,255,255,0.9);
      padding: 2px; text-align: center; gap: 1px;
    }
    .hp-tile .ti { font-size: 0.6rem; }
    .hero-kicker {
      display: inline-block; font-size: 0.62rem;
      font-weight: 700; letter-spacing: 0.18em;
      text-transform: uppercase; color: var(--orange);
      background: rgba(224,116,0,0.1);
      border: 1px solid rgba(224,116,0,0.3);
      padding: 0.18rem 0.55rem; border-radius: 2px; margin-bottom: 0.5rem;
    }
    [data-theme="light"] .hero-kicker { box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
    .hero-text h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(1.7rem,4vw,2.6rem);
      letter-spacing: 0.03em; line-height: 0.95;
      margin-bottom: 0.5rem; color: var(--text); transition: color 0.3s;
    }
    .hero-text h1 span { color: var(--orange); }
    [data-theme="dark"] .hero-text h1 span { text-shadow: 0 0 20px rgba(224,116,0,0.4); }
    .hero-text p { font-size: 0.8rem; color: var(--muted); line-height: 1.65; max-width: 360px; }

    /* APP GRID */
    .app-grid-wrap { flex: 1; padding: 1.25rem 1rem 2rem; max-width: 680px; margin: 0 auto; width: 100%; }
    .grid-section-label {
      font-size: 0.8rem; font-weight: 900;
      letter-spacing: 0.13em; text-transform: uppercase;
      color: var(--label-txt, var(--muted)); margin-bottom: 0.75rem; padding-left: 0.2rem;
      display: flex; align-items: center; gap: 0.5rem;
    }
    [data-theme="light"] .grid-section-label { color: var(--text); opacity: 0.9; }
    .grid-section-label::after { content: ''; flex: 1; height: 1px; background: var(--label-line); }
    .app-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 9px; margin-bottom: 1.25rem; }
    .app-tile {
      aspect-ratio: 1; border-radius: 14px;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      gap: 7px; cursor: pointer; position: relative; overflow: hidden;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
      border: 1px solid rgba(255,255,255,0.06); text-decoration: none;
      outline: none;
    }
    .app-tile:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }
    .app-tile::before { content: ''; position: absolute; inset: 0; background: rgba(255,255,255,0); transition: background 0.18s; }
    .app-tile:hover { transform: scale(1.04) translateY(-2px); box-shadow: 0 16px 40px var(--shadow); }
    .app-tile:hover::before { background: rgba(255,255,255,0.08); }
    .app-tile:active { transform: scale(0.97); }
    [data-theme="dark"] .app-tile { box-shadow: inset 0 1px 0 rgba(255,255,255,0.08), 0 2px 0 rgba(0,0,0,0.25); border-color: rgba(0,0,0,0.25); }
    [data-theme="dark"] .app-tile:hover { box-shadow: inset 0 1px 0 rgba(255,255,255,0.1), 0 8px 24px var(--shadow), 0 2px 0 rgba(0,0,0,0.25); }
    [data-theme="light"] .app-tile { box-shadow: 0 2px 4px var(--shadow), 0 4px 12px rgba(0,0,0,0.06); }
    [data-theme="light"] .app-tile:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.1), 0 4px 12px rgba(0,0,0,0.08); }
    .tile-icon { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; line-height: 1; }
    .tile-icon svg { width: 100%; height: 100%; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3)); }
    .tile-label {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 0.65rem; font-weight: 700;
      letter-spacing: 0.08em; text-transform: uppercase;
      color: #fff; text-align: center; line-height: 1.2;
      padding: 0 5px; text-shadow: 0 1px 3px rgba(0,0,0,0.4);
    }
    .text-data, .odds-value, .stat-number { font-weight: var(--font-weight-data); }
    .tile-orange { background: linear-gradient(145deg,#E07400,#B85C00); }
    .tile-purple { background: linear-gradient(145deg,#7C3AED,#5B21B6); }
    .tile-blue   { background: linear-gradient(145deg,#2563EB,#1D4ED8); }
    .tile-navy   { background: linear-gradient(145deg,#1E40AF,#1E3A8A); }
    .tile-red    { background: linear-gradient(145deg,#DC2626,#B91C1C); }
    .tile-amber  { background: linear-gradient(145deg,#D97706,#B45309); }
    .tile-teal   { background: linear-gradient(145deg,#0D9488,#0F766E); }
    .tile-indigo { background: linear-gradient(145deg,#4F46E5,#4338CA); }
    .tile-green  { background: linear-gradient(145deg,#16A34A,#15803D); }
    /* Dark mode: desaturated tiles so they don't glow aggressively */
    [data-theme="dark"] .tile-orange { background: linear-gradient(145deg,#C2410C,#9A3412); }
    [data-theme="dark"] .tile-purple { background: linear-gradient(145deg,#5B21B6,#4C1D95); }
    [data-theme="dark"] .tile-blue   { background: linear-gradient(145deg,#1D4ED8,#1E40AF); }
    [data-theme="dark"] .tile-navy   { background: linear-gradient(145deg,#1E3A8A,#172554); }
    [data-theme="dark"] .tile-red    { background: linear-gradient(145deg,#B91C1C,#991B1B); }
    [data-theme="dark"] .tile-amber  { background: linear-gradient(145deg,#B45309,#92400E); }
    [data-theme="dark"] .tile-teal   { background: linear-gradient(145deg,#0F766E,#115E59); }
    [data-theme="dark"] .tile-indigo { background: linear-gradient(145deg,#4338CA,#3730A3); }
    [data-theme="dark"] .tile-green  { background: linear-gradient(145deg,#15803D,#166534); }

    .odds-logic-tile {
      grid-column: span 3; aspect-ratio: unset; min-height: 76px;
      flex-direction: row; justify-content: space-between;
      padding: 1rem 1.2rem; border-radius: 14px;
      background: linear-gradient(135deg,#0F172A,#151B2B,#0F172A);
      border: 1px solid rgba(99,102,241,0.3);
      border-left: 3px solid var(--orange);
      cursor: pointer; display: flex; align-items: center;
      overflow: hidden; position: relative; text-decoration: none; transition: all 0.2s;
      outline: none;
    }
    .odds-logic-tile:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }
    .odds-logic-tile::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg,rgba(99,102,241,0.08),transparent); }
    .odds-logic-tile:hover { border-color: rgba(99,102,241,0.6); transform: translateY(-2px); box-shadow: 0 12px 36px rgba(99,102,241,0.15); }
    .odds-text { position: relative; z-index: 1; }
    .odds-badge { font-size: 0.58rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: #818CF8; margin-bottom: 0.2rem; }
    .odds-title { font-family: 'Bebas Neue', sans-serif; font-size: 1.15rem; letter-spacing: 0.06em; color: #fff; }
    .odds-url   { font-size: 0.58rem; color: rgba(255,255,255,0.4); margin-top: 0.1rem; }
    .odds-cta {
      position: relative; z-index: 1; background: #4F46E5; color: #fff;
      font-family: 'Barlow Condensed', sans-serif; font-size: 0.62rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      padding: 0.42rem 0.85rem; border-radius: 6px;
      white-space: nowrap; flex-shrink: 0; transition: background 0.2s;
      border: none; cursor: pointer; outline: none;
    }
    .odds-cta:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }
    .odds-logic-tile:hover .odds-cta { background: #6366F1; }
    [data-theme="dark"] .odds-logic-tile:hover .odds-cta { box-shadow: 0 0 20px rgba(99,102,241,0.5); }
    [data-theme="light"] .odds-logic-tile {
      background: linear-gradient(135deg,#1E3A5F,#1E293B);
      border: 1px solid rgba(30,58,95,0.5);
      box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    [data-theme="light"] .odds-logic-tile:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.15); }

    .app-footer { padding: 1.25rem 1rem; text-align: center; border-top: 1px solid var(--border); flex-shrink: 0; }
    .app-footer p { font-size: 0.68rem; color: var(--footer-txt); letter-spacing: 0.06em; }
    .app-footer span { color: var(--orange); }

    /* PAYMENT SCREEN */
    .payment-screen-body { flex: 1; padding: 1.5rem 1rem 3rem; max-width: 500px; margin: 0 auto; width: 100%; }
    .payment-breadcrumb { display: flex; align-items: center; gap: 0.4rem; font-size: 0.7rem; color: var(--muted); margin-bottom: 1.25rem; flex-wrap: wrap; }
    .payment-breadcrumb a { color: var(--orange); font-weight: 700; text-decoration: none; cursor: pointer; }
    .payment-breadcrumb a:hover { text-decoration: underline; }
    .payment-title { font-family: 'Bebas Neue', sans-serif; font-size: 1.9rem; letter-spacing: 0.05em; margin-bottom: 0.25rem; color: var(--text); }
    .payment-title span { color: var(--orange); }
    .payment-subtitle { font-size: 0.82rem; color: var(--muted); margin-bottom: 1.75rem; line-height: 1.55; }
    .pub-section-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--label-txt, var(--muted)); margin-bottom: 0.7rem; display: flex; align-items: center; gap: 0.5rem; }
    .pub-section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    .payment-method-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 1.75rem; }
    .pay-method-card { background: var(--bg-2); border: 2px solid var(--border); border-radius: 14px; padding: 1.25rem 0.85rem; display: flex; flex-direction: column; align-items: center; gap: 0.65rem; cursor: pointer; transition: all 0.22s; outline: none; text-decoration: none; color: inherit; }
    .pay-method-card:hover { transform: translateY(-3px); box-shadow: 0 12px 36px var(--shadow); }
    [data-theme="light"] .pay-method-card { box-shadow: 0 2px 4px var(--shadow), 0 4px 12px rgba(0,0,0,0.06); }
    [data-theme="light"] .pay-method-card:hover { box-shadow: 0 12px 36px var(--shadow), 0 6px 16px rgba(0,0,0,0.08); }
    [data-theme="light"] .pub-item { box-shadow: 0 1px 3px var(--shadow); }
    .pay-method-card:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }
    .cashapp-card { border-color: rgba(0,210,68,0.25); }
    .cashapp-card:hover, .cashapp-card.active { border-color: var(--cashapp); box-shadow: 0 0 0 1px rgba(0,210,68,0.3), 0 8px 24px rgba(0,210,68,0.12); }
    .paypal-card { border-color: rgba(0,112,243,0.25); }
    .paypal-card:hover, .paypal-card.active { border-color: var(--paypal); box-shadow: 0 0 0 1px rgba(0,112,243,0.3), 0 8px 24px rgba(0,112,243,0.12); }
    .zelle-card { border-color: rgba(109,30,212,0.25); }
    .zelle-card:hover, .zelle-card.active { border-color: var(--zelle); box-shadow: 0 0 0 1px rgba(109,30,212,0.3), 0 8px 24px rgba(109,30,212,0.12); }
    .pay-logo-wrap { width: 52px; height: 52px; border-radius: 13px; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 6px; box-sizing: border-box; }
    .pay-logo-wrap img { width: 100%; height: 100%; object-fit: contain; display: block; }
    .cashapp-logo { background: #ffffff; }
    .paypal-logo  { background: var(--paypal); }
    .zelle-logo   { background: var(--zelle); }
    .pay-method-name { font-family: 'Barlow Condensed', sans-serif; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text); }
    .pay-method-tag { font-size: 0.62rem; color: var(--muted); text-align: center; }
    .pub-list { display: flex; flex-direction: column; gap: 7px; margin-bottom: 1.75rem; }
    .pub-item { background: var(--bg-2); border: 1px solid var(--border); border-radius: 10px; padding: 0.85rem 1rem; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.18s; }
    .pub-item:hover { border-color: rgba(224,116,0,0.3); background: var(--pub-hover); transform: translateX(3px); }
    .pub-item-left { display: flex; align-items: center; gap: 0.7rem; }
    .pub-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--orange); flex-shrink: 0; }
    .pub-name { font-size: 0.8rem; font-weight: 600; color: var(--text); }
    .pub-num  { font-size: 0.7rem; color: var(--muted); margin-top: 1px; }
    .pub-arrow { color: var(--muted); font-size: 0.85rem; transition: color 0.18s, transform 0.18s; }
    .pub-item:hover .pub-arrow { color: var(--orange); transform: translateX(3px); }
    .pub-item.selected { border-color: var(--orange); background: rgba(224,116,0,0.08); box-shadow: 0 0 0 2px rgba(224,116,0,0.2); }
    .pub-item.selected .pub-dot { background: var(--orange); box-shadow: 0 0 0 2px rgba(224,116,0,0.3); }
    .pub-item:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }
    .pay-btn { width: 100%; padding: 0.95rem; border-radius: 10px; border: none; font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.55rem; outline: none; }
    .pay-btn:focus-visible { outline: 2px solid var(--orange); outline-offset: 2px; }
    .pay-btn-cashapp { background: var(--cashapp); color: #000; }
    .pay-btn-cashapp:hover { background: #00E84D; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,210,68,0.3); }
    .pay-btn-paypal { background: var(--paypal); color: #fff; }
    .pay-btn-paypal:hover { background: #0080FF; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,112,243,0.3); }
    .pay-btn-zelle { background: var(--zelle); color: #fff; }
    .pay-btn-zelle:hover { background: #7D2EE4; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(109,30,212,0.3); }
    .pay-btn-secondary { background: var(--bg-3); color: var(--muted); margin-top: 8px; border: 1px solid var(--border); }
    .pay-btn-secondary:hover { background: var(--bg-4); color: var(--text); }
    .secure-badge { display: flex; align-items: center; justify-content: center; gap: 0.4rem; font-size: 0.68rem; color: var(--muted); margin-top: 1.1rem; }
    .or-divider { display: flex; align-items: center; gap: 0.7rem; margin: 1.1rem 0; font-size: 0.7rem; color: var(--muted); font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; }
    .or-divider::before, .or-divider::after { content: ''; flex: 1; height: 1px; background: var(--divider); }

    /* CASHAPP SCREEN */
    .cashapp-screen-body {
      flex: 1; display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      padding: 2rem 1.25rem;
      max-width: 460px; margin: 0 auto; width: 100%; text-align: center;
    }
    .cashapp-logo-big {
      width: 80px; height: 80px; border-radius: 22px;
      background: var(--cashapp);
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 1.25rem; overflow: hidden; padding: 14px; box-sizing: border-box;
      box-shadow: 0 12px 36px rgba(0,210,68,0.35);
      animation: pulseGreen 2.5s ease-in-out infinite;
    }
    .cashapp-logo-big img { width: 100%; height: 100%; object-fit: contain; display: block; }
    @keyframes pulseGreen {
      0%,100% { box-shadow: 0 12px 36px rgba(0,210,68,0.35); }
      50%      { box-shadow: 0 12px 52px rgba(0,210,68,0.6); }
    }
    .cashapp-screen-title { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; letter-spacing: 0.05em; color: var(--text); margin-bottom: 0.4rem; }
    .cashapp-screen-title span { color: var(--cashapp); }
    .cashapp-cashtag {
      display: inline-block;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 1.4rem; font-weight: 700; letter-spacing: 0.06em;
      color: var(--cashapp);
      background: rgba(0,210,68,0.1); border: 2px solid rgba(0,210,68,0.3);
      padding: 0.4rem 1.2rem; border-radius: 8px;
      margin: 0.75rem 0 0.5rem;
    }
    .cashapp-screen-sub { font-size: 0.82rem; color: var(--muted); line-height: 1.65; margin-bottom: 2rem; max-width: 320px; margin-left: auto; margin-right: auto; }
    .cashapp-open-btn {
      display: flex; align-items: center; justify-content: center; gap: 0.6rem;
      background: var(--cashapp); color: #000;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 1.05rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase;
      padding: 1rem 2.5rem; border-radius: 10px;
      text-decoration: none; border: none; cursor: pointer;
      transition: all 0.22s; width: 100%; max-width: 320px;
      box-shadow: 0 6px 20px rgba(0,210,68,0.25);
    }
    .cashapp-open-btn:hover { background: #00E84D; transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,210,68,0.4); }
    .cashapp-open-btn:focus-visible { outline: 2px solid #000; outline-offset: 2px; }
    [data-theme="dark"] .cashapp-logo-big { box-shadow: 0 12px 32px rgba(0,210,68,0.25); }
    [data-theme="dark"] .cashapp-cashtag { background: rgba(0,210,68,0.15); border-color: rgba(0,210,68,0.35); }
    [data-theme="dark"] .cashapp-open-btn { box-shadow: 0 6px 20px rgba(0,210,68,0.2); }
    [data-theme="dark"] .cashapp-open-btn:hover { box-shadow: 0 8px 28px rgba(0,210,68,0.35); }

    .cashapp-copy-row { display: flex; align-items: center; justify-content: center; gap: 0.6rem; margin: 0.5rem 0 1rem; flex-wrap: wrap; cursor: pointer; }
    .cashapp-copy-tag { font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; font-weight: 700; color: var(--cashapp); }
    .cashapp-copy-btn { font-size: 0.78rem; color: var(--muted); background: transparent; border: 1px solid var(--border); padding: 0.35rem 0.75rem; border-radius: 6px; cursor: pointer; transition: all 0.2s; }
    .cashapp-copy-btn:hover { color: var(--text); border-color: var(--cashapp); }
    .cashapp-steps { width: 100%; max-width: 320px; margin-top: 1.5rem; text-align: left; }
    .cashapp-steps-title { font-family: 'Barlow Condensed', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 0.06em; color: var(--text); margin-bottom: 0.75rem; }
    .cashapp-step { display: flex; gap: 0.75rem; margin-bottom: 0.6rem; align-items: flex-start; }
    .cashapp-step-num { flex-shrink: 0; width: 22px; height: 22px; border-radius: 50%; background: var(--bg-3); border: 1px solid var(--border); color: var(--text); font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
    .cashapp-step-text { font-size: 0.8rem; color: var(--muted); line-height: 1.5; }
    .selected-pub-banner {
      width: 100%; max-width: 320px; margin-bottom: 1rem; padding: 0.65rem 1rem;
      background: var(--bg-2); border: 1px solid var(--border); border-left: 3px solid var(--orange);
      border-radius: 8px; font-size: 0.8rem; color: var(--text); line-height: 1.4;
    }
    .selected-pub-banner:empty { display: none; }
    .selected-pub-banner .selected-pub-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.2rem; }
    .selected-pub-banner .selected-pub-name { font-weight: 600; }
    .selected-pub-banner .selected-pub-num { color: var(--orange); font-weight: 700; }

    /* Zelle screen overrides — purple branding, not green */
    .zelle-logo-big {
      background: var(--zelle) !important;
      box-shadow: 0 12px 36px rgba(109,30,212,0.35);
      animation: none;
    }
    [data-theme="dark"] .zelle-logo-big { box-shadow: 0 12px 32px rgba(109,30,212,0.3); }
    .zelle-screen-body .cashapp-screen-title span { color: var(--zelle); }
    .zelle-phone-display,
    .zelle-screen-body .cashapp-cashtag {
      color: #fff !important;
      background: var(--zelle) !important;
      border-color: rgba(255,255,255,0.25) !important;
      box-shadow: 0 4px 16px rgba(109,30,212,0.25);
    }
    [data-theme="dark"] .zelle-phone-display,
    [data-theme="dark"] .zelle-screen-body .cashapp-cashtag { box-shadow: 0 4px 20px rgba(109,30,212,0.35); }
    .zelle-copy-tag { color: var(--zelle) !important; }
    .zelle-screen-body .cashapp-copy-btn:hover { border-color: var(--zelle); }
    .zelle-step-num { background: rgba(109,30,212,0.2) !important; border-color: rgba(109,30,212,0.4) !important; color: var(--text) !important; }

    /* iframe screen: title bar below nav, centered */
    .iframe-title-bar {
      text-align: center;
      padding: 0.5rem 1rem;
      background: var(--bg-2);
      border-bottom: 1px solid var(--border);
      flex-shrink: 0;
    }
    .iframe-title-bar #iframe-title {
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--muted);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 100%;
      display: block;
    }

    /* ══════════════════════════════════════
       DESKTOP / LAPTOP — same layout as mobile, contained and refined
    ══════════════════════════════════════ */
    @media (min-width: 769px) {
      body {
        background-image:
          linear-gradient(180deg, rgba(224,116,0,0.03) 0%, transparent 50%),
          linear-gradient(90deg, rgba(224,116,0,0.02) 0%, transparent 50%, rgba(224,116,0,0.02) 100%);
      }
      .screen {
        max-width: 480px;
        margin: 0 auto;
        box-shadow: 0 24px 80px rgba(0,0,0,0.35), 0 0 0 1px var(--border);
        min-height: 100vh;
      }
      .screen.active { box-shadow: 0 24px 80px rgba(0,0,0,0.35), 0 0 0 1px var(--border); }
      [data-theme="light"] .screen { box-shadow: 0 16px 48px var(--shadow), 0 0 0 1px var(--border-2); }
      [data-theme="light"] .screen.active { box-shadow: 0 16px 48px var(--shadow), 0 0 0 1px var(--border-2); }
      .top-nav { border-radius: 0; }
      .hero-banner { border-radius: 0; }
      .app-grid-wrap { padding: 1.5rem 1.25rem 2.5rem; }
      .app-tile { border-radius: 16px; }
      .app-tile:hover { transform: scale(1.03) translateY(-3px); box-shadow: 0 20px 48px var(--shadow); }
      .odds-logic-tile { border-radius: 16px; padding: 1.2rem 1.5rem; }
      .app-footer { padding: 1.5rem 1.25rem; }
    }
    @media (min-width: 1024px) {
      body { padding: 2rem 0; }
      .screen {
        max-width: 480px;
        border-radius: 20px;
        overflow: hidden;
        min-height: calc(100vh - 4rem);
      }
      .screen.active { border-radius: 20px; }
      .top-nav { border-radius: 20px 20px 0 0; }
      .hero-banner { border-radius: 0; }
      .app-footer { border-radius: 0 0 20px 20px; }
    }
  </style>
</head>
<body>

<!-- ══════════════════════════════════════
     SCREEN 1 — MAIN APP GRID
══════════════════════════════════════ -->
<div id="screen-main" class="screen active">
  <nav class="top-nav">
    <div class="nav-logo">Playbook<em>Cube</em></div>
    <div class="nav-right">
      <div class="theme-toggle" role="group" aria-label="Theme">
        <button type="button" class="theme-btn active" id="btn-dark-main" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn" id="btn-light-main" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
      </div>
    </div>
  </nav>

  <div class="hero-banner">
    <div class="hero-grid-bg"></div>
    <div class="hero-glow"></div>
    <div class="hero-inner">
      <div class="hero-phone">
        <div class="hero-phone-header"><span>CUBE</span></div>
        <div class="hero-phone-grid">
          <div class="hp-tile" style="background:#E07400"><span class="ti">👥</span><span>Picks</span></div>
          <div class="hp-tile" style="background:#7C3AED"><span class="ti">📊</span><span>Lines</span></div>
          <div class="hp-tile" style="background:#2563EB"><span class="ti">🔒</span><span>Login</span></div>
          <div class="hp-tile" style="background:#1E40AF"><span class="ti">📋</span><span>Report</span></div>
          <div class="hp-tile" style="background:#DC2626"><span class="ti">📰</span><span>News</span></div>
          <div class="hp-tile" style="background:#D97706"><span class="ti">📈</span><span>Stats</span></div>
          <div class="hp-tile" style="background:#DC2626"><span class="ti">⚡</span><span>Stream</span></div>
          <div class="hp-tile" style="background:#4F46E5"><span class="ti">🎬</span><span>Video</span></div>
          <div class="hp-tile" style="background:#16A34A"><span class="ti">🛠️</span><span>Tools</span></div>
        </div>
      </div>
      <div class="hero-text">
        <div class="hero-kicker">🏆 Next Generation Sports Gaming</div>
        <h1>YOUR ULTIMATE<br/><span>EDGE</span> IN THE GAME</h1>
        <p>The absolute best sports gaming info, 24/7. Expert picks, live odds, real-time stats — all in one platform.</p>
      </div>
    </div>
  </div>

  <div class="app-grid-wrap">
    <div class="grid-section-label">Core Features</div>
    <div class="app-grid">
      <div class="app-tile tile-orange fade-up d1" onclick="showIframe('https://cube-app.com/picks-mobile','Expert Picks')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></div><div class="tile-label">Expert Picks</div>
      </div>
      <div class="app-tile tile-blue fade-up d2" onclick="showIframe('{{ url('/cube/lines-proxy') }}?sport=nfl&period=0', 'Scores & Lines')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 3v18h18"/><path d="M18 17V9M13 17V5M8 17v-3"/></svg></div><div class="tile-label">Scores & Lines</div>
      </div>
      <div class="app-tile tile-blue fade-up d3" onclick="showIframe('https://cube-app.com/login-register', 'Login / Register')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg></div><div class="tile-label">Login Register</div>
      </div>
      <div class="app-tile tile-purple fade-up d4" onclick="showIframe('https://www.ipsports.net/ecps/cube-content/cube/cappers_report_card.php', 'Handicappers Report Card')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div><div class="tile-label">Handicappers Report Card</div>
      </div>
      <div class="app-tile tile-red fade-up d5" onclick="showPayment()">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg></div><div class="tile-label">Newsletters & Publications</div>
      </div>
      <div class="app-tile tile-teal fade-up d6" onclick="alert('Coming soon')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4v16a2 2 0 002 2h12a2 2 0 002-2V4"/></svg></div><div class="tile-label">Today's Matchups & Trends</div>
      </div>
      <div class="app-tile tile-red fade-up d7" onclick="showIframe('https://itsplaybook.com/member/steamalert/all', 'Stream Alerts')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div><div class="tile-label">Stream Alerts</div>
      </div>
      <div class="app-tile tile-indigo fade-up d8" onclick="showIframe('https://www.ipsports.net/ecps/cube-content/cube/video_podcast/video_podcast.html', 'Videos & Podcasts')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg></div><div class="tile-label">Videos & Podcasts</div>
      </div>
      <div class="app-tile tile-green fade-up d9" onclick="showIframe('https://www.ipsports.net/ecps/cube-content/cube/hcap_lounge2012.html', 'Betting Tools')">
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg></div><div class="tile-label">Betting Tools</div>
      </div>
    </div>

    <div class="grid-section-label">Featured Partner</div>
    <a class="odds-logic-tile fade-up d10" href="https://oddslogic.com/playbook" target="_blank" rel="noopener noreferrer">
      <div class="odds-text">
        <div class="odds-badge">⚡ Powered Tool</div>
        <div class="odds-title">OddsLogic</div>
        <div class="odds-url">oddslogic.com/playbooksports</div>
      </div>
      <div class="odds-cta">Click For 7-Day Trial →</div>
    </a>
  </div>

  <div class="app-footer">
    <p>© 2026 <span>PlaybookCube</span> · All Rights Reserved · Responsible Gaming</p>
  </div>
</div>


<!-- ══════════════════════════════════════
     SCREEN 2 — PAYMENT OPTIONS
══════════════════════════════════════ -->
<div id="screen-payment" class="screen">
  <nav class="top-nav">
    <div class="nav-logo">Playbook<em>Cube</em></div>
    <div class="nav-right">
      <div class="theme-toggle" role="group" aria-label="Theme">
        <button type="button" class="theme-btn active" id="btn-dark-pay" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn" id="btn-light-pay" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
      </div>
      <button class="nav-back" onclick="showMain()">← Back</button>
    </div>
  </nav>

  <div class="payment-screen-body">
    <div class="payment-breadcrumb">
      <a onclick="showMain()">Home</a><span>›</span>
      <span style="color:var(--text);">Payment Options</span>
    </div>
    <div class="payment-title">Alternative <span>Payment</span> Options</div>
    <p class="payment-subtitle">Buy Playbook Publications and Newsletters — choose your preferred payment method below.</p>

    <div class="pub-section-label">Choose Payment Method</div>
    <div class="payment-method-grid">
      <div class="pay-method-card cashapp-card active" id="card-cashapp" onclick="selectPayment('cashapp')">
        <div class="pay-logo-wrap cashapp-logo"><img src="{{ asset('img/cube/cashapp.webp') }}" alt="Cash App"></div>
        <div class="pay-method-name">Cash App</div>
        <div class="pay-method-tag">Instant · No fees</div>
      </div>
      <div class="pay-method-card paypal-card" id="card-paypal" onclick="selectPayment('paypal')">
        <div class="pay-logo-wrap paypal-logo"><img src="{{ asset('img/cube/paypal.webp') }}" alt="PayPal"></div>
        <div class="pay-method-name">PayPal</div>
        <div class="pay-method-tag">Secure · Buyer protection</div>
      </div>
      <div class="pay-method-card zelle-card" id="card-zelle" onclick="selectPayment('zelle')">
        <div class="pay-logo-wrap zelle-logo"><img src="{{ asset('img/cube/zelle.png') }}" alt="Zelle"></div>
        <div class="pay-method-name">Zelle</div>
        <div class="pay-method-tag">Bank transfer · Fast</div>
      </div>
    </div>

    <div class="pub-section-label">Select Publication</div>
    <div class="pub-list" id="pub-list">
      <div class="pub-item selected" data-pub-name="2025 Playbook Football Newsletter" data-pub-num="#16" onclick="selectPublication(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectPublication(this);}" role="button" tabindex="0"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Playbook Football Newsletter</div><div class="pub-num">#16</div></div></div><div class="pub-arrow">›</div></div>
      <div class="pub-item" data-pub-name="2025 Playbook NFL Totals Tipsheet" data-pub-num="#14" onclick="selectPublication(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectPublication(this);}" role="button" tabindex="0"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Playbook NFL Totals Tipsheet</div><div class="pub-num">#14</div></div></div><div class="pub-arrow">›</div></div>
      <div class="pub-item" data-pub-name="2025 Wise Guys Report" data-pub-num="#14" onclick="selectPublication(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectPublication(this);}" role="button" tabindex="0"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Wise Guys Report</div><div class="pub-num">#14</div></div></div><div class="pub-arrow">›</div></div>
      <div class="pub-item" data-pub-name="2025 Playbook Midweek Alert Late Newsletter" data-pub-num="#12" onclick="selectPublication(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectPublication(this);}" role="button" tabindex="0"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Playbook Midweek Alert Late Newsletter</div><div class="pub-num">#12</div></div></div><div class="pub-arrow">›</div></div>
    </div>

    <div id="pay-cashapp-section">
      <button class="pay-btn pay-btn-cashapp" onclick="showCashApp()">💵 Purchase Using Cash App</button>
    </div>
    <div id="pay-paypal-section" style="display:none;">
      <button class="pay-btn pay-btn-paypal" onclick="alert('Redirecting to PayPal...')">🅿️ Purchase Using PayPal</button>
    </div>
    <div id="pay-zelle-section" style="display:none;">
      <button class="pay-btn pay-btn-zelle" onclick="showZelle()">💜 Purchase Using Zelle</button>
    </div>

    <div class="or-divider">or</div>
    <button class="pay-btn pay-btn-secondary" onclick="showMain()">← Back to App</button>
    <div class="secure-badge">🔒 Secure Payment · SSL Encrypted · Playbook Sports</div>
  </div>
</div>


<!-- ══════════════════════════════════════
     SCREEN 3 — CASH APP REDIRECT
══════════════════════════════════════ -->
<div id="screen-cashapp" class="screen">
  <nav class="top-nav">
    <div class="nav-logo">Playbook<em>Cube</em></div>
    <div class="nav-right">
      <div class="theme-toggle" role="group" aria-label="Theme">
        <button type="button" class="theme-btn active" id="btn-dark-ca" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn" id="btn-light-ca" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
      </div>
      <button class="nav-back" onclick="showPayment()">← Back</button>
    </div>
  </nav>

  <div class="cashapp-screen-body">
    <div id="selected-pub-cashapp" class="selected-pub-banner" role="status"></div>
    <div class="cashapp-logo-big" style="background: #ffffff;"><img src="{{ asset('img/cube/cashapp.webp') }}" alt="Cash App"></div>
    <div class="cashapp-screen-title">Pay With <span>Cash App</span></div>
    <p style="font-size:0.8rem;color:var(--muted);margin-bottom:0.5rem;">Send payment to our official Cashtag:</p>
    <div class="cashapp-cashtag">$CMPlaybookSports</div>

    <div class="cashapp-copy-row" onclick="copyCashtag()">
      <div class="cashapp-copy-tag">$CMPlaybookSports</div>
      <button class="cashapp-copy-btn" id="copy-btn">Copy</button>
    </div>

    <p class="cashapp-screen-sub">
      Tap the button below to open Cash App and send your payment directly to <strong style="color:var(--cashapp);">$CMPlaybookSports</strong>. Include your publication name in the note!
    </p>

    <a class="cashapp-open-btn" href="https://cash.app/$CMPlaybookSports" target="_blank" rel="noopener noreferrer">
      💵 Open Cash App &amp; Pay Now
    </a>

    <div class="cashapp-steps">
      <div class="cashapp-steps-title">How it works</div>
      <div class="cashapp-step">
        <div class="cashapp-step-num">1</div>
        <div class="cashapp-step-text">Tap <strong>"Open Cash App & Pay Now"</strong> above or copy the Cashtag.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num">2</div>
        <div class="cashapp-step-text">Enter the <strong>amount</strong> for your selected publication.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num">3</div>
        <div class="cashapp-step-text">Add the <strong>publication name & issue number</strong> in the note field.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num">4</div>
        <div class="cashapp-step-text">Hit <strong>Pay</strong> — done! We'll send your publication shortly. 🎉</div>
      </div>
    </div>

    <div style="margin-top:1.5rem;width:100%;max-width:320px;">
      <button class="pay-btn pay-btn-secondary" onclick="showPayment()" style="margin-top:0;">← Choose Different Payment</button>
    </div>
    <div class="secure-badge" style="margin-top:1rem;">🔒 Powered by Cash App · Secure Payment</div>
  </div>
</div>


<!-- ══════════════════════════════════════
     SCREEN 3b — ZELLE
══════════════════════════════════════ -->
<div id="screen-zelle" class="screen">
  <nav class="top-nav">
    <div class="nav-logo">Playbook<em>Cube</em></div>
    <div class="nav-right">
      <div class="theme-toggle" role="group" aria-label="Theme">
        <button type="button" class="theme-btn active" id="btn-dark-z" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn" id="btn-light-z" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
      </div>
      <button class="nav-back" onclick="showPayment()">← Back</button>
    </div>
  </nav>

  <div class="cashapp-screen-body zelle-screen-body">
    <div id="selected-pub-zelle" class="selected-pub-banner" role="status"></div>
    <div class="cashapp-logo-big zelle-logo-big"><img src="{{ asset('img/cube/zelle.png') }}" alt="Zelle"></div>
    <div class="cashapp-screen-title">Pay With <span>Zelle</span></div>
    <p style="font-size:0.8rem;color:var(--muted);margin-bottom:0.5rem;">Send payment to our mobile number:</p>
    <div class="cashapp-cashtag zelle-phone-display">954-514-8888</div>

    <div class="cashapp-copy-row" onclick="copyZelleNumber()">
      <div class="cashapp-copy-tag zelle-copy-tag">9545148888</div>
      <button class="cashapp-copy-btn" id="copy-zelle-btn">Copy</button>
    </div>

    <p class="cashapp-screen-sub">
      Open your bank app or Zelle® app and send your payment to <strong style="color:var(--zelle);">954-514-8888</strong>. Include your <strong>publication name &amp; issue number</strong> in the memo!
    </p>

    <div class="cashapp-steps">
      <div class="cashapp-steps-title">How it works</div>
      <div class="cashapp-step">
        <div class="cashapp-step-num zelle-step-num">1</div>
        <div class="cashapp-step-text">Copy the number above or use <strong>954-514-8888</strong> in your bank or Zelle app.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num zelle-step-num">2</div>
        <div class="cashapp-step-text">Enter the <strong>amount</strong> for your selected publication.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num zelle-step-num">3</div>
        <div class="cashapp-step-text">Add the <strong>publication name &amp; issue number</strong> in the memo/message.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num zelle-step-num">4</div>
        <div class="cashapp-step-text">Send — we'll deliver your publication shortly. 🎉</div>
      </div>
    </div>

    <div style="margin-top:1.5rem;width:100%;max-width:320px;">
      <button class="pay-btn pay-btn-secondary" onclick="showPayment()" style="margin-top:0;">← Choose Different Payment</button>
    </div>
    <div class="secure-badge" style="margin-top:1rem;">🔒 Zelle® · Secure Bank Transfer</div>
  </div>
</div>


<!-- ══════════════════════════════════════
     SCREEN 4 — IFRAME VIEWER
══════════════════════════════════════ -->
<div id="screen-iframe" class="screen">
  <nav class="top-nav">
    <div class="nav-logo">Playbook<em>Cube</em></div>
    <div class="nav-right">
      <div class="theme-toggle" role="group" aria-label="Theme">
        <button type="button" class="theme-btn active" id="btn-dark-if" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn" id="btn-light-if" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
      </div>
      <button class="nav-back" onclick="showMain()">← Back</button>
    </div>
  </nav>

  <div class="iframe-title-bar">
    <span id="iframe-title"></span>
  </div>

  <div style="height:3px;background:var(--bg-2);overflow:hidden;flex-shrink:0;">
    <div id="iframe-progress" style="height:100%;width:0%;background:var(--orange);transition:width 0.4s ease;"></div>
  </div>

  <div style="flex:1;display:flex;flex-direction:column;position:relative;">
    <iframe id="main-iframe" src="" style="flex:1;width:100%;border:none;display:block;" allowfullscreen onload="iframeLoaded()"></iframe>
    <div class="iframe-blocked-msg" id="iframe-blocked">
      <div style="font-size:3rem;margin-bottom:0.75rem;">🔒</div>
      <h3>Site Blocked</h3>
      <p>This site doesn't allow embedding. Open it directly in a new tab instead.</p>
      <a id="iframe-ext-link" href="#" target="_blank"
        style="background:var(--orange);color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;padding:0.75rem 1.75rem;border-radius:6px;text-decoration:none;">
        Open in New Tab →
      </a>
    </div>
  </div>

  <div class="iframe-bottom-bar">
    <span class="iframe-url-txt" id="iframe-url-display"></span>
    <a class="iframe-open-link" id="iframe-open-btn" href="#" target="_blank">Open ↗</a>
  </div>
</div>


<script>
  /* ── THEME (system preference + localStorage) ── */
  const TOGGLES = ['main','pay','ca','z','if'];
  const STORAGE_KEY = 'playbook-cube-theme';

  function setTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    try { localStorage.setItem(STORAGE_KEY, t); } catch (e) {}
    TOGGLES.forEach(id => {
      const d = document.getElementById('btn-dark-'  + id);
      const l = document.getElementById('btn-light-' + id);
      if (!d || !l) return;
      d.classList.toggle('active', t === 'dark');
      l.classList.toggle('active', t === 'light');
    });
  }

  function initTheme() {
    var saved = null;
    try { saved = localStorage.getItem(STORAGE_KEY); } catch (e) {}
    if (saved === 'dark' || saved === 'light') {
      setTheme(saved);
      return;
    }
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches)
      setTheme('light');
    else
      setTheme('dark');
  }
  initTheme();
  if (window.matchMedia) window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
    try { if (localStorage.getItem(STORAGE_KEY)) return; } catch (e) {}
    setTheme(e.matches ? 'dark' : 'light');
  });

  /* ── NAVIGATION ── */
  function hideAll() {
    document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
    window.scrollTo(0,0);
  }

  function showMain() {
    hideAll();
    document.getElementById('screen-main').classList.add('active');
    document.getElementById('main-iframe').src = '';
  }

  function showPayment() {
    hideAll();
    document.getElementById('screen-payment').classList.add('active');
  }

  var selectedPublication = { name: '2025 Playbook Football Newsletter', num: '#16' };

  function selectPublication(el) {
    var list = document.getElementById('pub-list');
    if (list) list.querySelectorAll('.pub-item').forEach(function(item) { item.classList.remove('selected'); });
    el.classList.add('selected');
    selectedPublication = { name: el.getAttribute('data-pub-name') || '', num: el.getAttribute('data-pub-num') || '' };
  }

  function updateSelectedPubBanner(containerId) {
    var el = document.getElementById(containerId);
    if (!el) return;
    if (!selectedPublication.name) { el.innerHTML = ''; el.classList.remove('has-content'); return; }
    el.innerHTML = '<div class="selected-pub-label">Paying for</div><span class="selected-pub-name">' + (selectedPublication.name || '').replace(/</g, '&lt;') + '</span> <span class="selected-pub-num">' + (selectedPublication.num || '').replace(/</g, '&lt;') + '</span>';
    el.classList.add('has-content');
  }

  function showCashApp() {
    hideAll();
    updateSelectedPubBanner('selected-pub-cashapp');
    document.getElementById('screen-cashapp').classList.add('active');
  }

  function showZelle() {
    hideAll();
    updateSelectedPubBanner('selected-pub-zelle');
    document.getElementById('screen-zelle').classList.add('active');
  }

  function showIframe(url, title) {
    hideAll();
    document.getElementById('screen-iframe').classList.add('active');
    document.getElementById('iframe-blocked').style.display = 'none';
    document.getElementById('main-iframe').style.display = 'block';
    document.getElementById('iframe-title').textContent = title;
    document.getElementById('iframe-url-display').textContent = url;
    document.getElementById('iframe-open-btn').href = url;
    document.getElementById('iframe-ext-link').href = url;

    const bar = document.getElementById('iframe-progress');
    bar.style.width = '0%';
    setTimeout(() => { bar.style.width = '60%'; }, 50);
    setTimeout(() => { bar.style.width = '85%'; }, 700);
    document.getElementById('main-iframe').src = url;
  }

  function iframeLoaded() {
    const bar = document.getElementById('iframe-progress');
    if (bar) bar.style.width = '100%';
    setTimeout(function() {
      if (bar) { bar.style.opacity = '0'; setTimeout(function() { bar.style.width = '0%'; bar.style.opacity = '1'; }, 400); }
    }, 300);
    // Keep iframe visible. Don't check contentDocument: cross-origin iframes throw when accessed,
    // so we would wrongly show "Site Blocked" even when the page loaded (e.g. ipsports, cube-app).
    document.getElementById('iframe-blocked').style.display = 'none';
    var iframe = document.getElementById('main-iframe');
    if (iframe) iframe.style.display = 'block';
  }

  /* ── PAYMENT METHOD ── */
  function selectPayment(method) {
    ['cashapp','paypal','zelle'].forEach(m => document.getElementById('card-'+m).classList.remove('active'));
    document.getElementById('card-'+method).classList.add('active');
    document.getElementById('pay-cashapp-section').style.display = method==='cashapp' ? 'block' : 'none';
    document.getElementById('pay-paypal-section').style.display  = method==='paypal'  ? 'block' : 'none';
    document.getElementById('pay-zelle-section').style.display    = method==='zelle'   ? 'block' : 'none';
  }

  /* ── COPY CASHTAG ── */
  function copyZelleNumber() {
    const num = '9545148888';
    if (navigator.clipboard) {
      navigator.clipboard.writeText(num);
    } else {
      const ta = document.createElement('textarea');
      ta.value = num; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
    }
    const btn = document.getElementById('copy-zelle-btn');
    btn.textContent = '✓ Copied!'; btn.classList.add('copied');
    setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2200);
  }

  function copyCashtag() {
    const tag = '$CMPlaybookSports';
    if (navigator.clipboard) {
      navigator.clipboard.writeText(tag);
    } else {
      const ta = document.createElement('textarea');
      ta.value = tag; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
    }
    const btn = document.getElementById('copy-btn');
    btn.textContent = '✓ Copied!'; btn.classList.add('copied');
    setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2200);
  }
</script>
</body>
</html>
