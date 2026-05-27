@extends('layouts.default')

@section('content')



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Memorial Day Match Play Token Special — Playbook Sports</title>
  <style>
    /* body { margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif; } */
    .wrapper { max-width: 600px; margin: 0 auto; background: #ffffff; }
    .header img { width: 100%; display: block; }
    .content { padding: 24px 32px; color: #222222; }
    .tribute { background: #f9f4e8; border-left: 4px solid #b8860b; padding: 14px 18px; margin-bottom: 24px; font-size: 15px; line-height: 1.6; }
    .offer-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    .offer-table th { background: #1a3a1a; color: #ffffff; padding: 10px 14px; text-align: left; font-size: 14px; }
    .offer-table td { padding: 10px 14px; border-bottom: 1px solid #e0e0e0; font-size: 15px; }
    .offer-table tr:last-child td { border-bottom: none; }
    .offer-table .highlight { font-weight: bold; color: #1a6b1a; }
    .cta-block { text-align: center; margin: 28px 0; }
    .cta-button { display: inline-block; background: #c8202a; color: #ffffff; text-decoration: none; font-size: 18px; font-weight: bold; padding: 16px 36px; border-radius: 4px; letter-spacing: 0.5px; }
    .cta-button:hover { background: #a01820; }
    .phone { text-align: center; font-size: 22px; font-weight: bold; color: #1a3a1a; margin: 8px 0 24px; }
    .phone a { color: #1a3a1a; text-decoration: none; }
    .deadline { background: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; padding: 12px 18px; text-align: center; font-size: 15px; margin: 20px 0; }
    .deadline strong { color: #c8202a; }
    .signature { font-style: italic; font-size: 14px; color: #555; border-top: 1px solid #e0e0e0; padding-top: 16px; margin-top: 24px; line-height: 1.7; }
    .products { font-size: 14px; color: #444; line-height: 1.8; }
    .products ul { padding-left: 18px; margin: 8px 0; }
    /* .footer { background: #f4f4f4; text-align: center; padding: 16px; font-size: 12px; color: #888; } */
    img { max-width: 100%; height: auto; }
  </style>
</head>
<body>
  <div class="wrapper">

    <!-- Header Banner -->
    <div class="header">
      <img src="https://www.playbooksports.com/email/top2024.jpg" alt="Playbook Sports">
    </div>

    <div class="content">

      <!-- Memorial Day Tribute -->
      <div class="tribute">
        <img src="https://www.playbooksports.com/email/mw.jpg" alt="Memorial Day — Honoring Our Fallen Heroes">
        <p>To honor Memorial Day and the brave men and women who gave everything for our freedom, Playbook Sports is proud to offer a one-week Match Play Tokens Special.</p>
      </div>

      <!-- Offer Headline -->
      <div align="center"><img src="https://www.playbooksports.com/email/green.jpg" alt="One Week Only — Match Play Token Sale"></div>

      <p style="font-size:18px; font-weight:bold; text-align:center; color:#1a3a1a;">
        This ONE WEEK only sale doubles your tokens — instantly!
      </p>

      <img src="https://www.playbooksports.com/email/match.jpg" alt="Match Play Tokens">

      <hr style="border:none; border-top:1px solid #ddd; margin:20px 0;">

      <!-- Offer Table -->
      <div align="center"><img src="https://www.playbooksports.com/email/gold.jpg" alt="Gold Token Bonus" width="200"></div>

      <h2 style="font-size:17px; color:#1a3a1a; margin-bottom:8px;">Here's the Deal — It's Simple and Rewarding</h2>

      <table class="offer-table">
        <thead>
          <tr>
            <th>You Buy</th>
            <th>You Get FREE</th>
            <th>Net Cost</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>$50 in Tokens</td>
            <td class="highlight">$50 in FREE Tokens</td>
            <td>Half Price</td>
          </tr>
          <tr>
            <td>$100 in Tokens</td>
            <td class="highlight">$100 in FREE Tokens</td>
            <td>Half Price</td>
          </tr>
          <tr>
            <td>$500 in Tokens</td>
            <td class="highlight">$500 in FREE Tokens</td>
            <td>Half Price</td>
          </tr>
          <tr>
            <td>$1,000 in Tokens</td>
            <td class="highlight">$1,000 in FREE Tokens</td>
            <td>Half Price</td>
          </tr>
        </tbody>
      </table>

      <!-- Deadline callout -->
      <div class="deadline">
        ⏰ Offer valid <strong>Memorial Day through June 1, 2026</strong> — one week only!
      </div>

      <!-- What tokens buy -->
      <div class="products">
        <strong>Tokens are good on everything at PlaybookSports.com:</strong>
        <ul>
          <li>Playbook Football Newsletter (weekly or full season)</li>
          <li>Totals Tipsheet &amp; Midweek Alert Football Newsletter</li>
          <li>The Black Book</li>
          <li>2026 Playbook Football Preview Guide magazine</li>
          <li>Marc's LTS Football Service</li>
          <li>And much more!</li>
        </ul>
      </div>

      <!-- CTA -->
      <div class="cta-block">
        <a class="cta-button" href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=ALL">
          Claim My Match Play Bonus →
        </a>
      </div>

      <p class="phone">Or call us: <a href="tel:8007529266">800-752-9266</a></p>

      <img src="https://www.playbooksports.com/email/wwek.jpg" alt="This Week's Special">

      <!-- Personal sign-off -->
      <div class="signature">
        <p>I wanted to personally reach out because we truly value your business. This is a fantastic opportunity to stock up on tokens at half price — I didn't want you to miss it.</p>
        <p>— Marc Lawrence</p>
      </div>

    </div><!-- /content -->

  </div>
</body>
</html>



@endsection
