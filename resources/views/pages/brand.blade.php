@extends('layouts.default')

@section('content')
@php
  $b = $brand ?? config('brand');
  $colors = $b['colors'] ?? [];
  $stats = $b['stats'] ?? [];
  $coreProducts = $b['core_products'] ?? [];
  $siteFeatures = $b['site_features'] ?? [];
  $ecosystem = $b['ecosystem'] ?? [];
  $voice = $b['voice'] ?? [];
  $contact = $b['contact'] ?? [];
  $mission = $b['mission'] ?? [];
  $typography = $b['typography'] ?? [];
@endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Georgia&display=swap" rel="stylesheet">
<style>
  .sd-brand {
    --midnight: #1A1A1A;
    --charcoal: #2B2B2B;
    --orange: #F26522;
    --orange-dim: #3A3A3A;
    --white: #FFFFFF;
    --light: #F5F5F5;
    --muted: #999999;
    --silver: #DDDDDD;
    --text: #000000;
    font-family: 'Times New Roman', Times, Georgia, serif;
    color: var(--text);
    line-height: 1.55;
    margin: 0 -15px;
    overflow-x: hidden;
  }

  .sd-brand *,
  .sd-brand *::before,
  .sd-brand *::after {
    box-sizing: border-box;
  }

  .sd-brand h1,
  .sd-brand h2,
  .sd-brand h3,
  .sd-brand .sd-display {
    font-family: Georgia, 'Times New Roman', serif;
    font-weight: 700;
    letter-spacing: 0.02em;
  }

  /* ── Hero (deck slide 1 — two column) ── */
  .sd-hero {
    position: relative;
    background: var(--midnight);
    min-height: min(88vh, 680px);
    padding: clamp(40px, 6vw, 64px) clamp(20px, 4vw, 40px);
    border-left: 8px solid var(--orange);
    border-top: 6px solid var(--orange);
    border-right: 8px solid var(--orange-dim);
    border-bottom: 6px solid var(--orange-dim);
  }

  .sd-hero-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr minmax(260px, 340px);
    gap: clamp(32px, 5vw, 56px);
    align-items: center;
    min-height: min(70vh, 560px);
  }

  .sd-hero-copy {
    text-align: left;
  }

  .sd-display {
    font-size: clamp(3.25rem, 9vw, 5.75rem);
    line-height: 0.92;
    margin: 0;
    text-transform: uppercase;
  }

  .sd-display .line-white { color: var(--white); display: block; }
  .sd-display .line-orange { color: var(--orange); display: block; }

  .sd-hero-rule {
    width: min(280px, 70%);
    height: 3px;
    background: var(--orange);
    margin: clamp(24px, 4vw, 36px) 0 clamp(28px, 4vw, 40px);
  }

  .sd-hero-meta {
    font-size: clamp(0.75rem, 1.6vw, 0.88rem);
    color: var(--muted);
    margin: 0 0 10px;
    letter-spacing: 0.3px;
  }

  .sd-hero-urls {
    font-size: clamp(0.82rem, 1.8vw, 0.95rem);
    color: var(--orange);
    font-weight: 600;
    letter-spacing: 0.4px;
    margin: 0;
  }

  .sd-hero-assets {
    display: flex;
    flex-direction: column;
    gap: clamp(20px, 3vw, 32px);
    border-left: 1px solid rgba(255, 255, 255, 0.08);
    padding-left: clamp(20px, 3vw, 32px);
  }

  .sd-hero-asset {
    text-align: center;
  }

  .sd-hero-asset-visual {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100px;
    margin-bottom: 10px;
  }

  .sd-hero-asset-visual img {
    max-width: 100%;
    max-height: 120px;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 6px 20px rgba(0, 0, 0, 0.35));
  }

  .sd-hero-asset--knockout .sd-hero-asset-visual {
    background: transparent;
    min-height: 100px;
    padding: 0;
  }

  .sd-hero-asset--knockout .sd-hero-asset-visual img {
    max-height: 120px;
    width: auto;
    max-width: 100%;
    filter: drop-shadow(0 6px 20px rgba(0, 0, 0, 0.35));
  }

  .sd-hero-asset--bar .sd-hero-asset-visual {
    background: transparent;
    padding: 0;
    min-height: 100px;
  }

  .sd-hero-asset--bar .sd-hero-asset-visual img {
    max-height: 120px;
    width: auto;
    max-width: 100%;
    filter: drop-shadow(0 6px 20px rgba(0, 0, 0, 0.35));
  }

  .sd-hero-asset-tagline {
    font-family: Georgia, serif;
    font-style: italic;
    font-size: clamp(0.85rem, 1.8vw, 1rem);
    color: var(--silver);
    margin: 0;
    line-height: 1.4;
  }

  .sd-hero-asset-subline {
    font-family: Georgia, serif;
    font-style: normal;
    font-size: clamp(0.8rem, 1.6vw, 0.95rem);
    font-weight: 600;
    color: var(--orange);
    margin: 6px 0 0;
    line-height: 1.35;
    letter-spacing: 0.02em;
  }

  @media (max-width: 768px) {
    .sd-hero-grid {
      grid-template-columns: 1fr;
      min-height: auto;
    }

    .sd-hero-copy { text-align: center; }

    .sd-hero-rule { margin-left: auto; margin-right: auto; }

    .sd-hero-assets {
      border-left: none;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-left: 0;
      padding-top: 28px;
    }
  }

  /* ── Sticky nav ── */
  .sd-nav {
    position: sticky;
    top: 0;
    z-index: 50;
    background: var(--charcoal);
    border-bottom: 3px solid var(--orange);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 4px 0;
    padding: 0;
  }

  .sd-nav a {
    color: var(--silver);
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 14px clamp(10px, 2vw, 18px);
    transition: color 0.2s, background 0.2s;
    white-space: nowrap;
  }

  .sd-nav a:hover,
  .sd-nav a:focus {
    color: var(--white);
    background: rgba(242, 101, 34, 0.15);
    outline: none;
  }

  /* ── Section shells ── */
  .sd-section {
    padding: clamp(48px, 8vw, 72px) clamp(20px, 5vw, 40px);
  }

  .sd-section--light { background: var(--light); }
  .sd-section--dark { background: var(--midnight); color: var(--white); }
  .sd-section--charcoal { background: var(--charcoal); color: var(--white); }

  .sd-wrap {
    max-width: 1100px;
    margin: 0 auto;
  }

  .sd-section-head {
    margin-bottom: clamp(28px, 5vw, 40px);
    padding-bottom: 16px;
    border-bottom: 3px solid var(--orange);
  }

  .sd-section--light .sd-section-head { border-bottom-color: var(--orange); }

  .sd-section-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--orange);
    margin: 0 0 6px;
  }

  .sd-section--dark .sd-section-label,
  .sd-section--charcoal .sd-section-label { color: var(--orange); }

  .sd-section-title {
    font-size: clamp(1.75rem, 4vw, 2.25rem);
    margin: 0;
    color: inherit;
  }

  .sd-section--light .sd-section-title { color: var(--charcoal); }

  .sd-lead {
    font-size: clamp(1rem, 2.2vw, 1.15rem);
    max-width: 720px;
    margin: 16px 0 0;
    color: #444;
  }

  .sd-section--dark .sd-lead,
  .sd-section--charcoal .sd-lead { color: var(--silver); }

  /* ── Who We Are (deck slide 2) ── */
  .sd-section--about .sd-wrap {
    max-width: 1100px;
  }

  .sd-about-banner {
    background: var(--charcoal);
    margin: 0 0 28px;
    padding: clamp(20px, 4vw, 28px) clamp(24px, 4vw, 32px);
    border-bottom: 4px solid var(--orange);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
  }

  .sd-about-banner h2 {
    margin: 0;
    font-family: Georgia, serif;
    font-size: clamp(1.75rem, 4.5vw, 2.5rem);
    font-weight: 700;
    color: var(--white);
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }

  .sd-about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    align-items: stretch;
  }

  .sd-about-card {
    padding: clamp(24px, 4vw, 32px);
    box-shadow: 0 6px 28px rgba(0, 0, 0, 0.1);
    border-top: 3px solid var(--orange);
    border-bottom: 3px solid var(--orange);
    display: flex;
    flex-direction: column;
  }

  .sd-about-card--mission {
    background: var(--white);
  }

  .sd-about-card--numbers {
    background: var(--charcoal);
    color: var(--white);
  }

  .sd-about-card-title {
    margin: 0 0 20px;
    font-family: Georgia, serif;
    font-size: clamp(1.1rem, 2.5vw, 1.35rem);
    font-weight: 700;
    color: var(--orange);
    text-transform: uppercase;
    letter-spacing: 0.12em;
  }

  .sd-mission-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .sd-mission-body p {
    margin: 0 0 16px;
    font-size: clamp(0.95rem, 2vw, 1.08rem);
    line-height: 1.65;
    color: #333;
    text-align: justify;
    hyphens: auto;
  }

  .sd-mission-body p:last-of-type {
    margin-bottom: 20px;
  }

  .sd-mission-emphasis {
    margin: 0;
    font-family: Georgia, serif;
    font-size: clamp(1.15rem, 2.8vw, 1.45rem);
    font-weight: 700;
    font-style: italic;
    color: var(--charcoal);
    text-align: center;
    line-height: 1.35;
  }

  .sd-numbers-list {
    list-style: none;
    margin: 0;
    padding: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: clamp(18px, 3vw, 28px);
  }

  .sd-numbers-item {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 10px 16px;
  }

  .sd-numbers-value {
    font-family: Georgia, serif;
    font-size: clamp(2.25rem, 5vw, 3rem);
    font-weight: 700;
    color: var(--orange);
    line-height: 1;
    min-width: 2.5ch;
  }

  .sd-numbers-value--highlight {
    color: var(--white);
  }

  .sd-numbers-label {
    font-family: Georgia, serif;
    font-size: clamp(1rem, 2.2vw, 1.2rem);
    font-weight: 700;
    font-style: italic;
    color: var(--silver);
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  /* ── Colors & type ── */
  .sd-palette {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
  }

  .sd-swatch-chip {
    height: 88px;
    border-radius: 2px;
    margin-bottom: 12px;
    border: 1px solid rgba(0, 0, 0, 0.08);
  }

  .sd-swatch-name {
    font-family: Georgia, serif;
    font-weight: 700;
    font-size: 15px;
    margin: 0 0 4px;
  }

  .sd-swatch-hex {
    font-size: 13px;
    color: var(--orange);
    font-weight: 600;
  }

  .sd-swatch-role {
    font-size: 12px;
    color: var(--muted);
    margin: 4px 0 0;
  }

  .sd-type-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }

  .sd-type-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 28px;
  }

  .sd-type-sample-head {
    font-family: Georgia, serif;
    font-size: clamp(1.25rem, 3vw, 1.75rem);
    font-style: italic;
    color: var(--white);
    margin: 12px 0 0;
  }

  .sd-type-sample-body {
    font-family: 'Times New Roman', Times, serif;
    font-size: 1rem;
    color: var(--silver);
    margin: 12px 0 0;
  }

  .sd-type-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--orange);
    font-weight: 700;
  }

  /* ── 4 Core (email-sender style) ── */
  .sd-section--core {
    background: var(--light);
  }

  .sd-core-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    align-items: stretch;
  }

  .sd-core-card {
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #ea580c;
    background-color: #fff7ed;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
  }

  .sd-core-card--nba {
    border-color: #ea580c;
    background-color: #fff7ed;
  }

  .sd-core-card--cfb {
    border-color: #059669;
    background-color: #ecfdf5;
  }

  .sd-core-card--nfl {
    border-color: #1e3a5f;
    background-color: #f0f4f8;
  }

  .sd-core-card-banner {
    background-color: #1f2937;
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    color: #ffffff;
    padding: 12px 10px;
    font-size: clamp(0.85rem, 1.6vw, 1rem);
    font-weight: 700;
    text-align: center;
    min-height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
  }

  .sd-core-card-body {
    padding: 14px 12px 16px;
    font-size: 14px;
    color: #111827;
    text-align: center;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .sd-core-date {
    margin: 0 0 8px;
    font-size: 14px;
    color: #6b7280;
  }

  .sd-core-middle {
    margin: 0 0 12px;
    font-size: 13px;
    line-height: 1.45;
    color: #111827;
    padding: 8px 10px;
    background-color: #ffffff;
    border-radius: 6px;
    border: 1px dashed #e5e7eb;
    font-weight: 600;
    flex: 1;
  }

  .sd-core-ytd-label {
    margin: 0 0 8px;
    font-size: 13px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .sd-core-badges {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .sd-core-badge {
    display: inline-block;
    min-width: 40px;
    padding: 8px 12px;
    border-radius: 8px;
    text-align: center;
    font-size: clamp(1rem, 2vw, 1.125rem);
    font-weight: 700;
    line-height: 1.2;
  }

  .sd-core-badge--w {
    background-color: #dcfce7;
    border: 2px solid #16a34a;
    color: #166534;
  }

  .sd-core-badge--l {
    background-color: #fee2e2;
    border: 2px solid #dc2626;
    color: #b91c1c;
  }

  .sd-core-footnote {
    text-align: center;
    margin-top: 28px;
    font-size: 13px;
    font-style: italic;
    color: #6b7280;
    max-width: 640px;
    margin-left: auto;
    margin-right: auto;
  }

  /* ── Site platform (deck) ── */
  .sd-section-head--site {
    position: relative;
    text-align: center;
    padding-top: 8px;
  }

  .sd-section-head--site .sd-section-title {
    text-transform: uppercase;
    letter-spacing: 0.04em;
    font-size: clamp(1.5rem, 3.5vw, 2rem);
  }

  .sd-section--site .sd-section-head {
    border-bottom-color: var(--orange);
  }

  .sd-section--site .sd-section-title {
    color: var(--white);
  }

  .sd-features {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }

  .sd-section--site .sd-feature {
    background: var(--white);
    border: 1px solid #e2e2e2;
    border-top: 4px solid var(--orange);
    padding: clamp(22px, 3vw, 28px);
    display: flex;
    flex-direction: column;
    gap: 14px;
    box-shadow: 0 10px 36px rgba(0, 0, 0, 0.14);
    transition: box-shadow 0.2s ease, transform 0.2s ease;
  }

  .sd-section--site .sd-feature:hover {
    box-shadow: 0 14px 44px rgba(0, 0, 0, 0.18);
    transform: translateY(-2px);
  }

  .sd-section--site .sd-feature h3 {
    margin: 0;
    font-family: Georgia, serif;
    font-size: clamp(0.92rem, 1.8vw, 1.08rem);
    font-weight: 700;
    color: var(--orange);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    line-height: 1.35;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(242, 101, 34, 0.2);
  }

  .sd-section--site .sd-feature-desc {
    margin: 0;
    font-size: 14px;
    color: var(--charcoal);
    line-height: 1.6;
    flex: 1;
  }

  .sd-section--site .sd-feature-footnote {
    margin: 0;
    font-family: Georgia, serif;
    font-size: 12px;
    font-style: italic;
    font-weight: 400;
    color: var(--charcoal);
    line-height: 1.55;
    padding-top: 12px;
    border-top: 1px solid #e8e8e8;
    opacity: 0.92;
  }

  .sd-eco-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
  }

  .sd-eco {
    background: var(--white);
    border-top: 4px solid var(--orange);
    padding: 22px 18px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
  }

  .sd-eco-icon {
    font-size: 2rem;
    margin-bottom: 10px;
  }

  .sd-eco h3 {
    margin: 0 0 12px;
    font-size: 1rem;
    color: var(--charcoal);
  }

  .sd-eco ul {
    margin: 0;
    padding: 0;
    list-style: none;
  }

  .sd-eco li {
    font-size: 13px;
    color: #555;
    padding: 4px 0;
    border-bottom: 1px solid #eee;
  }

  .sd-eco li:last-child { border-bottom: none; }

  /* ── Voice ── */
  .sd-voice-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
  }

  .sd-voice {
    padding: 22px 20px 24px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(58, 58, 58, 0.8);
    border-top: 3px solid var(--orange);
  }

  .sd-voice-eyebrow {
    display: block;
    font-family: Georgia, serif;
    font-size: 11px;
    font-weight: 700;
    font-style: italic;
    color: #E85D04;
    text-transform: none;
    letter-spacing: 0.3px;
    margin: 0 0 4px;
  }

  .sd-voice h3 {
    margin: 0 0 12px;
    font-size: 1rem;
    color: var(--orange);
    text-transform: uppercase;
    letter-spacing: 1.2px;
  }

  .sd-voice p {
    margin: 0;
    font-size: 14px;
    color: var(--silver);
    line-height: 1.55;
  }

  .sd-voice-highlight {
    color: var(--white);
    text-decoration: underline;
    text-decoration-color: var(--orange);
    text-underline-offset: 3px;
    font-weight: 600;
  }

  .sd-voice-extra {
    margin: 12px 0 0;
    font-size: 13px;
    font-style: italic;
    color: rgba(242, 101, 34, 0.95);
    line-height: 1.5;
  }

  .sd-section--voice .sd-section-title {
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .sd-quote {
    font-family: Georgia, serif;
    font-style: italic;
    font-size: clamp(1.1rem, 2.5vw, 1.35rem);
    color: var(--white);
    border-left: 4px solid var(--orange);
    padding: 20px 24px;
    margin: 0 0 32px;
    background: rgba(242, 101, 34, 0.08);
    max-width: 800px;
  }

  /* ── Payment ── */
  .sd-pay-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    gap: 14px;
    align-items: center;
  }

  .sd-pay-item {
    background: var(--white);
    padding: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 56px;
    border: 1px solid #e5e5e5;
  }

  .sd-pay-item img {
    max-width: 100%;
    max-height: 40px;
    object-fit: contain;
  }

  /* ── Footer CTA ── */
  .sd-cta {
    text-align: center;
    padding: clamp(56px, 10vw, 88px) 24px;
    background: var(--midnight);
    border-left: 6px solid var(--orange);
    border-right: 6px solid var(--orange-dim);
  }

  .sd-cta h2 {
    font-size: clamp(1.75rem, 5vw, 2.75rem);
    color: var(--white);
    margin: 0 0 8px;
    text-transform: uppercase;
    line-height: 1.15;
  }

  .sd-cta h2 span { color: var(--orange); display: block; }

  .sd-contact-list {
    list-style: none;
    padding: 0;
    margin: 28px 0 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px 28px;
  }

  .sd-contact-list a {
    color: var(--silver);
    text-decoration: none;
    font-size: 15px;
    transition: color 0.2s;
  }

  .sd-contact-list a:hover { color: var(--orange); }

  .sd-copy {
    margin-top: 32px;
    font-size: 12px;
    color: var(--muted);
  }

  .sd-copy em {
    color: var(--orange);
    font-style: normal;
  }

  @media (max-width: 900px) {
    .sd-about-grid { grid-template-columns: 1fr; }
    .sd-core-grid { grid-template-columns: 1fr; }
    .sd-features { grid-template-columns: 1fr; }
    .sd-eco-grid { grid-template-columns: repeat(2, 1fr); }
    .sd-voice-grid { grid-template-columns: 1fr 1fr; }
    .sd-type-grid { grid-template-columns: 1fr; }
  }

  @media (max-width: 520px) {
    .sd-eco-grid { grid-template-columns: 1fr; }
    .sd-voice-grid { grid-template-columns: 1fr; }
    .sd-nav { justify-content: flex-start; overflow-x: auto; flex-wrap: nowrap; -webkit-overflow-scrolling: touch; }
  }
</style>

<div class="sd-brand">
  <header class="sd-hero" id="top">
    <div class="sd-hero-grid">
      <div class="sd-hero-copy">
        <h1 class="sd-display">
          <span class="line-white">Sports</span>
          <span class="line-orange">Data</span>
        </h1>
        <div class="sd-hero-rule" aria-hidden="true"></div>
        <p class="sd-hero-meta">Brand Identity &amp; Platform Overview &bull; 2026</p>
        <p class="sd-hero-urls">sportsdata.com &nbsp;|&nbsp; sportsdataodds.com</p>
      </div>
      <aside class="sd-hero-assets" aria-label="Brand marks and taglines">
        @foreach($heroAssets ?? [] as $asset)
        <div class="sd-hero-asset sd-hero-asset--{{ $asset['variant'] ?? 'default' }}">
          <div class="sd-hero-asset-visual">
            @if(!empty($asset['logo']))
            <img src="{{ $asset['logo'] }}" alt="SportsData Odds">
            @endif
          </div>
          <p class="sd-hero-asset-tagline">&ldquo;{{ $asset['tagline'] }}&rdquo;</p>
          @if(!empty($asset['subline']))
          <p class="sd-hero-asset-subline">{{ $asset['subline'] }}</p>
          @endif
        </div>
        @endforeach
      </aside>
    </div>
  </header>

  <nav class="sd-nav" aria-label="Brand sections">
    <a href="#about">Who We Are</a>
    <a href="#identity">Brand Identity</a>
    <a href="#core">4 Core</a>
    <a href="#site">Site Platform</a>
    <a href="#ecosystem">Ecosystem</a>
    <a href="#voice">Voice &amp; Tone</a>
    <a href="#payment">Payments</a>
    <a href="#contact">Contact</a>
  </nav>

  <section class="sd-section sd-section--light sd-section--about" id="about">
    <div class="sd-wrap">
      <div class="sd-about-banner">
        <h2>Who We Are</h2>
      </div>
      <div class="sd-about-grid">
        <article class="sd-about-card sd-about-card--mission">
          <h3 class="sd-about-card-title">Our Mission</h3>
          <div class="sd-mission-body">
            <div>
              @foreach($mission['paragraphs'] ?? [] as $paragraph)
              <p>{{ $paragraph }}</p>
              @endforeach
            </div>
            @if(!empty($mission['emphasis']))
            <p class="sd-mission-emphasis">{{ $mission['emphasis'] }}</p>
            @endif
          </div>
        </article>
        <article class="sd-about-card sd-about-card--numbers">
          <h3 class="sd-about-card-title">By The Numbers</h3>
          <ul class="sd-numbers-list">
            @foreach($stats as $stat)
            <li class="sd-numbers-item">
              <span class="sd-numbers-value{{ !empty($stat['highlight']) ? ' sd-numbers-value--highlight' : '' }}">{{ $stat['value'] }}</span>
              <span class="sd-numbers-label">{{ $stat['label'] }}</span>
            </li>
            @endforeach
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="sd-section sd-section--charcoal" id="identity">
    <div class="sd-wrap">
      <div class="sd-section-head">
        <p class="sd-section-label">Brand Identity</p>
        <h2 class="sd-section-title">Color Palette &amp; Typography</h2>
      </div>
      <div class="sd-palette">
        @foreach($colors as $c)
        <div>
          <div class="sd-swatch-chip" style="background:{{ $c['hex'] }};"></div>
          <p class="sd-swatch-name">{{ $c['name'] }}</p>
          <p class="sd-swatch-hex">{{ $c['hex'] }}</p>
          <p class="sd-swatch-role">{{ $c['role'] }}</p>
        </div>
        @endforeach
      </div>
      <div class="sd-type-grid">
        <div class="sd-type-card">
          <p class="sd-type-label">Georgia — Headlines &amp; Titles</p>
          <p class="sd-type-sample-head">&ldquo;{{ $typography['headline_sample'] ?? 'May The Ball Bounce Our Way' }}&rdquo;</p>
        </div>
        <div class="sd-type-card">
          <p class="sd-type-label">Times New Roman — Body &amp; Descriptions</p>
          <p class="sd-type-sample-body">{{ $typography['body_sample'] ?? 'Real-Time Odds · Core Analytics · Win Data' }}</p>
        </div>
      </div>
    </div>
  </section>

  <section class="sd-section sd-section--light sd-section--core" id="core">
    <div class="sd-wrap">
      <div class="sd-section-head">
        <p class="sd-section-label">The 4 Core Framework</p>
        <h2 class="sd-section-title">2026 YTD Performance</h2>
      </div>
      <div class="sd-core-grid">
        @foreach($coreProducts as $product)
        <article class="sd-core-card sd-core-card--{{ $product['theme'] ?? 'nba' }}">
          <div
            class="sd-core-card-banner"
            style="background-image:url('{{ asset($product['header_image'] ?? 'img/helmets/matchup.png') }}');"
          >{{ $product['sport'] }}</div>
          <div class="sd-core-card-body">
            @if(!empty($product['date']))
            <p class="sd-core-date"><strong>Date:</strong> {{ $product['date'] }}</p>
            @endif
            @if(!empty($product['middle']))
            <p class="sd-core-middle">{!! $product['middle'] !!}</p>
            @endif
            <p class="sd-core-ytd-label">2026 YTD &middot; Wins / Loss</p>
            <div class="sd-core-badges">
              <span class="sd-core-badge sd-core-badge--w">{{ $product['wins'] }}</span>
              <span class="sd-core-badge sd-core-badge--l">{{ $product['losses'] }}</span>
            </div>
          </div>
        </article>
        @endforeach
      </div>
      <p class="sd-core-footnote">Isolating Strength &amp; Weakness &bull; Home &amp; Away &bull; Division &amp; Conference &bull; 4 Core Congruence</p>
    </div>
  </section>

  <section class="sd-section sd-section--dark sd-section--site" id="site">
    <div class="sd-wrap">
      <div class="sd-section-head sd-section-head--site">
        <h2 class="sd-section-title">Site Platform &amp; Features &amp; Technologies</h2>
      </div>
      <div class="sd-features">
        @foreach($siteFeatures as $feature)
        <div class="sd-feature">
          <h3>{{ $feature['title'] }}</h3>
          <p class="sd-feature-desc">{{ $feature['desc'] }}</p>
          @if(!empty($feature['footnote']))
          <p class="sd-feature-footnote">{{ $feature['footnote'] }}</p>
          @endif
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="sd-section sd-section--light" id="ecosystem">
    <div class="sd-wrap">
      <div class="sd-section-head">
        <p class="sd-section-label">Platform Ecosystem</p>
        <h2 class="sd-section-title">Tools &amp; Services</h2>
      </div>
      <div class="sd-eco-grid">
        @foreach($ecosystem as $eco)
        <div class="sd-eco">
          <div class="sd-eco-icon" aria-hidden="true">{{ $eco['icon'] }}</div>
          <h3>{{ $eco['title'] }}</h3>
          <ul>
            @foreach($eco['items'] as $item)
            <li>{{ $item }}</li>
            @endforeach
          </ul>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="sd-section sd-section--charcoal sd-section--voice" id="voice">
    <div class="sd-wrap">
      <div class="sd-section-head">
        <p class="sd-section-label">Brand Voice</p>
        <h2 class="sd-section-title">Voice, Tone &amp; Messaging</h2>
      </div>
      <blockquote class="sd-quote">&ldquo;A Winning Experience Is The Result Of Effective Execution. The Endeavor Starts With Exclusive SportsData.com Insights&hellip;&rdquo;</blockquote>
      <div class="sd-voice-grid">
        @foreach($voice as $v)
        @php
          $desc = $v['desc'] ?? '';
          foreach ($v['highlights'] ?? [] as $word) {
            $desc = preg_replace(
              '/\b(' . preg_quote($word, '/') . ')\b/i',
              '<span class="sd-voice-highlight">$1</span>',
              $desc
            );
          }
        @endphp
        <div class="sd-voice">
          @if(!empty($v['eyebrow']))
          <span class="sd-voice-eyebrow">{{ $v['eyebrow'] }}</span>
          @endif
          <h3>{{ $v['title'] }}</h3>
          <p>{!! $desc !!}</p>
          @if(!empty($v['extra']))
          <p class="sd-voice-extra">{{ $v['extra'] }}</p>
          @endif
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="sd-section sd-section--light" id="payment">
    <div class="sd-wrap">
      <div class="sd-section-head">
        <p class="sd-section-label">Payments</p>
        <h2 class="sd-section-title">Accepted Payment Methods</h2>
      </div>
      <div class="sd-pay-grid">
        @foreach($paymentLogos as $logo)
        <div class="sd-pay-item">
          <img src="{{ $logo['src'] }}" alt="{{ $logo['alt'] }}" loading="lazy">
        </div>
        @endforeach
        @foreach($additionalLogos as $logo)
        <div class="sd-pay-item">
          <img src="{{ $logo['src'] }}" alt="{{ $logo['alt'] }}" loading="lazy">
        </div>
        @endforeach
      </div>
      <p style="text-align:center;margin-top:24px;">
        <a href="https://www.micamp.com/sports" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('img/micamp.png') }}" alt="Powered by MiCamp.com" style="max-width:180px;height:auto;">
        </a>
      </p>
    </div>
  </section>

  <footer class="sd-cta" id="contact">
    <h2>Get Into The Game.<span>Get Into The Know.</span></h2>
    <ul class="sd-contact-list">
      <li><a href="mailto:{{ $contact['email'] ?? 'mjr@sportsdata.com' }}">&#9993; {{ $contact['email'] ?? 'mjr@sportsdata.com' }}</a></li>
      <li><a href="tel:{{ preg_replace('/[^0-9]/', '', $contact['phone'] ?? '8006434700') }}">&#9742; {{ $contact['phone'] ?? '800.643.4700' }}</a></li>
      @foreach(($contact['sites'] ?? ['sportsdata.com', 'sportsdataodds.com']) as $site)
      <li><a href="https://{{ $site }}" target="_blank" rel="noopener noreferrer">&#127760; {{ $site }}</a></li>
      @endforeach
    </ul>
    <p class="sd-copy"><em>Every Edge Imaginable</em> &bull; &copy; {{ date('Y') }} SportsData Odds. All Rights Reserved.</p>
  </footer>
</div>
@endsection
