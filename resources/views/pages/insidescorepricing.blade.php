
@extends('layouts.default')
@section('content')
@php
  $paypalReady = $paypalReady ?? filled(config('services.paypal.client_id'));
  $iscContact = 'mailto:mjr@sportsdata.com';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sportsdata Odds – Membership Plans</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;600;700&family=Source+Sans+3:ital,wght@0,300;0,400;0,600;1,400&display=swap" rel="stylesheet">
<style>
/* ============================================================  RESET  */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'Source Sans 3',sans-serif;background:#e8e8e8;color:#222;font-size:15px;line-height:1.5;-webkit-text-size-adjust:100%;overflow-x:hidden;}
img{max-width:100%;display:block;}
a{text-decoration:none;}

/* ============================================================  VARIABLES  */
:root{
  --orange:#e85d04;
  --orange-light:#ff7b28;
  --dark-orange:#c44c00;
  --teal:#1f8080;
  --teal-light:#27a0a0;
  --dark:#161616;
  --mid:#353535;
  --card-bg:#242424;
  --light-gray:#f2f2f2;
  --border:#d4d4d4;
  --white:#fff;
  --shadow:0 4px 24px rgba(0,0,0,0.10);
  --shadow-lg:0 8px 40px rgba(0,0,0,0.18);
}

/* ============================================================  SCROLLBAR  */
::-webkit-scrollbar{width:6px;}
::-webkit-scrollbar-track{background:#1a1a1a;}
::-webkit-scrollbar-thumb{background:var(--orange);border-radius:3px;}

/* ============================================================  LIVE TICKER  */
.ticker-wrap{background:var(--dark);border-bottom:2px solid var(--orange);overflow:hidden;height:32px;display:flex;align-items:center;}
.ticker-label{background:var(--orange);color:#fff;font-family:'Oswald',sans-serif;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:0 14px;height:100%;display:flex;align-items:center;white-space:nowrap;flex-shrink:0;z-index:2;}
.ticker-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(to right,transparent,black 60px,black calc(100% - 60px),transparent);}
.ticker-inner{display:flex;animation:ticker 28s linear infinite;white-space:nowrap;}
.ticker-inner span{color:#ccc;font-size:11px;font-weight:600;letter-spacing:0.3px;padding:0 28px;border-right:1px solid #333;}
.ticker-inner span em{color:var(--orange);font-style:normal;}
@keyframes ticker{0%{transform:translateX(0);}100%{transform:translateX(-50%);}}

/* ============================================================  HEADER  */
.site-header{background:var(--dark);padding:0 clamp(14px,4vw,28px);display:flex;align-items:center;justify-content:space-between;height:58px;border-bottom:3px solid var(--orange);position:sticky;top:0;z-index:100;box-shadow:0 2px 16px rgba(0,0,0,0.5);}
.logo{font-family:'Oswald',sans-serif;font-size:clamp(17px,4vw,23px);font-weight:700;color:#fff;letter-spacing:1px;flex-shrink:0;display:flex;align-items:center;gap:6px;}
.logo .sun{font-size:1.1em;filter:drop-shadow(0 0 6px #e85d04aa);}
.logo span{color:var(--orange);}
.header-nav{display:flex;align-items:center;gap:clamp(8px,1.8vw,22px);}
.header-nav a{color:#bbb;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;transition:color 0.2s;white-space:nowrap;position:relative;padding-bottom:2px;}
.header-nav a::after{content:'';position:absolute;bottom:0;left:0;width:0;height:2px;background:var(--orange);transition:width 0.25s;}
.header-nav a:hover{color:#fff;}
.header-nav a:hover::after{width:100%;}
.header-nav .btn-header{background:var(--orange);color:#fff !important;padding:6px 14px;font-size:12px;transition:background 0.2s !important;}
.header-nav .btn-header::after{display:none;}
.header-nav .btn-header:hover{background:var(--dark-orange) !important;}
.hamburger{display:none;flex-direction:column;justify-content:center;gap:5px;background:none;border:none;cursor:pointer;padding:6px;z-index:200;}
.hamburger span{display:block;width:24px;height:2px;background:#fff;border-radius:2px;transition:all 0.25s;}
.hamburger.open span:nth-child(1){transform:translateY(7px) rotate(45deg);}
.hamburger.open span:nth-child(2){opacity:0;}
.hamburger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg);}
.mobile-nav{display:none;position:fixed;top:58px;left:0;right:0;background:#111;z-index:99;flex-direction:column;border-bottom:2px solid var(--orange);box-shadow:0 8px 30px rgba(0,0,0,0.5);}
.mobile-nav.open{display:flex;}
.mobile-nav a{color:#ddd;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;padding:16px 22px;border-bottom:1px solid #222;transition:background 0.15s,color 0.15s;}
.mobile-nav a:hover{background:#1c1c1c;color:var(--orange);}

/* ============================================================  HERO  */
.hero{background:#ffffff;border-bottom:3px solid var(--orange);padding:clamp(34px,6vw,54px) clamp(16px,4vw,36px) clamp(26px,4vw,42px);position:relative;overflow:hidden;}
.hero::before{content:'';position:absolute;top:-60px;right:-60px;width:380px;height:380px;background:radial-gradient(circle,rgba(232,93,4,0.18) 0%,transparent 70%);pointer-events:none;}
.hero::after{content:'';position:absolute;inset:0;background-image:radial-gradient(circle at 10% 20%,rgba(248,250,252,0.7) 1px,transparent 1px),radial-gradient(circle at 40% 80%,rgba(251,165,89,0.35) 1.2px,transparent 1.2px),radial-gradient(circle at 80% 30%,rgba(209,250,229,0.4) 1px,transparent 1px);background-size:42px 42px,56px 56px,50px 50px;opacity:0.25;pointer-events:none;}
.hero-inner{max-width:1100px;margin:0 auto;position:relative;z-index:1;}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(232,93,4,0.15);border:1px solid rgba(232,93,4,0.4);color:var(--orange);font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;padding:5px 12px;border-radius:2px;margin-bottom:14px;}
.hero h1{font-family:'Oswald',sans-serif;font-size:clamp(22px,5.5vw,42px);font-weight:700;color:#111;line-height:1.15;margin-bottom:10px;}
.hero h1 span{color:var(--orange);font-size:1.05em;}
.hero p{color:#555;font-size:clamp(13px,2vw,15px);max-width:600px;line-height:1.7;margin-bottom:14px;}
.hero p a{color:var(--orange);font-weight:600;}
.hero p a:hover{text-decoration:underline;}
.hero-stats{display:flex;flex-wrap:wrap;gap:clamp(12px,2.5vw,24px);}
.hero-perks-label{font-size:11px;color:#777;margin-bottom:6px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;}
.stat-pill{display:flex;align-items:center;gap:8px;background:#ffffff;border:1px solid #e5e5e5;padding:10px 16px;border-radius:3px;color:#111;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.stat-pill .num{font-family:'Oswald',sans-serif;font-size:clamp(18px,3vw,22px);font-weight:700;color:#111;line-height:1;}
.stat-pill .lbl{font-size:12px;color:#fff;line-height:1.4;text-shadow:0 1px 2px rgba(0,0,0,0.3);}

/* ============================================================  PROMO BANNER  */
.promo-banner{position:relative;background:linear-gradient(90deg,var(--dark-orange),var(--orange) 60%,#ff8c3a);padding:clamp(9px,2vw,12px) clamp(14px,3vw,22px);display:flex;align-items:center;flex-wrap:wrap;gap:10px;max-width:1100px;margin:0 auto;box-shadow:0 4px 14px rgba(0,0,0,0.18);border:2px solid #000;}
.promo-banner::before{content:'';position:absolute;inset:3px;border:2px solid #000;pointer-events:none;}
.promo-badge{background:rgba(0,0,0,0.35);color:#fff;font-family:'Oswald',sans-serif;font-style:italic;font-size:12px;padding:4px 12px;white-space:nowrap;flex-shrink:0;border-radius:1px;letter-spacing:1px;border:2px solid #000;text-transform:uppercase;}
.promo-text{color:#fff;font-weight:600;font-size:15px;line-height:1.5;}
.promo-text strong{font-size:15px;text-shadow:0 1px 4px rgba(0,0,0,0.3);}

/* ============================================================  SECTION LABELS  */
.section-label{font-family:'Oswald',sans-serif;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--orange);display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.section-label::before,.section-label::after{content:'';flex:1;height:1px;background:currentColor;opacity:0.3;}
.section-label::before{max-width:30px;}

/* ============================================================  MEMBERSHIP ROWS  */
.page-wrap{max-width:1100px;margin:0 auto;}
.main{background:var(--white);box-shadow:var(--shadow);}
.main-header{padding:clamp(16px,3vw,22px) clamp(16px,4vw,28px) 0;background:var(--white);}
.main-header-top{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:4px;}
.main-header h2{font-family:'Oswald',sans-serif;font-size:clamp(20px,4vw,26px);font-weight:700;color:var(--dark);margin-bottom:0;}
.main-header p{font-size:13px;color:#555;margin-top:3px;}
.main-header .section-label{margin-bottom:6px;}
.main{border-top:3px solid var(--orange);margin-top:clamp(14px,3vw,22px);}

/* Civilians box + payments */
.civilians-row{display:flex;justify-content:space-between;align-items:flex-start;padding:10px 18px 0 18px;gap:18px;}
.civilians-box{border:3px solid #f97316;border-radius:4px;background:#fffbe9;padding:6px 8px;max-width:170px;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
.civilians-box-inner{border:2px solid #333;padding:6px 8px;font-size:11px;line-height:1.35;font-weight:600;font-family:'Source Sans 3',sans-serif;color:#222;text-align:center;}
.civilians-box-inner em{display:block;font-style:normal;font-weight:700;}
.payments-box{text-align:right;font-size:11px;color:#555;flex:1;min-width:0;}
.payments-box .label{font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:4px;display:block;}
.payments-logos{display:flex;justify-content:flex-end;align-items:center;flex-wrap:wrap;gap:6px;font-size:11px;}
.payments-pill{border-radius:3px;padding:3px 6px;background:#f1f5f9;color:#111;font-weight:600;}
.card-networks{display:grid;grid-template-columns:repeat(2,auto);gap:4px;padding:4px 6px;border-radius:4px;background:#f1f5f9;align-items:center;}
.payments-logos img{height:26px;width:auto;display:block;}
.card-networks img{height:22px;width:auto;display:block;}
.payments-details{margin-top:8px;display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px;}
.payments-details a.pay-chip{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:6px 12px;background:#f8f8f8;border:1px solid #e8e8e8;border-radius:6px;text-decoration:none;color:var(--dark);font-size:12px;line-height:1.25;transition:border-color 0.15s,background 0.15s,box-shadow 0.15s;-webkit-tap-highlight-color:transparent;}
.payments-details a.pay-chip:hover,.payments-details a.pay-chip:focus-visible{background:#fff;border-color:#ccc;box-shadow:0 2px 8px rgba(0,0,0,0.06);outline:none;}
.payments-details a.pay-chip:active{transform:translateY(0);}
.payments-details .pay-chip-label{font-size:10px;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;color:#888;flex-shrink:0;}
.payments-details .pay-chip-value{font-weight:700;font-size:13px;white-space:nowrap;}
.payments-details a.pay-chip-cash .pay-chip-value{color:#00c244;}
.payments-details a.pay-chip-zelle .pay-chip-value{color:#6d1ed4;}
.payments-details .pay-chip-meta{font-size:11px;font-weight:500;color:#777;white-space:nowrap;}
.payments-details a.pay-chip.is-copied{border-color:var(--orange);background:#fff9f6;}
.payments-details a.pay-chip.is-copied .pay-chip-meta{color:var(--orange);font-weight:700;}
@media(max-width:600px){
  .main-header-top{flex-direction:column;align-items:flex-start;}
  .payments-box{text-align:left;width:100%;}
  .payments-logos{justify-content:flex-start;}
  .payments-details{justify-content:flex-start;}
  .payments-details a.pay-chip{min-height:44px;max-width:100%;}
  .payments-details .pay-chip-meta{white-space:normal;}
}

.plan-row{display:flex;align-items:stretch;border-bottom:1px solid var(--border);transition:background 0.18s,box-shadow 0.18s;position:relative;}
.plan-row:last-child{border-bottom:none;}
.plan-row:hover{background:#fafafa;}
.plan-row.featured{background:linear-gradient(to right,#fff9f6,#fff);border-left:4px solid var(--orange);}
.plan-row.featured:hover{background:linear-gradient(to right,#fff5f0,#fff);}

/* CHEVRON */
.plan-label{width:clamp(110px,19vw,170px);min-width:clamp(100px,17vw,160px);background:var(--mid);clip-path:polygon(0 0,92% 0,100% 50%,92% 100%,0 100%);display:flex;flex-direction:column;justify-content:center;padding:clamp(12px,2.5vw,18px) clamp(22px,4vw,30px) clamp(12px,2.5vw,18px) clamp(12px,2.5vw,20px);color:#fff;flex-shrink:0;transition:background 0.2s;}
.plan-row.featured .plan-label{background:var(--orange);box-shadow:0 0 0 2px #fff inset,0 0 0 3px var(--orange);}
.plan-tier{font-family:'Oswald',sans-serif;font-size:clamp(28px,5.5vw,44px);font-weight:700;line-height:1;color:#fff;}
.plan-row.featured .plan-tier{color:#fff;text-shadow:0 0 18px rgba(0,0,0,0.6);}
.plan-name{font-family:'Oswald',sans-serif;font-size:clamp(14px,3vw,18px);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:#e5e5e5;}
.plan-sub{font-size:11px;color:#f3f3f3;font-style:italic;margin-top:2px;}
.badge-best{background:#fff;color:var(--orange);font-size:10px;font-weight:800;padding:2px 10px;border-radius:999px;margin-top:6px;display:inline-block;text-transform:uppercase;letter-spacing:0.6px;box-shadow:0 2px 8px rgba(0,0,0,0.18);border:1px solid rgba(0,0,0,0.04);}
.plan-note{font-size:11px;color:#bbb;margin-top:3px;font-style:italic;}

/* BENEFITS */
.plan-benefits{flex:1;padding:clamp(12px,2.5vw,18px) clamp(10px,2.5vw,20px);display:flex;align-items:stretch;gap:12px;}
.benefits-col{flex:1;display:flex;flex-direction:column;justify-content:center;gap:5px;}
.benefit-item{display:flex;align-items:flex-start;gap:8px;font-size:clamp(11px,2vw,13px);color:#555;line-height:1.4;}
.benefits-highlight{border:2px solid #444;border-radius:3px;background:#f9fafb;padding:6px 10px;margin-top:6px;box-shadow:0 2px 6px rgba(0,0,0,0.06);}
.benefit-item .icon{font-size:13px;flex-shrink:0;margin-top:1px;line-height:1;}
.benefit-item strong{color:var(--dark);}

/* PRICE */
.plan-price{width:clamp(80px,14vw,140px);min-width:clamp(75px,12vw,130px);display:flex;flex-direction:column;justify-content:center;align-items:flex-start;padding:14px clamp(8px,1.5vw,14px);border-left:1px solid var(--border);flex-shrink:0;}
.price-amount{font-family:'Oswald',sans-serif;font-size:clamp(24px,4.5vw,40px);font-weight:700;color:var(--orange);line-height:1;}
.price-per{font-size:10px;color:#aaa;margin-top:2px;}
.price-note{font-size:10px;color:#bbb;margin-top:4px;line-height:1.3;}

/* CTA */
.plan-cta{width:clamp(78px,13vw,120px);min-width:clamp(72px,11vw,115px);display:flex;flex-direction:column;justify-content:center;align-items:center;padding:14px clamp(6px,1.5vw,10px);gap:6px;border-left:1px solid var(--border);flex-shrink:0;}
.btn-signup{background:var(--teal);color:#fff;font-family:'Oswald',sans-serif;font-size:clamp(11px,2vw,13px);font-weight:700;letter-spacing:0.5px;padding:10px 8px;border:none;cursor:pointer;text-transform:uppercase;width:100%;transition:background 0.2s,box-shadow 0.2s,transform 0.15s;display:block;text-align:center;border-radius:1px;}
.btn-signup:hover{background:var(--teal-light);box-shadow:0 4px 14px rgba(31,128,128,0.4);transform:translateY(-1px);}
.plan-row.featured .btn-signup{background:var(--orange);}
.plan-row.featured .btn-signup:hover{background:var(--orange-light);box-shadow:0 4px 16px rgba(232,93,4,0.45);}
.cta-note{font-size:10px;color:#aaa;text-align:center;line-height:1.3;}

/* ============================================================  COMPARE TABLE  */
.compare-wrap{background:var(--white);padding:clamp(18px,4vw,28px) clamp(16px,4vw,28px) clamp(22px,4vw,32px);border-top:1px solid var(--border);}
.compare-wrap h3{font-family:'Oswald',sans-serif;font-size:clamp(16px,3.5vw,20px);font-weight:700;color:var(--dark);margin-bottom:clamp(12px,2.5vw,18px);}
.compare-table{width:100%;border-collapse:collapse;font-size:clamp(11px,2vw,13px);}
.compare-table th{background:var(--dark);color:#fff;font-family:'Oswald',sans-serif;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;padding:10px 14px;text-align:left;}
.compare-table th.col-feature{width:50%;}
.compare-table th.col-plan{width:25%;text-align:center;}
.compare-table th.col-vip{background:var(--mid);color:var(--orange);text-align:center;}
.compare-table td{padding:12px 18px !important;border-bottom:1px solid #f0f0f0 !important;color:#444;vertical-align:middle;}
.compare-table td.col-plan,.compare-table td.col-vip{text-align:center;font-size:16px;}
.compare-table tr:nth-child(even) td{background:#fafafa;}
.compare-table tr:hover td{background:#fff4f0;}
.compare-table .check{color:#27a0a0;}
.compare-table .check-orange{color:var(--orange);}
.compare-table .dash{color:#ccc;}

/* ============================================================  SPORTS DATA  */
.sports-section{background:var(--white);padding:clamp(22px,4vw,32px) clamp(16px,4vw,28px) clamp(26px,5vw,40px);border-top:3px solid var(--orange);border-bottom:1px solid var(--border);position:relative;overflow:hidden;box-shadow:var(--shadow);}
.sports-section h2{font-family:'Oswald',sans-serif;font-size:clamp(18px,4vw,26px);font-weight:700;color:var(--dark);margin-bottom:6px;line-height:1.2;position:relative;}
.sports-section h2 span{color:var(--orange);}
.sports-section h2 a{color:var(--orange);}
.sub-desc{color:#444;font-size:14px;margin-bottom:clamp(14px,3vw,22px);line-height:1.55;max-width:680px;}
.sub-desc a{color:var(--dark-orange);font-weight:600;}
.sub-desc a:hover{text-decoration:underline;}

.sports-tiers{display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(10px,2vw,16px);position:relative;}
.sports-card{background:#fff;border:1px solid var(--border);padding:clamp(14px,3vw,22px) clamp(14px,2.5vw,20px);position:relative;transition:border-color 0.2s,transform 0.2s,box-shadow 0.2s;display:flex;flex-direction:column;border-radius:2px;}
.sports-card:hover{border-color:var(--orange);transform:translateY(-3px);box-shadow:var(--shadow);}
.sports-card.active{border-color:var(--orange);background:linear-gradient(145deg,#fff5ec,#fff);}
.sports-card.active::before{content:'';position:absolute;inset:0;border-radius:2px;background:radial-gradient(ellipse at top left,rgba(232,93,4,0.08),transparent 60%);pointer-events:none;}

.card-label{font-family:'Oswald',sans-serif;font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--dark-orange);margin-bottom:5px;}
.card-title{font-family:'Oswald',sans-serif;font-size:clamp(15px,3vw,20px);color:var(--dark);margin-bottom:12px;line-height:1.2;}
.card-price{font-family:'Oswald',sans-serif;font-size:clamp(24px,4.5vw,36px);font-weight:700;color:var(--orange);line-height:1;margin-bottom:2px;}
.card-price-note{font-size:12px;color:#444;margin-bottom:14px;line-height:1.45;word-break:break-word;}
.sports-card ul{list-style:none;font-size:13px;color:#333;line-height:1.95;flex:1;}
.sports-card ul li{display:flex;align-items:flex-start;gap:6px;}
.sports-card ul li::before{content:"▸";color:var(--orange);flex-shrink:0;}

.btn-sports{display:flex;align-items:center;justify-content:center;min-height:44px;margin-top:16px;background:var(--orange);color:#fff;font-family:'Oswald',sans-serif;font-size:13px;font-weight:700;text-align:center;padding:12px 16px;text-transform:uppercase;letter-spacing:0.5px;transition:background 0.2s,box-shadow 0.2s,transform 0.15s;border-radius:1px;-webkit-tap-highlight-color:transparent;}
.btn-sports:hover,.btn-sports:focus-visible{background:var(--orange-light);box-shadow:0 4px 18px rgba(232,93,4,0.4);}
.btn-sports:active{transform:translateY(0);background:var(--orange-light);}
.btn-coming-soon,.btn-signup.btn-coming-soon,.btn-sports.btn-coming-soon,.btn-header.btn-coming-soon{
  background:#6b7280 !important;color:#fff !important;cursor:pointer;box-shadow:none !important;transform:none !important;
}
.btn-coming-soon:hover,.btn-signup.btn-coming-soon:hover,.btn-sports.btn-coming-soon:hover{
  background:#4b5563 !important;box-shadow:none !important;transform:none !important;
}
.isc-coming-banner{
  max-width:1100px;margin:0 auto 1.25rem;padding:14px 16px;border-radius:8px;
  background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-weight:600;line-height:1.45;text-align:center;
}
.isc-coming-banner a{color:#c2410c;text-decoration:underline;font-weight:700;}

/* Sports icons row */
.sports-icons{display:flex;flex-wrap:wrap;gap:8px;margin-top:clamp(18px,3vw,26px);padding-top:clamp(16px,3vw,22px);border-top:1px solid var(--border);}
.sport-chip{display:flex;align-items:center;gap:5px;background:#f7f7f7;border:1px solid var(--border);border-radius:20px;padding:5px 12px;font-size:12px;color:#333;font-weight:600;transition:border-color 0.2s,color 0.2s;}
.sport-chip:hover{border-color:var(--orange);color:var(--dark);}
.sport-chip .emoji{font-size:13px;}

/* ============================================================  EMAIL INCLUDES  */
.includes-section{background:var(--white);padding:clamp(18px,4vw,28px) clamp(16px,4vw,28px) clamp(22px,5vw,36px);border-top:1px solid var(--border);}
.includes-section h3{font-family:'Oswald',sans-serif;font-size:clamp(17px,4vw,22px);font-weight:700;color:var(--dark);margin-bottom:clamp(12px,3vw,18px);}
.includes-sub{font-size:13px;color:#888;margin-top:-8px;margin-bottom:clamp(14px,3vw,20px);}
.email-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:clamp(8px,2vw,12px);}
.email-card{border:1px solid var(--border);border-top:3px solid var(--orange);padding:12px 14px;background:#fff;transition:box-shadow 0.2s,transform 0.2s;border-radius:1px;}
.email-card:hover{box-shadow:0 4px 16px rgba(0,0,0,0.09);transform:translateY(-2px);}
.email-card .to-line{font-size:10px;color:#bbb;border-bottom:1px solid #eee;padding-bottom:4px;margin-bottom:5px;}
.email-card .to-line input{border:none;background:none;font-size:10px;color:#ccc;width:100%;outline:none;font-family:inherit;}
.email-card .subject-line{font-size:12px;margin-bottom:8px;font-weight:700;color:#444;}
.email-card .subject-line span{color:var(--orange);}
.email-card p{font-size:12px;color:#555;line-height:1.7;}

/* ============================================================  TRUST BAR  */
.trust-bar{background:var(--dark);border-top:1px solid #2a2a2a;border-bottom:1px solid #2a2a2a;padding:clamp(14px,3vw,20px) clamp(16px,4vw,28px);}
.trust-inner{max-width:860px;margin:0 auto;display:flex;flex-wrap:wrap;justify-content:space-around;gap:clamp(14px,3vw,24px);}
.trust-item{display:flex;align-items:center;gap:10px;color:#888;font-size:12px;font-weight:600;}
.trust-item .ti{font-size:20px;}
.trust-item strong{color:#ddd;display:block;font-size:13px;}

/* ============================================================  FOOTER  */
.site-footer{background:#0f0f0f;border-top:3px solid var(--orange);padding:clamp(22px,4vw,36px) clamp(16px,4vw,28px) clamp(16px,3vw,24px);}
.footer-grid{max-width:860px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr;gap:clamp(20px,4vw,40px);margin-bottom:clamp(20px,3vw,30px);}
.footer-col h4{font-family:'Oswald',sans-serif;font-size:14px;font-weight:700;color:#fff;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid #2a2a2a;}
.footer-col p{font-size:12px;color:#666;line-height:1.7;}
.footer-col ul{list-style:none;}
.footer-col ul li{margin-bottom:7px;}
.footer-col ul li a{font-size:12px;color:#666;transition:color 0.2s;}
.footer-col ul li a:hover{color:var(--orange);}
.footer-bottom{max-width:860px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding-top:clamp(14px,3vw,20px);border-top:1px solid #1e1e1e;}
.footer-bottom p{font-size:11px;color:#444;}
.footer-bottom a{color:var(--orange);}
.footer-logo{font-family:'Oswald',sans-serif;font-size:18px;font-weight:700;color:#fff;}
.footer-logo span{color:var(--orange);}

/* ============================================================  ANIMATIONS  */
.reveal{opacity:0;transform:translateY(22px);transition:opacity 0.55s ease,transform 0.55s ease;}
.reveal.visible{opacity:1;transform:none;}

/* ============================================================  RESPONSIVE  */
@media(max-width:991px){
  .sports-tiers{grid-template-columns:1fr;}
  .sports-card:hover{transform:none;}
}
@media(max-width:768px){
  .header-nav{display:none;}
  .hamburger{display:flex;}
  .email-cards{grid-template-columns:repeat(2,1fr);}
  .footer-grid{grid-template-columns:1fr 1fr;}
  .footer-col:first-child{grid-column:1/-1;}
  .compare-table{display:block;width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;}
  .compare-table th.col-plan,.compare-table th.col-vip{font-size:11px;padding:8px 8px;}
  .compare-table td{padding:8px 10px;word-break:break-word;}
  .btn-signup{min-height:44px;display:inline-flex;align-items:center;justify-content:center;}
}
@media(max-width:600px){
  .plan-label{clip-path:none;width:clamp(100px,26vw,140px);min-width:95px;padding:12px 14px 12px 12px;}
  .plan-price{width:72px;min-width:70px;}
  .plan-cta{width:74px;min-width:70px;}
  .btn-signup{font-size:11px;padding:10px 8px;min-height:44px;}
  .hero-stats{gap:10px;}
  .stat-pill{padding:6px 10px;}
  .promo-text{font-size:12px;line-height:1.45;word-break:break-word;}
}
@media(max-width:520px){
  .plan-row{flex-direction:column;}
  .plan-row.featured{border-left:none;border-top:4px solid var(--orange);}
  .plan-label{width:100%;min-width:100%;clip-path:none;flex-direction:row;align-items:center;gap:14px;padding:14px 16px;border-bottom:1px solid rgba(255,255,255,0.08);}
  .plan-tier{font-size:clamp(30px,9vw,40px);}
  .plan-benefits{padding:14px 16px;gap:7px;}
  .plan-price{width:100%;min-width:100%;flex-direction:row;align-items:center;gap:10px;padding:10px 16px;border-left:none;border-top:1px solid var(--border);background:#f9f9f9;}
  .price-per,.price-note{margin-top:0;}
  .plan-cta{width:100%;min-width:100%;flex-direction:row;align-items:center;gap:12px;padding:12px 16px;border-left:none;border-top:1px solid var(--border);}
  .btn-signup{max-width:100%;width:100%;font-size:13px;padding:12px 16px;min-height:44px;}
  .trust-inner{flex-direction:column;align-items:flex-start;gap:14px;}
}
@media(max-width:420px){
  .email-cards{grid-template-columns:1fr;}
  .promo-banner{flex-direction:column;align-items:flex-start;gap:6px;}
  .footer-grid{grid-template-columns:1fr;}
  .footer-bottom{flex-direction:column;align-items:flex-start;}
  .sports-icons{gap:6px;}
}
@media(max-width:340px){
  .logo{font-size:15px;}
  .plan-tier{font-size:26px;}
  .price-amount{font-size:22px;}
  .hero h1{font-size:18px;}
  .card-price-note{font-size:10px;}
}
@media print{
  .site-header,.hamburger,.mobile-nav,.ticker-wrap{display:none !important;}
  body{background:white;}
  .plan-row,.sports-card{break-inside:avoid;}
}
.hidden{
  display: none;
}
</style>
</head>
<body>


<!-- HEADER -->
<header class="site-header hidden">
  <a href="#" class="logo"><span class="sun">📊</span> Sportsdata<span>Odds</span></a>
  <nav class="header-nav" aria-label="Main navigation">
    <a href="https://sportsdata.com" target="_blank" rel="noopener">Sports Data</a>
    <a href="#membership">Membership</a>
    <a href="#sports-data">Data Plans</a>
    <a href="#includes">Includes</a>
    @if($paypalReady)
      <a href="{{ route('insidescore.checkout', ['membership' => 'vip']) }}" class="btn-header">Join Now</a>
    @else
      <a href="{{ $iscContact }}" class="btn-header btn-coming-soon">Coming Soon</a>
    @endif
  </nav>
  <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>
</header>

<!-- Mobile Nav -->
<nav class="mobile-nav" id="mobile-nav">
  <a href="https://sportsdata.com" target="_blank" rel="noopener">🔗 Sports Data</a>
  <a href="#membership" onclick="closeMobileNav()">Membership Plans</a>
  <a href="#sports-data" onclick="closeMobileNav()">Data Add-Ons</a>
  <a href="#includes" onclick="closeMobileNav()">What's Included</a>
  @if($paypalReady)
    <a href="{{ route('insidescore.checkout', ['membership' => 'vip']) }}" onclick="closeMobileNav()">Join Now</a>
  @else
    <a href="{{ $iscContact }}" onclick="closeMobileNav()">Coming Soon · Contact Us</a>
  @endif
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner reveal">
    <div class="hero-eyebrow">🏅 Inside Scores Magic Members Club</div>
    <h1>Inside Scores <span>Magic</span> Members Club</h1>
    <div class="hero-stats">
      <div class="stat-pill" style="background:linear-gradient(180deg,#f97316,#ea580c);">
        <div class="num" style="font-size:16px;">Steph’s</div>
        <div class="lbl" style="font-size:13px;line-height:1.3;">Sunshine<br>Stand</div>
      </div>
      <div class="stat-pill" style="background:linear-gradient(180deg,#fbbf24,#f59e0b);">
        <div class="num" style="font-size:16px;">Inside</div>
        <div class="lbl" style="font-size:13px;line-height:1.3;">Scores<br>Sports</div>
      </div>
      <div class="stat-pill" style="background:linear-gradient(180deg,#fde68a,#facc15);">
        <div class="num" style="font-size:16px;">1 One</div>
        <div class="lbl" style="font-size:13px;line-height:1.3;">Book<br>Stamps</div>
      </div>
    </div>
  </div>
</section>

<!-- PROMO BANNER -->
<div class="promo-banner reveal">
  <div class="promo-badge">🎉 Limited Perk</div>
  <div class="promo-text">VIP Members unlock exclusive rewards • Free Teddy Bear* • Shipping Discounts • Basic Package <strong>$5/mo</strong> VIP rate</div>
</div>

<div class="page-wrap">

  @unless($paypalReady)
    <p class="isc-coming-banner" role="status">
      Online checkout is coming soon. Contact us at
      <a href="{{ $iscContact }}">mjr@sportsdata.com</a>
      to subscribe.
    </p>
  @endunless

  <!-- SPORTS DATA SECTION — May 2026: Basic $9 · Stats $19 · Exotics $29 (30 days) -->
  <section class="sports-section reveal" id="sports-data">
    <div class="section-label" style="color:var(--orange);opacity:0.8;">Sports Data Packages</div>
    <h2>Powered by <a href="https://sportsdata.com" target="_blank" rel="noopener">SportsData.com</a></h2>
    <p class="sub-desc"><strong>30-day (1 month)</strong> donations — schedules, scores, lines, and more delivered to your inbox. Member &amp; VIP rates apply on Basic. <a href="https://sportsdata.com" target="_blank" rel="noopener">Explore full coverage →</a></p>

    <div class="sports-tiers">

      <div class="sports-card active reveal">
        <div class="card-label">✅ Available Now</div>
        <div class="card-title">Basic Package</div>
        <div class="card-price">$9<span style="font-size:16px;font-weight:400"> / month</span></div>
        <div class="card-price-note">Member <strong>$7/mo</strong> &nbsp;|&nbsp; VIP <strong style="color:var(--orange)">$5/mo</strong></div>
        <ul>
          <li>Schedules</li>
          <li>Lines</li>
          <li>Scores</li>
          <li>Finals</li>
        </ul>
        @if($paypalReady)
          <a href="{{ route('insidescore.checkout', ['package' => 'basic']) }}" class="btn-sports">Choose Basic</a>
        @else
          <a href="{{ $iscContact }}" class="btn-sports btn-coming-soon">Coming Soon · Contact Us</a>
        @endif
      </div>

      <div class="sports-card reveal">
        <div class="card-label">✅ Available Now</div>
        <div class="card-title">Stats Package</div>
        <div class="card-price">$19<span style="font-size:16px;font-weight:400"> / month</span></div>
        <div class="card-price-note">30-day term &nbsp;|&nbsp; Standings &amp; more</div>
        <ul>
          <li>Stats</li>
          <li>Standings</li>
          <li>Rankings</li>
          <li>Pitchers</li>
        </ul>
        @if($paypalReady)
          <a href="{{ route('insidescore.checkout', ['package' => 'stats']) }}" class="btn-sports">Choose Stats</a>
        @else
          <a href="{{ $iscContact }}" class="btn-sports btn-coming-soon">Coming Soon · Contact Us</a>
        @endif
      </div>

      <div class="sports-card reveal">
        <div class="card-label">✅ Available Now</div>
        <div class="card-title">Exotics Package</div>
        <div class="card-price">$29<span style="font-size:16px;font-weight:400"> / month</span></div>
        <div class="card-price-note">30-day term &nbsp;|&nbsp; Picks &amp; bobos</div>
        <ul>
          <li>Picks</li>
          <li>Bobos</li>
        </ul>
        @if($paypalReady)
          <a href="{{ route('insidescore.checkout', ['package' => 'exotics']) }}" class="btn-sports">Choose Exotics</a>
        @else
          <a href="{{ $iscContact }}" class="btn-sports btn-coming-soon">Coming Soon · Contact Us</a>
        @endif
      </div>

    </div>

    <!-- SPORTS CHIPS -->
    <div class="sports-icons reveal">
      <div class="sport-chip"><span class="emoji">🏈</span> NFL</div>
      <div class="sport-chip"><span class="emoji">🏀</span> NBA</div>
      <div class="sport-chip"><span class="emoji">⚾</span> MLB</div>
      <div class="sport-chip"><span class="emoji">🏒</span> NHL</div>
      <div class="sport-chip"><span class="emoji">⚽</span> MLS</div>
      <div class="sport-chip"><span class="emoji">🎾</span> Tennis</div>
      <div class="sport-chip"><span class="emoji">🏌️</span> Golf</div>
      <div class="sport-chip"><span class="emoji">🥊</span> MMA</div>
      <div class="sport-chip"><span class="emoji">🏇</span> Racing</div>
    </div>
  </section>

  <!-- MEMBERSHIP ROWS -->
  <section class="main" id="membership">
    <div class="main-header">
      <div class="section-label">After-Market Items</div>
      <div class="main-header-top">
        <h2>Choose Your Membership 🏆</h2>
        <div class="payments-box">
          <span class="label">We Accept All Major Payments</span>
          <div class="payments-logos">
            <img src="{{ asset('img/payment-method/cashapp.webp') }}" alt="Cash App" style="height:26px;width:auto;">
            <img src="{{ asset('img/payment-method/paypal.png') }}" alt="PayPal" style="height:26px;width:auto;">
            <img src="{{ asset('img/payment-method/zelle.png') }}" alt="Zelle" style="height:26px;width:auto;">
            <div class="card-networks">
              <img src="{{ asset('img/payment-method/visa.png') }}" alt="Visa" style="height:20px;width:auto;">
              <img src="{{ asset('img/payment-method/mastercard.png') }}" alt="Mastercard" style="height:20px;width:auto;">
              <img src="{{ asset('img/payment-method/american.png') }}" alt="American Express" style="height:20px;width:auto;">
              <img src="{{ asset('img/payment-method/discover.png') }}" alt="Discover" style="height:20px;width:auto;">
            </div>
          </div>
          <div class="payments-details" aria-label="Payment destinations">
            <a class="pay-chip pay-chip-cash" href="https://cash.app/$wts247" target="_blank" rel="noopener noreferrer" title="Open Cash App → $wts247">
              <span class="pay-chip-label">Cash App</span>
              <span class="pay-chip-value">$wts247</span>
            </a>
            <a class="pay-chip pay-chip-zelle" href="#" id="zelle-pay-link" title="Copy Zelle number" data-zelle="9542923096" aria-label="Copy Zelle number 954-292-3096 Mog Enterprises LLC">
              <span class="pay-chip-label">Zelle</span>
              <span class="pay-chip-value">954-292-3096</span>
              <span class="pay-chip-meta" id="zelle-pay-hint">Mog Enterprises LLC</span>
            </a>
          </div>
        </div>
      </div>
      <p><strong>$14 Member</strong> and <strong>$25 VIP</strong> are optional after-market add-ons. Pick a Sports Data Package above first &mdash; membership then lowers your package and shipping prices.</p>
    </div>

    <!-- $14 Member -->
    <div class="plan-row reveal">
      <div class="plan-label">
        <div class="plan-tier">$14</div>
        <div>
          <div class="plan-name">Member</div>
          <div class="plan-sub">All Year Long</div>
          <div class="plan-note">Basic Package $7/mo</div>
        </div>
      </div>
      <div class="plan-benefits">
        <div class="benefits-col">
          <div class="benefit-item"><span class="icon">📋</span><span>1 fulfillment paperwork service <strong>(up to 1-hour time invested)</strong></span></div>
          <div class="benefit-item"><span class="icon">📦</span><span><strong>25% off</strong> any shipping after 1 full-price + shipping purchase</span></div>
        </div>
        <div class="civilians-box">
          <div class="civilians-box-inner">
            Civilians<br>
            make a<br>
            Purchase<br>
            and enjoy<br>
            <em>50% off</em><br>
            SportsData.com<br>
            Special Bonus<br>
            Member Offer!
          </div>
        </div>
      </div>
      <div class="plan-price">
        <div class="price-amount">$14</div>
        <div class="price-per">annually</div>
        <div class="price-note">Billed once per year</div>
      </div>
      <div class="plan-cta">
        @if($paypalReady)
          <a href="{{ route('insidescore.checkout', ['membership' => 'member']) }}" class="btn-signup">Sign Up</a>
          <div class="cta-note">No auto-charge</div>
        @else
          <a href="{{ $iscContact }}" class="btn-signup btn-coming-soon">Coming Soon · Contact Us</a>
          <div class="cta-note">Online checkout not live yet</div>
        @endif
      </div>
    </div>

    <!-- $25 VIP -->
    <div class="plan-row featured reveal">
      <div class="plan-label">
        <div class="plan-tier">$25</div>
        <div>
          <div class="plan-name">VIP</div>
          <div class="plan-sub">Basic Package $5/mo</div>
          <div class="badge-best">⭐ Best Value</div>
        </div>
      </div>
      <div class="plan-benefits">
        <div class="benefits-col">
          <div class="benefit-item"><span class="icon">✅</span><span>Everything in <strong>$14 Member</strong>, plus all below:</span></div>
          <div class="benefit-item"><span class="icon">🚀</span><span>Upgrade to <strong>33% off any shipping</strong> from 2nd purchase onward</span></div>
          <div class="benefits-highlight">
            <div class="benefit-item"><span class="icon">🤝</span><span>Refer a new member (min $14) — <strong>they pay, you earn rewards</strong></span></div>
            <div class="benefit-item"><span class="icon">🧸</span><span>Receive <strong>1 free teddy bear</strong> ($28 value) — pay difference &amp; S&amp;H only</span></div>
          </div>
        </div>
      </div>
      <div class="plan-price">
        <div class="price-amount">$25</div>
        <div class="price-per">annually</div>
        <div class="price-note">Billed once per year</div>
      </div>
      <div class="plan-cta">
        @if($paypalReady)
          <a href="{{ route('insidescore.checkout', ['membership' => 'vip']) }}" class="btn-signup">Sign Up</a>
          <div class="cta-note">Best value</div>
        @else
          <a href="{{ $iscContact }}" class="btn-signup btn-coming-soon">Coming Soon · Contact Us</a>
          <div class="cta-note">Online checkout not live yet</div>
        @endif
      </div>
    </div>
  </section>

  <!-- COMPARISON TABLE -->
  <section class="compare-wrap reveal">
    <div class="section-label">Side by Side</div>
    <h3>Plan Comparison</h3>
    <table class="compare-table">
      <thead>
        <tr>
          <th class="col-feature">Feature</th>
          <th class="col-plan">$14 Member</th>
          <th class="col-vip">$25 VIP</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>Fulfillment paperwork service (up to 1hr)</td><td class="col-plan check">✔</td><td class="col-vip check-orange">✔</td></tr>
        <tr><td>50% off 1 Sportsdata Odds item (one time)</td><td class="col-plan check">✔</td><td class="col-vip check-orange">✔</td></tr>
        <tr><td>25% off shipping (after 1st full-price purchase)</td><td class="col-plan check">✔</td><td class="col-vip check-orange">✔</td></tr>
        <tr><td>50% off ANY shipping (2nd purchase onward)</td><td class="col-plan dash">—</td><td class="col-vip check-orange">✔</td></tr>
        <tr><td>Refer a new member &amp; earn rewards</td><td class="col-plan dash">—</td><td class="col-vip check-orange">✔</td></tr>
        <tr><td>Free teddy bear ($28 value, pay diff + S&amp;H)</td><td class="col-plan dash">—</td><td class="col-vip check-orange">✔</td></tr>
        <tr><td>Basic Package add-on (30-day)</td><td class="col-plan" style="font-size:12px;color:#888">$7/mo</td><td class="col-vip" style="font-size:12px;color:var(--orange);font-weight:700">$5/mo</td></tr>
      </tbody>
    </table>
  </section>

  <!-- EMAIL INCLUDES -->
  <section class="includes-section reveal" id="includes">
    <div class="section-label">What You Get</div>
    <h3>✉ Each Sports Plan Includes:</h3>
    <p class="includes-sub">Up to 5 emails delivered to your inbox every day.</p>
    <div class="email-cards">
      <div class="email-card">
        <div class="to-line">To: <input type="text" value="you@email.com" readonly aria-label="Email"></div>
        <div class="subject-line">Subject: <span>The Recap</span></div>
        <p>A full recap of yesterday's game results, final scores, and top performers.</p>
      </div>
      <div class="email-card">
        <div class="to-line">To: <input type="text" value="you@email.com" readonly aria-label="Email"></div>
        <div class="subject-line">Subject: <span>The Update</span></div>
        <p>Today's match-up previews, opening lines, and key stats to know before games.</p>
      </div>
      <div class="email-card">
        <div class="to-line">To: <input type="text" value="you@email.com" readonly aria-label="Email"></div>
        <div class="subject-line">Subject: <span>The Plus</span></div>
        <p>Breaking headlines, standings, injury reports, and league charts.</p>
      </div>
      <div class="email-card">
        <div class="to-line">To: <input type="text" value="you@email.com" readonly aria-label="Email"></div>
        <div class="subject-line">Subject: <span>The Round-Up</span></div>
        <p>End-of-day statistical summary and tomorrow's schedule highlights.</p>
      </div>
    </div>
  </section>

</div>

<!-- TRUST BAR -->
<div class="trust-bar reveal">
  <div class="trust-inner">
    <div class="trust-item"><span class="ti">🔒</span><div><strong>Secure Checkout</strong>All transactions protected</div></div>
    <div class="trust-item"><span class="ti">❌</span><div><strong>Cancel Anytime</strong>No long-term contracts</div></div>
    <div class="trust-item"><span class="ti">📊</span><div><strong>Real Sports Data</strong>Powered by SportsData.com</div></div>
    <div class="trust-item"><span class="ti">🧸</span><div><strong>Sportsdata Odds</strong>Exclusive member perks</div></div>
  </div>
</div>

<script>
// ── Hamburger ──
const hamburger = document.getElementById('hamburger');
const mobileNav = document.getElementById('mobile-nav');
hamburger.addEventListener('click', () => {
  const isOpen = mobileNav.classList.toggle('open');
  hamburger.classList.toggle('open', isOpen);
  hamburger.setAttribute('aria-expanded', isOpen);
});
function closeMobileNav() {
  mobileNav.classList.remove('open');
  hamburger.classList.remove('open');
  hamburger.setAttribute('aria-expanded', 'false');
}
document.addEventListener('click', (e) => {
  if (!hamburger.contains(e.target) && !mobileNav.contains(e.target)) closeMobileNav();
});
window.addEventListener('resize', () => { if (window.innerWidth > 768) closeMobileNav(); });

// ── Zelle: no public deep-link — copy number for bank / Zelle app ──
const zellePayLink = document.getElementById('zelle-pay-link');
const zellePayHint = document.getElementById('zelle-pay-hint');
if (zellePayLink) {
  zellePayLink.addEventListener('click', async (e) => {
    e.preventDefault();
    const num = zellePayLink.getAttribute('data-zelle') || '9542923096';
    const resetHint = () => {
      zellePayLink.classList.remove('is-copied');
      if (zellePayHint) zellePayHint.textContent = 'Mog Enterprises LLC';
    };
    try {
      await navigator.clipboard.writeText(num);
      zellePayLink.classList.add('is-copied');
      if (zellePayHint) zellePayHint.textContent = 'Copied';
      setTimeout(resetHint, 2000);
    } catch (_) {
      if (zellePayHint) zellePayHint.textContent = 'Copy failed';
      setTimeout(resetHint, 2000);
    }
  });
}

// ── Scroll reveal ──
const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 60);
      io.unobserve(entry.target);
    }
  });
}, { threshold: 0.08 });
revealEls.forEach(el => io.observe(el));
</script>
</body>
</html>

@endsection