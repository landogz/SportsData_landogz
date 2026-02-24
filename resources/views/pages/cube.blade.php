<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Playbook Cube — Next Gen Sports Gaming</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400&family=Barlow+Condensed:wght@600;700;900&display=swap" rel="stylesheet"/>
  <style>
    /* ══════════════════════════════════════
       THEME VARIABLES
    ══════════════════════════════════════ */
    [data-theme="dark"] {
      --bg:         #18181B;
      --bg-2:       #222226;
      --bg-3:       #2C2C31;
      --bg-4:       #38383F;
      --text:       #F4F4EF;
      --muted:      #888892;
      --border:     rgba(255,255,255,0.07);
      --border-2:   rgba(255,255,255,0.14);
      --nav-bg:     rgba(24,24,27,0.97);
      --label-line: rgba(255,255,255,0.07);
      --shadow:     rgba(0,0,0,0.5);
      --pub-hover:  #2C2C31;
      --divider:    rgba(255,255,255,0.08);
      --footer-txt: #444;
    }
    [data-theme="light"] {
      --bg:         #F5F5F0;
      --bg-2:       #FFFFFF;
      --bg-3:       #EDEDE8;
      --bg-4:       #E0E0DB;
      --text:       #1A1A1C;
      --muted:      #6B6B75;
      --border:     rgba(0,0,0,0.08);
      --border-2:   rgba(0,0,0,0.15);
      --nav-bg:     rgba(245,245,240,0.97);
      --label-line: rgba(0,0,0,0.08);
      --shadow:     rgba(0,0,0,0.12);
      --pub-hover:  #EDEDE8;
      --divider:    rgba(0,0,0,0.1);
      --footer-txt: #aaa;
    }
    :root {
      --orange:        #E07400;
      --orange-bright: #FF8C00;
      --cashapp:       #00D244;
      --paypal:        #0070F3;
      --zelle:         #6D1ED4;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Barlow', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      transition: background 0.3s, color 0.3s;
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
      display: flex; align-items: center;
      justify-content: space-between;
      padding: 0 1.25rem;
      position: sticky; top: 0; z-index: 50;
      flex-shrink: 0; gap: 0.75rem;
      transition: background 0.3s;
    }
    .nav-logo {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.5rem; letter-spacing: 0.08em;
      color: var(--text); flex-shrink: 0;
      transition: color 0.3s;
    }
    .nav-logo em { color: var(--orange); font-style: normal; }
    .nav-right { display: flex; align-items: center; gap: 0.6rem; }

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
    .theme-btn.active {
      background: var(--orange); color: #fff;
      box-shadow: 0 2px 8px rgba(224,116,0,0.35);
    }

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
    .hero-text h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(1.7rem,4vw,2.6rem);
      letter-spacing: 0.03em; line-height: 0.95;
      margin-bottom: 0.5rem; color: var(--text); transition: color 0.3s;
    }
    .hero-text h1 span { color: var(--orange); }
    .hero-text p { font-size: 0.8rem; color: var(--muted); line-height: 1.65; max-width: 360px; }

    /* APP GRID */
    .app-grid-wrap { flex: 1; padding: 1.25rem 1rem 2rem; max-width: 680px; margin: 0 auto; width: 100%; }
    .grid-section-label {
      font-size: 0.62rem; font-weight: 700;
      letter-spacing: 0.16em; text-transform: uppercase;
      color: var(--muted); margin-bottom: 0.7rem; padding-left: 0.2rem;
      display: flex; align-items: center; gap: 0.5rem;
    }
    .grid-section-label::after { content: ''; flex: 1; height: 1px; background: var(--label-line); }
    .app-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 9px; margin-bottom: 1.25rem; }
    .app-tile {
      aspect-ratio: 1; border-radius: 14px;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      gap: 7px; cursor: pointer; position: relative; overflow: hidden;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
      border: 1px solid rgba(255,255,255,0.06); text-decoration: none;
    }
    .app-tile::before { content: ''; position: absolute; inset: 0; background: rgba(255,255,255,0); transition: background 0.18s; }
    .app-tile:hover { transform: scale(1.04) translateY(-2px); box-shadow: 0 16px 40px var(--shadow); }
    .app-tile:hover::before { background: rgba(255,255,255,0.08); }
    .app-tile:active { transform: scale(0.97); }
    .tile-icon { font-size: 1.9rem; line-height: 1; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); }
    .tile-label {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 0.65rem; font-weight: 700;
      letter-spacing: 0.08em; text-transform: uppercase;
      color: #fff; text-align: center; line-height: 1.2;
      padding: 0 5px; text-shadow: 0 1px 3px rgba(0,0,0,0.4);
    }
    .tile-orange { background: linear-gradient(145deg,#E07400,#B85C00); }
    .tile-purple { background: linear-gradient(145deg,#7C3AED,#5B21B6); }
    .tile-blue   { background: linear-gradient(145deg,#2563EB,#1D4ED8); }
    .tile-navy   { background: linear-gradient(145deg,#1E40AF,#1E3A8A); }
    .tile-red    { background: linear-gradient(145deg,#DC2626,#B91C1C); }
    .tile-amber  { background: linear-gradient(145deg,#D97706,#B45309); }
    .tile-teal   { background: linear-gradient(145deg,#0D9488,#0F766E); }
    .tile-indigo { background: linear-gradient(145deg,#4F46E5,#4338CA); }
    .tile-green  { background: linear-gradient(145deg,#16A34A,#15803D); }

    .odds-logic-tile {
      grid-column: span 3; aspect-ratio: unset; min-height: 76px;
      flex-direction: row; justify-content: space-between;
      padding: 1rem 1.2rem; border-radius: 14px;
      background: linear-gradient(135deg,#0F172A,#1E293B,#0F172A);
      border: 1px solid rgba(99,102,241,0.3);
      cursor: pointer; display: flex; align-items: center;
      overflow: hidden; position: relative; text-decoration: none; transition: all 0.2s;
    }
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
    }
    .odds-logic-tile:hover .odds-cta { background: #6366F1; }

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
    .pub-section-label { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.7rem; display: flex; align-items: center; gap: 0.5rem; }
    .pub-section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    .payment-method-grid { display: grid; grid-template-columns: 1fr; gap: 10px; margin-bottom: 1.75rem; }
    .pay-method-card { background: var(--bg-2); border: 2px solid var(--border); border-radius: 14px; padding: 1.25rem 0.85rem; display: flex; flex-direction: column; align-items: center; gap: 0.65rem; cursor: pointer; transition: all 0.22s; }
    .pay-method-card:hover { transform: translateY(-3px); box-shadow: 0 12px 36px var(--shadow); }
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
    .pay-btn { width: 100%; padding: 0.95rem; border-radius: 10px; border: none; font-family: 'Barlow Condensed', sans-serif; font-size: 1rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.55rem; }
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
    .cashapp-copy-row {
      display: flex; align-items: center; gap: 0.5rem;
      background: var(--bg-2); border: 1px solid var(--border-2);
      border-radius: 8px; padding: 0.65rem 0.9rem;
      margin: 1rem 0; max-width: 320px; width: 100%;
      cursor: pointer; transition: border-color 0.2s;
    }
    .cashapp-copy-row:hover { border-color: var(--cashapp); }
    .cashapp-copy-tag { flex: 1; font-family: monospace; font-size: 0.9rem; font-weight: 700; color: var(--cashapp); text-align: left; }
    .cashapp-copy-btn { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); border: 1px solid var(--border-2); background: var(--bg-3); padding: 0.25rem 0.6rem; border-radius: 4px; cursor: pointer; transition: all 0.2s; white-space: nowrap; }
    .cashapp-copy-btn:hover { border-color: var(--cashapp); color: var(--cashapp); }
    .cashapp-copy-btn.copied { background: var(--cashapp); color: #000; border-color: var(--cashapp); }
    .cashapp-steps { text-align: left; width: 100%; max-width: 320px; margin-top: 1.5rem; }
    .cashapp-steps-title { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.75rem; }
    .cashapp-step { display: flex; gap: 0.75rem; align-items: flex-start; margin-bottom: 0.65rem; }
    .cashapp-step-num { width: 22px; height: 22px; border-radius: 50%; background: rgba(0,210,68,0.15); border: 1px solid rgba(0,210,68,0.3); color: var(--cashapp); font-size: 0.7rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
    .cashapp-step-text { font-size: 0.78rem; color: var(--muted); line-height: 1.55; }
    .cashapp-step-text strong { color: var(--text); font-weight: 600; }

    /* ZELLE SCREEN (reuse cashapp layout, zelle colors) */
    .zelle-logo-big { background: var(--zelle); box-shadow: 0 12px 36px rgba(109,30,212,0.35); padding: 14px; overflow: hidden; }
    .zelle-logo-big img { width: 100%; height: 100%; object-fit: contain; display: block; }
    .zelle-screen-body .cashapp-screen-title span { color: var(--zelle); }
    .zelle-phone-display { color: var(--zelle); background: rgba(109,30,212,0.1); border-color: rgba(109,30,212,0.3); }
    .zelle-copy-tag { color: var(--zelle); }
    .cashapp-copy-row:hover { border-color: inherit; }
    .zelle-screen-body .cashapp-copy-row:hover { border-color: var(--zelle); }
    .zelle-step-num { background: rgba(109,30,212,0.15); border-color: rgba(109,30,212,0.3); color: var(--zelle); }

    /* IFRAME SCREEN */
    .iframe-bottom-bar { background: var(--bg-2); border-top: 1px solid var(--border); padding: 0.55rem 1rem; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0; transition: background 0.3s; }
    .iframe-url-txt { font-size: 0.65rem; color: var(--muted); font-family: monospace; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 70%; }
    .iframe-open-link { font-size: 0.65rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--orange); text-decoration: none; white-space: nowrap; transition: color 0.2s; }
    .iframe-open-link:hover { color: var(--orange-bright); }
    .iframe-blocked-msg { display: none; flex: 1; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; text-align: center; background: var(--bg); }
    .iframe-blocked-msg h3 { font-family: 'Bebas Neue', sans-serif; font-size: 1.7rem; letter-spacing: 0.05em; margin-bottom: 0.5rem; color: var(--text); }
    .iframe-blocked-msg p { font-size: 0.82rem; color: var(--muted); max-width: 300px; line-height: 1.6; margin-bottom: 1.25rem; }

    /* ANIMATIONS */
    @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
    .fade-up { animation: fadeUp 0.5s ease forwards; }
    .d1  { animation-delay:0.05s; opacity:0; } .d2  { animation-delay:0.10s; opacity:0; }
    .d3  { animation-delay:0.15s; opacity:0; } .d4  { animation-delay:0.20s; opacity:0; }
    .d5  { animation-delay:0.25s; opacity:0; } .d6  { animation-delay:0.30s; opacity:0; }
    .d7  { animation-delay:0.35s; opacity:0; } .d8  { animation-delay:0.40s; opacity:0; }
    .d9  { animation-delay:0.45s; opacity:0; } .d10 { animation-delay:0.50s; opacity:0; }

    /* Payment method grid: 1 col mobile, 2 col tablet, 3 col desktop */
    @media (min-width: 481px) {
      .payment-method-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 640px) {
      .payment-method-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
    }
    @media (max-width:480px) {
      .hero-inner { flex-direction:column; align-items:flex-start; }
      .hero-phone { display:none; }
      .pay-method-card { padding: 1rem 0.75rem; }
      .pay-logo-wrap { width: 44px; height: 44px; font-size: 1.4rem; }
      .pay-method-name { font-size: 0.75rem; }
      .pay-method-tag { font-size: 0.6rem; }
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
      <div class="theme-toggle">
        <button class="theme-btn active" id="btn-dark-main" onclick="setTheme('dark')" title="Dark">🌙</button>
        <button class="theme-btn"        id="btn-light-main" onclick="setTheme('light')" title="Light">☀️</button>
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
          <div class="hp-tile" style="background:#0D9488"><span class="ti">⚡</span><span>Steam</span></div>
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
        <div class="tile-icon">👥</div><div class="tile-label">Expert Picks</div>
      </div>
      <div class="app-tile tile-purple fade-up d2" onclick="showIframe('{{ url('/cube/lines-proxy') }}?sport=nfl&period=0', 'Scores & Lines')">
        <div class="tile-icon">📊</div><div class="tile-label">Scores & Lines</div>
      </div>
      <div class="app-tile tile-blue fade-up d3" onclick="showIframe('https://cube-app.com/login-register', 'Login / Register')">
        <div class="tile-icon">🔒</div><div class="tile-label">Login Register</div>
      </div>
      <div class="app-tile tile-navy fade-up d4" onclick="showIframe('https://www.ipsports.net/ecps/cube-content/cube/cappers_report_card.php', 'Handicappers Report Card')">
        <div class="tile-icon">📋</div><div class="tile-label">Handicappers Report Card</div>
      </div>
      <div class="app-tile tile-red fade-up d5" onclick="showPayment()">
        <div class="tile-icon">📰</div><div class="tile-label">Newsletters & Publications</div>
      </div>
      <div class="app-tile tile-amber fade-up d6" onclick="alert('Coming soon')">
        <div class="tile-icon">📈</div><div class="tile-label">Today's Matchups & Trends</div>
      </div>
      <div class="app-tile tile-teal fade-up d7" onclick="showIframe('https://itsplaybook.com/member/steamalert/all', 'Steam Alerts')">
        <div class="tile-icon">⚡</div><div class="tile-label">Steam Alerts</div>
      </div>
      <div class="app-tile tile-indigo fade-up d8" onclick="showIframe('https://www.ipsports.net/ecps/cube-content/cube/video_podcast/video_podcast.html', 'Videos & Podcasts')">
        <div class="tile-icon">🎬</div><div class="tile-label">Videos & Podcasts</div>
      </div>
      <div class="app-tile tile-green fade-up d9" onclick="showIframe('https://www.ipsports.net/ecps/cube-content/cube/hcap_lounge2012.html', 'Betting Tools')">
        <div class="tile-icon">🛠️</div><div class="tile-label">Betting Tools</div>
      </div>
    </div>

    <div class="grid-section-label">Featured Partner</div>
    <a class="odds-logic-tile fade-up d10" href="#" onclick="event.preventDefault();showIframe('https://oddslogic.com/playbook','OddsLogic Tool')">
      <div class="odds-text">
        <div class="odds-badge">⚡ Powered Tool</div>
        <div class="odds-title">OddsLogic</div>
        <div class="odds-url">oddslogic.com/playbooksports</div>
      </div>
      <div class="odds-cta">Click For 1-Day Trial →</div>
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
      <div class="theme-toggle">
        <button class="theme-btn active" id="btn-dark-pay" onclick="setTheme('dark')">🌙</button>
        <button class="theme-btn"        id="btn-light-pay" onclick="setTheme('light')">☀️</button>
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
    <div class="pub-list">
      <div class="pub-item"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Playbook Football Newsletter</div><div class="pub-num">#16</div></div></div><div class="pub-arrow">›</div></div>
      <div class="pub-item"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Playbook NFL Totals Tipsheet</div><div class="pub-num">#14</div></div></div><div class="pub-arrow">›</div></div>
      <div class="pub-item"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Wise Guys Report</div><div class="pub-num">#14</div></div></div><div class="pub-arrow">›</div></div>
      <div class="pub-item"><div class="pub-item-left"><div class="pub-dot"></div><div><div class="pub-name">2025 Playbook Midweek Alert Late Newsletter</div><div class="pub-num">#12</div></div></div><div class="pub-arrow">›</div></div>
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
      <div class="theme-toggle">
        <button class="theme-btn active" id="btn-dark-ca" onclick="setTheme('dark')">🌙</button>
        <button class="theme-btn"        id="btn-light-ca" onclick="setTheme('light')">☀️</button>
      </div>
      <button class="nav-back" onclick="showPayment()">← Back</button>
    </div>
  </nav>

  <div class="cashapp-screen-body">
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

    <a class="cashapp-open-btn" href="https://cash.app/{{ '$' }}CMPlaybookSports" onclick="event.preventDefault(); showIframe('https://cash.app/{{ '$' }}CMPlaybookSports', 'Cash App');">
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
      <div class="theme-toggle">
        <button class="theme-btn active" id="btn-dark-z" onclick="setTheme('dark')">🌙</button>
        <button class="theme-btn" id="btn-light-z" onclick="setTheme('light')">☀️</button>
      </div>
      <button class="nav-back" onclick="showPayment()">← Back</button>
    </div>
  </nav>

  <div class="cashapp-screen-body zelle-screen-body">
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
      <div class="theme-toggle">
        <button class="theme-btn active" id="btn-dark-if" onclick="setTheme('dark')">🌙</button>
        <button class="theme-btn"        id="btn-light-if" onclick="setTheme('light')">☀️</button>
      </div>
      <span id="iframe-title" style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);"></span>
      <button class="nav-back" onclick="showMain()">← Back</button>
    </div>
  </nav>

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
  /* ── THEME ── */
  const TOGGLES = ['main','pay','ca','z','if'];

  function setTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    TOGGLES.forEach(id => {
      const d = document.getElementById('btn-dark-'  + id);
      const l = document.getElementById('btn-light-' + id);
      if (!d || !l) return;
      d.classList.toggle('active', t === 'dark');
      l.classList.toggle('active', t === 'light');
    });
  }

  setTheme('dark'); // default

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

  function showCashApp() {
    hideAll();
    document.getElementById('screen-cashapp').classList.add('active');
  }

  function showZelle() {
    hideAll();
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
    var iframe = document.getElementById('main-iframe');
    var blockedEl = document.getElementById('iframe-blocked');
    try {
      if (!iframe) return;
      var doc = iframe.contentDocument || (iframe.contentWindow && iframe.contentWindow.document);
      if (!doc || !doc.body) throw new Error('blocked');
      blockedEl.style.display = 'none';
      iframe.style.display = 'block';
    } catch (e) {
      iframe.style.display = 'none';
      blockedEl.style.display = 'flex';
    }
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
