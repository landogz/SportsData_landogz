<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Playbook Cube — Next Gen Sports Gaming</title>
  <script>
    (function(){
      var s; try { s = localStorage.getItem('playbook-cube-theme'); } catch(e){}
      if (s === 'light' || s === 'dark') { document.documentElement.setAttribute('data-theme', s); return; }
      document.documentElement.setAttribute('data-theme', 'light');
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
    .paypal-screen-body .cashapp-screen-title span { color: var(--paypal); }
    .paypal-logo-big {
      background: linear-gradient(135deg, #0070f3 0%, #003087 100%) !important;
      color: #fff;
      font-family: 'Bebas Neue', sans-serif;
      font-size: 2.2rem;
      letter-spacing: 0.06em;
      box-shadow: 0 12px 36px rgba(0, 112, 243, 0.35);
      animation: none;
    }
    [data-theme="dark"] .paypal-logo-big { box-shadow: 0 12px 32px rgba(0, 112, 243, 0.3); }
    .paypal-note {
      width: 100%;
      max-width: 320px;
      margin: 0.65rem 0 0.5rem;
      padding: 0.8rem 0.9rem;
      border-radius: 10px;
      border: 1px solid rgba(0, 112, 243, 0.35);
      background: rgba(0, 112, 243, 0.16);
      color: #0b3c78;
      font-size: 0.82rem;
      line-height: 1.45;
      text-align: center;
    }
    [data-theme="dark"] .paypal-note {
      background: rgba(0, 112, 243, 0.18);
      color: #d6ebff;
      border-color: rgba(102, 178, 255, 0.45);
    }
    .paypal-step-num {
      background: rgba(0, 112, 243, 0.2) !important;
      border-color: rgba(0, 112, 243, 0.45) !important;
      color: var(--text) !important;
    }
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
      white-space: nowrap;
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
        <button type="button" class="theme-btn" id="btn-dark-main" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn active" id="btn-light-main" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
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
        <div class="tile-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg></div><div class="tile-label">E-Wallet</div>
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
        <button type="button" class="theme-btn" id="btn-dark-pay" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn active" id="btn-light-pay" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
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
        <div class="pay-logo-wrap cashapp-logo"><img src="data:image/webp;base64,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" alt="Cash App"></div>
        <div class="pay-method-name">Cash App</div>
        <div class="pay-method-tag">Instant · No fees</div>
      </div>
      <div class="pay-method-card paypal-card" id="card-paypal" onclick="selectPayment('paypal')">
        <div class="pay-logo-wrap paypal-logo"><img src="data:image/webp;base64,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" alt="PayPal"></div>
        <div class="pay-method-name">PayPal</div>
        <div class="pay-method-tag">Secure · Buyer protection</div>
      </div>
      <div class="pay-method-card zelle-card" id="card-zelle" onclick="selectPayment('zelle')">
        <div class="pay-logo-wrap zelle-logo"><img src="data:image/webp;base64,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" alt="Zelle"></div>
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
      <button class="pay-btn pay-btn-paypal" onclick="showPayPalRedirect()">🅿️ Purchase Using PayPal</button>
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
     SCREEN 3a — PAYPAL
══════════════════════════════════════ -->
<div id="screen-paypal" class="screen">
  <nav class="top-nav">
    <div class="nav-logo">Playbook<em>Cube</em></div>
    <div class="nav-right">
      <div class="theme-toggle" role="group" aria-label="Theme">
        <button type="button" class="theme-btn" id="btn-dark-pp" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn active" id="btn-light-pp" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
      </div>
      <button class="nav-back" onclick="showPayment()">← Back</button>
    </div>
  </nav>

  <div class="cashapp-screen-body paypal-screen-body">
    <div id="selected-pub-paypal" class="selected-pub-banner" role="status"></div>
    <div class="cashapp-logo-big paypal-logo-big"><img src="data:image/webp;base64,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" alt="PayPal"></div>
    <div class="cashapp-screen-title">Pay With <span>PayPal</span></div>
    <div class="paypal-note" aria-live="polite">Redirecting to PayPal...</div>

    <p class="cashapp-screen-sub">
      You will be redirected to secure PayPal checkout. Include your <strong>publication name &amp; issue number</strong> in notes when available so we can deliver faster.
    </p>

    <div class="cashapp-steps">
      <div class="cashapp-steps-title">How it works</div>
      <div class="cashapp-step">
        <div class="cashapp-step-num paypal-step-num">1</div>
        <div class="cashapp-step-text">Review your selected publication above.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num paypal-step-num">2</div>
        <div class="cashapp-step-text">Continue to PayPal secure checkout.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num paypal-step-num">3</div>
        <div class="cashapp-step-text">Complete payment and confirm your contact details.</div>
      </div>
      <div class="cashapp-step">
        <div class="cashapp-step-num paypal-step-num">4</div>
        <div class="cashapp-step-text">Payment confirmed — we'll deliver your publication shortly. 🎉</div>
      </div>
    </div>

    <div style="margin-top:1.5rem;width:100%;max-width:320px;">
      <button class="pay-btn pay-btn-secondary" onclick="showPayment()" style="margin-top:0;">← Choose Different Payment</button>
    </div>
    <div class="secure-badge" style="margin-top:1rem;">🔒 PayPal · Secure Buyer Protection</div>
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
        <button type="button" class="theme-btn" id="btn-dark-ca" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn active" id="btn-light-ca" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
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
        <button type="button" class="theme-btn" id="btn-dark-z" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn active" id="btn-light-z" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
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
        <button type="button" class="theme-btn" id="btn-dark-if" onclick="setTheme('dark')" title="Switch to Dark mode" aria-label="Switch to Dark mode">🌙</button>
        <button type="button" class="theme-btn active" id="btn-light-if" onclick="setTheme('light')" title="Switch to Light mode" aria-label="Switch to Light mode">☀️</button>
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
    setTheme('light');
  }
  initTheme();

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

  function showPayPalRedirect() {
    hideAll();
    updateSelectedPubBanner('selected-pub-paypal');
    document.getElementById('screen-paypal').classList.add('active');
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
@include('partials.google-analytics')
</body>
</html>
