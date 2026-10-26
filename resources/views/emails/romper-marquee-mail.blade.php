@php
  $abs = static function ($url): string {
      $url = trim((string) $url);
      if ($url === '') {
          return '';
      }
      $url = preg_replace('#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?#i', 'https://sportsdata.com', $url) ?? $url;
      if (str_starts_with($url, '//')) {
          return 'https:'.$url;
      }
      if (preg_match('#^https?://#i', $url)) {
          return $url;
      }

      return 'https://sportsdata.com/'.ltrim($url, '/');
  };

  $P = $page ?? [];
  $weather = $P['weather'] ?? [];
  $experts = array_slice(array_values($P['experts'] ?? []), 0, 4);
  $buzz = $P['buzz'] ?? [];
  $featured = $P['featured'] ?? [];
  $kpis = $risk['kpis'] ?? [];
  $chartLabel = (string) ($risk['chart']['section_label'] ?? 'Net units by month');
  $purchaseCfg = config('romper_marquee.purchase_special', []);
  $purchase = $P['purchase_special'] ?? $purchaseCfg;
  $purchasePack = $purchase['pack'] ?? $purchaseCfg['pack'] ?? [];
  $ticketCards = array_values($ticketCards ?? []);
  $ticketRows = array_chunk($ticketCards, 2);
  $monthRows = array_chunk(array_values($riskMonths ?? []), 2);

  $featuredUrl = (string) ($featured['url'] ?? '');
  if ($featuredUrl === '' || $featuredUrl === '#') {
      $featuredUrl = $abs('/romper-marquee');
  } else {
      $featuredUrl = $abs($featuredUrl);
  }
  $registerUrl = $abs('/register');
  $loginUrl = $abs('/login');
  $seeAllUrl = 'https://www.playbooksports.com/sdexperts/';

  $resultShow = ! empty($featured['result_show']);
  $resultEmoji = (string) ($featured['result_display'] ?? ($resultShow ? ($featured['result_emoji'] ?? '—') : '—'));
  $wagerLabel = trim((string) ($featured['wager_type'] ?? ''));
  if ($wagerLabel === '') {
      $wagerLabel = '—';
  }
  $lineValue = trim((string) ($featured['line'] ?? ''));
  if ($lineValue === '') {
      $lineValue = '—';
  }
  $heroGreeting = (string) ($weather['greeting'] ?? 'Good Morning');
  $heroName = trim((string) ($weather['name'] ?? ''));
  if ($heroName !== '') {
      $heroName = explode(' ', $heroName)[0] ?? $heroName;
  }
  $photo = $abs($featured['photo'] ?? '');
  $awayTeam = is_array($featured['away'] ?? null) ? $featured['away'] : [];
  $homeTeam = is_array($featured['home'] ?? null) ? $featured['home'] : [];
  $awayLogo = $abs($awayTeam['logo'] ?? 'img/nbalogo/noimage.png');
  $homeLogo = $abs($homeTeam['logo'] ?? 'img/nbalogo/noimage.png');
  $awayName = (string) ($awayTeam['name'] ?? 'Away');
  $homeName = (string) ($homeTeam['name'] ?? 'Home');
  $buzzImage = $abs($buzz['image_url'] ?? '');
  $buzzLink = trim((string) ($buzz['link_url'] ?? ''));
  $buzzLinkLabel = trim((string) ($buzz['link_label'] ?? ''));
  $mlbLogo = $abs('img/MLBGroupOrange.png');

  $panelWins = 0;
  $panelLosses = 0;
  foreach ($experts as $panelRow) {
      if (preg_match('/^(\d+)\s*-\s*(\d+)/', (string) ($panelRow['yday'] ?? ''), $panelMatch)) {
          $panelWins += (int) $panelMatch[1];
          $panelLosses += (int) $panelMatch[2];
      }
  }
  $panelTotal = $panelWins + $panelLosses;
  $panelRate = $panelTotal > 0 ? (int) round(($panelWins / $panelTotal) * 100) : 0;

  $band = 'background-color:#e85a20;background-image:linear-gradient(90deg,#ffb02e 0%,#f9801d 18%,#e85a20 38%,#c2304a 58%,#8a1f4a 78%,#4a1230 100%);';
  $font = "font-family:Arial,Helvetica,sans-serif;";
  $oswald = "font-family:Arial,Helvetica,sans-serif;";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>SDXperts Marquee</title>
<style>
  body,table,td,a{ -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
  table,td{ mso-table-lspace:0pt; mso-table-rspace:0pt; }
  img{ -ms-interpolation-mode:bicubic; border:0; outline:none; text-decoration:none; }
  body{ margin:0; padding:0; width:100% !important; background:#0b1c2e; }
  @media only screen and (max-width:620px){
    .rm-wrap{ width:100% !important; max-width:100% !important; }
    .rm-hero-col,.rm-stack-col{ display:block !important; width:100% !important; max-width:100% !important; padding-left:0 !important; padding-right:0 !important; padding-bottom:12px !important; }
    .rm-gutter{ display:none !important; width:0 !important; height:0 !important; font-size:0 !important; line-height:0 !important; }
  }
  .rme-send{max-width:720px;margin:0 auto;padding:12px 8px 0;{{ $font }}color:#0b2545;}
  .rme-send form{background:#fff;border-radius:12px;padding:12px;}
  .rme-send label{display:block;font-size:13px;font-weight:700;margin:0 0 4px;}
  .rme-send label small{font-weight:500;color:#5b647a;}
  .rme-send select,.rme-send input[type="text"]{width:100%;box-sizing:border-box;min-height:44px;border:1px solid #d1d5db;border-radius:8px;padding:8px 10px;font-size:14px;background:#fff;}
  .rme-send select{min-height:88px;}
  .rme-send .rme-hint{margin:4px 0 0;font-size:12px;color:#8d2d2d;}
  .rme-send .rme-note{margin:4px 0 0;font-size:12px;color:#5b647a;}
  .rme-send .rme-ok{margin:0 0 8px;font-size:13px;font-weight:700;color:#1e9e5b;}
  .rme-send button{min-height:44px;padding:8px 18px;border:0;border-radius:8px;background:#1f4e8c;color:#fff;font-size:14px;font-weight:700;cursor:pointer;width:100%;}
</style>
</head>
<body style="margin:0;padding:0;background:#0b1c2e;">
@if(!empty($showSendForm))
<div class="rme-send">
  @if(session('sent'))
    <p class="rme-ok">{{ session('sent') }}</p>
  @endif
  <form method="post" action="{{ route('email-romper-marquee.send') }}">
    @csrf
    <div style="margin-bottom:10px;">
      <label>Recipients <small>(select email(s))</small></label>
      <select name="to_ids[]" multiple required aria-label="Recipients">
        @foreach($contacts ?? [] as $c)
          <option value="{{ $c->id }}" @if(collect(old('to_ids', []))->contains($c->id)) selected @endif>
            {{ trim((string) ($c->name ?? '')) !== '' ? $c->name.' - '.$c->email : $c->email }}
          </option>
        @endforeach
      </select>
      @error('to_ids')
        <p class="rme-hint">{{ $message }}</p>
      @else
        <p class="rme-note">Select at least one recipient.</p>
      @enderror
    </div>
    <div style="margin-bottom:10px;">
      <label>Subject <small>(required)</small></label>
      <input type="text" name="subject" value="{{ old('subject', 'SportsData') }}" required>
      @error('subject')
        <p class="rme-hint">{{ $message }}</p>
      @enderror
    </div>
    <button type="submit">Send</button>
  </form>
</div>
@endif
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;background:#0b1c2e;">
  <tr>
    <td align="center" style="padding:8px;">
      <table role="presentation" class="rm-wrap" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:720px;{{ $font }}">

        {{-- HERO: weather | greeting | brand --}}
        <tr>
          <td style="padding:12px;border-radius:14px;{{ $band }}">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td class="rm-hero-col" width="34%" valign="middle" style="width:34%;padding:0 6px 0 0;">
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:rgba(120,170,255,.35);border:1px solid rgba(255,255,255,.42);border-radius:16px;">
                    <tr>
                      <td width="40" valign="middle" style="padding:10px 2px 10px 10px;font-size:28px;line-height:1;color:#fff;">{{ $weather['icon_emoji'] ?? '⛅' }}</td>
                      <td width="52" valign="middle" style="padding:10px 4px;{{ $font }}font-size:24px;font-weight:800;color:#fff;line-height:1;">{{ $weather['temp_display'] ?? (($weather['temp'] ?? '25').'°') }}</td>
                      <td valign="middle" style="padding:10px 10px 10px 0;{{ $font }}color:#fff;">
                        <div style="font-size:13px;font-weight:700;line-height:1.2;">{{ $weather['condition'] ?? 'Partly Cloudy' }}</div>
                        @if(!empty($weather['location']))
                          <div style="font-size:11px;font-weight:600;line-height:1.2;color:rgba(255,255,255,.9);">{{ $weather['location'] }}</div>
                        @endif
                        @if(!empty($weather['datetime']))
                          <div style="font-size:10px;font-weight:600;line-height:1.2;color:rgba(255,255,255,.78);">{{ $weather['datetime'] }}</div>
                        @endif
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="rm-hero-col" width="28%" valign="middle" align="center" style="width:28%;padding:8px 6px;text-align:center;">
                  <div style="{{ $font }}font-style:italic;font-weight:700;font-size:20px;color:#fff8ec;line-height:1.2;">{{ $heroGreeting }}</div>
                  @if($heroName !== '')
                    <div style="{{ $font }}font-weight:800;font-size:20px;color:#fff;line-height:1.15;padding-top:2px;">{{ $heroName }}</div>
                  @endif
                </td>
                <td class="rm-hero-col" width="38%" valign="middle" style="width:38%;padding:0 0 0 6px;">
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-radius:8px;overflow:hidden;">
                    <tr>
                      <td width="52" valign="middle" align="center" style="padding:10px 6px 10px 10px;background:#29120f;">
                        <div style="width:40px;height:44px;line-height:44px;text-align:center;border-radius:8px 8px 16px 16px;background:#D85A30;color:#FAEEDA;{{ $oswald }}font-weight:700;font-size:18px;border:1px solid #FAEEDA;">M</div>
                      </td>
                      <td valign="middle" style="padding:10px 10px 10px 0;background:#29120f;">
                        <div style="{{ $font }}font-size:12px;font-weight:700;color:#fff;line-height:1.15;">{{ $P['brand'] ?? 'SportsData Odds' }}</div>
                        <div style="{{ $oswald }}font-size:18px;font-weight:700;color:#fff;line-height:1.1;">{{ $P['hero_title'] ?? 'SDXperts Marquee' }}</div>
                      </td>
                    </tr>
                    <tr>
                      <td colspan="2" style="background:#291648;color:#f5c84b;{{ $font }}font-size:11px;font-weight:700;padding:7px 12px;">{{ $P['schedule_note'] ?? 'Mon–Sat after 4:20 • Sun after 11am' }}</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr><td style="height:14px;line-height:14px;font-size:14px;">&nbsp;</td></tr>

        {{-- BUZZ | 5-PACK --}}
        <tr>
          <td>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:separate;border-spacing:0;">
              <tr>
                <td class="rm-stack-col" width="49%" valign="top" bgcolor="#fffaf4" style="width:49%;background:#fffaf4;border:2px solid #f58220;border-radius:14px;">
            <table role="presentation" width="100%" height="100%" cellpadding="0" cellspacing="0" border="0" style="height:100%;">
            <tr>
              <td style="padding:10px 12px;border-radius:12px 12px 0 0;{{ $band }}">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                  <tr>
                    <td style="{{ $oswald }}font-size:14px;font-weight:700;color:#fff;letter-spacing:.04em;text-transform:uppercase;">What's Buzzing</td>
                    <td align="right" style="{{ $font }}font-size:12px;font-weight:700;color:#fff;">{{ $P['buzz_date'] ?? now()->format('D · M j') }} 🐝</td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td height="100%" valign="top" style="padding:12px;height:100%;{{ $font }}color:#1a2230;">
                @if(!empty($buzz['greeting']))
                  <div style="font-size:15px;font-weight:800;line-height:1.3;margin:0 0 8px;">{{ $buzz['greeting'] }}</div>
                @endif
                @foreach(preg_split("/\n{2,}/", (string) ($buzz['body'] ?? '')) ?: [] as $para)
                  @if(trim($para) !== '')
                    <p style="margin:0 0 8px;font-size:13px;line-height:1.45;">{!! nl2br(e(trim($para))) !!}</p>
                  @endif
                @endforeach
                @if($buzzImage !== '')
                  <img src="{{ $buzzImage }}" alt="{{ $buzz['greeting'] ?? "What's Buzzing" }}" width="320" style="display:block;width:100%;max-width:320px;height:auto;border:0;border-radius:8px;margin-top:8px;">
                @endif
                @if($buzzLink !== '' && $buzzLinkLabel !== '')
                  <a href="{{ $abs($buzzLink) }}" style="display:inline-block;margin-top:8px;{{ $font }}font-size:13px;font-weight:700;color:#fff;background:#0b2545;text-decoration:none;border-radius:999px;padding:10px 16px;">{{ $buzzLinkLabel }}</a>
                @endif
              </td>
            </tr>
            </table>
                </td>
                <td class="rm-gutter" width="14" style="width:14px;font-size:0;line-height:0;">&nbsp;</td>
                <td class="rm-stack-col" width="49%" valign="top" style="width:49%;padding:14px 10px;border-radius:14px;{{ $band }}">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td style="{{ $oswald }}font-size:20px;font-weight:700;letter-spacing:.04em;color:#ffd84a;text-transform:uppercase;">{{ $purchase['title'] ?? '5-Pack' }}</td>
                <td align="right">
                  @if(!empty($purchase['save'] ?? $purchaseCfg['save'] ?? ''))
                    <span style="{{ $font }}font-size:11px;font-weight:700;color:#ffd84a;border:1px solid rgba(255,255,255,.22);border-radius:999px;padding:4px 8px;">{{ $purchase['save'] ?? $purchaseCfg['save'] }}</span>
                  @endif
                </td>
              </tr>
            </table>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:10px;">
              <tr>
                @foreach($purchasePack as $row)
                  @php $packPhoto = $abs($row['photo'] ?? ''); @endphp
                  <td width="20%" valign="top" align="center" style="padding:3px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#140c10;border:1px solid rgba(255,255,255,.4);border-radius:8px;">
                      <tr>
                        <td align="center" valign="middle" height="48" style="height:48px;padding:0;line-height:0;background:#140c10;overflow:hidden;">
                          @if($packPhoto !== '')
                            <img src="{{ $packPhoto }}" alt="{{ $row['name'] ?? '' }}" width="48" height="48" style="display:block;width:48px;height:48px;max-width:48px;border:0;margin:0 auto;object-fit:cover;object-position:center 22%;">
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td align="center" style="padding:5px 2px 6px;background:#140c10;">
                          <div style="{{ $font }}font-size:10px;font-weight:700;color:#fff;line-height:1.1;">{{ $row['name'] ?? '' }}</div>
                          <div style="{{ $font }}font-size:12px;font-weight:800;color:#ffd84a;line-height:1.2;">{{ $row['price'] ?? '' }}</div>
                        </td>
                      </tr>
                    </table>
                  </td>
                @endforeach
              </tr>
            </table>
            <div style="{{ $font }}font-size:13px;font-weight:600;color:rgba(255,255,255,.92);padding:10px 0 4px;">5 tipsters included</div>
            <div style="padding:4px 0 8px;">
              <span style="{{ $oswald }}font-size:16px;color:rgba(255,255,255,.8);text-decoration:line-through;">Total {{ $purchase['retail'] ?? '$140' }}</span>
              &nbsp;
              <span style="{{ $oswald }}font-size:26px;font-weight:700;color:#fff;">{{ $purchase['prepaid'] ?? '$98' }}</span>
            </div>
            <div style="{{ $font }}font-size:13px;font-weight:600;color:#fff;padding-bottom:12px;">{{ $purchase['vip_line'] ?? 'Marquee included' }}</div>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td align="center" bgcolor="#ffffff" style="background:#ffffff;border-radius:12px;">
                  <a href="{{ $registerUrl }}" style="display:inline-block;{{ $oswald }}font-size:14px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;text-decoration:none;color:#4a1230;padding:12px 12px;">{{ $purchase['button'] ?? 'Join VIP · $98' }} →</a>
                </td>
              </tr>
            </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <tr><td style="height:14px;line-height:14px;font-size:14px;">&nbsp;</td></tr>

        {{-- YESTERDAY TICKETS --}}
        <tr>
          <td style="padding:12px;border-radius:12px;background:#fff;border:1px solid #e4e7ec;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td width="38%" align="center" style="padding:0 4px 10px 0;">
                  <div style="{{ $font }}font-size:11px;font-weight:700;color:#fff;background:#e85a20;border-radius:999px;padding:8px 6px;">Yesterday Tickets</div>
                </td>
                <td width="32%" align="center" style="padding:0 4px 10px;">
                  <div style="{{ $font }}font-size:11px;font-weight:700;color:#3d4a5c;background:#eef1f4;border-radius:999px;padding:8px 6px;">Quick Look</div>
                </td>
                <td width="30%" align="center" style="padding:0 0 10px 4px;">
                  <a href="{{ $seeAllUrl }}" style="{{ $font }}font-size:12px;font-weight:700;color:#1f4e8c;text-decoration:underline;">See All</a>
                </td>
              </tr>
            </table>
            @forelse($ticketRows as $row)
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  @foreach($row as $card)
                    <td width="50%" valign="top" style="padding:4px;">
                      <a href="{{ $abs($card['url'] ?? $seeAllUrl) }}" style="text-decoration:none;color:#1a1640;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                          <tr>
                            <td align="center" style="padding:0;">
                              @if(!empty($card['photo']))
                                <img src="{{ $abs($card['photo']) }}" alt="{{ $card['name'] ?? '' }}" width="48" height="48" style="display:block;width:48px;height:48px;border-radius:50%;border:0;">
                              @endif
                            </td>
                          </tr>
                          <tr>
                            <td align="center" style="padding:8px 6px;background:#fff;border:1px solid #e8c9ce;border-radius:10px;{{ $font }}">
                              <div style="font-size:13px;font-weight:800;color:#1a1640;line-height:1.2;">{{ $card['name'] ?? '' }}</div>
                              <div style="font-size:11px;font-weight:600;color:#3f9b4a;line-height:1.35;">{{ $card['yday'] ?? '' }}</div>
                              @if(!empty($card['l10']))
                                <div style="font-size:11px;font-weight:600;color:#3f9b4a;line-height:1.35;">{{ $card['l10'] }}</div>
                              @endif
                            </td>
                          </tr>
                        </table>
                      </a>
                    </td>
                  @endforeach
                  @if(count($row) === 1)
                    <td width="50%">&nbsp;</td>
                  @endif
                </tr>
              </table>
            @empty
              <p style="margin:0;padding:12px;text-align:center;{{ $font }}font-size:12px;color:#5b647a;">No Y'day tickets yet.</p>
            @endforelse
          </td>
        </tr>

        <tr><td style="height:14px;line-height:14px;font-size:14px;">&nbsp;</td></tr>

        {{-- MARQUEE --}}
        <tr>
          <td style="padding:18px 14px 20px;border-radius:14px;text-align:center;{{ $band }}">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td colspan="2" style="{{ $oswald }}font-size:16px;font-weight:700;color:#fff;text-align:center;padding-bottom:8px;border-bottom:2px solid rgba(255,255,255,.55);">SportsData Marquee</td>
              </tr>
              <tr>
                <td width="50%" style="{{ $font }}font-size:13px;font-weight:700;color:#ffb02e;text-align:left;padding-top:8px;">Y'Day</td>
                <td width="50%" style="{{ $font }}font-size:13px;font-weight:700;color:rgba(255,255,255,.75);text-align:right;padding-top:8px;">Last 7</td>
              </tr>
            </table>
            <div style="padding:12px 0 8px;">
              @if($photo !== '')
                <img src="{{ $photo }}" alt="{{ $featured['name'] ?? 'Featured' }}" width="96" height="96" style="display:inline-block;width:96px;height:96px;border-radius:50%;border:3px solid #fff;">
              @endif
            </div>
            <div style="{{ $oswald }}font-size:22px;font-weight:700;color:#fff;padding-bottom:12px;">{{ $featured['name'] ?? 'Featured' }}</div>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td width="33%" valign="top" style="padding:4px;">
                  <div style="background:rgba(0,0,0,.28);border-radius:8px;padding:10px 6px;">
                    <div style="{{ $font }}font-size:10px;font-weight:700;letter-spacing:.04em;color:rgba(255,255,255,.75);text-transform:uppercase;">Odds</div>
                    <div style="{{ $oswald }}font-size:20px;font-weight:700;color:#fff;">{{ $featured['odds'] ?? '—' }}</div>
                  </div>
                </td>
                <td width="33%" valign="top" style="padding:4px;">
                  <div style="background:rgba(0,0,0,.28);border-radius:8px;padding:10px 6px;">
                    <div style="{{ $font }}font-size:10px;font-weight:700;letter-spacing:.04em;color:rgba(255,255,255,.75);text-transform:uppercase;">{{ $wagerLabel }}</div>
                    <div style="{{ $oswald }}font-size:20px;font-weight:700;color:#fff;">{{ $lineValue }}</div>
                  </div>
                </td>
                <td width="33%" valign="top" style="padding:4px;">
                  <div style="background:rgba(0,0,0,.28);border-radius:8px;padding:10px 6px;">
                    <div style="{{ $font }}font-size:10px;font-weight:700;letter-spacing:.04em;color:rgba(255,255,255,.75);text-transform:uppercase;">Result</div>
                    <div style="font-size:22px;line-height:1.2;">{{ $resultEmoji }}</div>
                  </div>
                </td>
              </tr>
            </table>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:8px;">
              <tr>
                <td width="28%" align="center" valign="middle" style="padding:6px;background:#fff;border-radius:8px;">
                  <img src="{{ $awayLogo }}" alt="{{ $awayName }}" width="48" height="48" style="display:block;margin:0 auto;width:48px;height:48px;border:0;">
                  <div style="{{ $font }}font-size:10px;font-weight:700;color:#1a2230;">{{ $awayName }}</div>
                </td>
                <td width="44%" align="center" valign="middle" style="padding:6px;">
                  <a href="{{ $featuredUrl }}" style="display:inline-block;{{ $oswald }}font-size:14px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;text-decoration:none;color:#ffffff;background:#ff4400;border-radius:8px;padding:12px 8px;">BUY TICKET</a>
                </td>
                <td width="28%" align="center" valign="middle" style="padding:6px;background:#fff;border-radius:8px;">
                  <img src="{{ $homeLogo }}" alt="{{ $homeName }}" width="48" height="48" style="display:block;margin:0 auto;width:48px;height:48px;border:0;">
                  <div style="{{ $font }}font-size:10px;font-weight:700;color:#1a2230;">{{ $homeName }}</div>
                </td>
              </tr>
              @if(trim((string) ($featured['event_when'] ?? '')) !== '')
              <tr>
                <td colspan="3" align="center" style="padding:10px 6px 2px;{{ $font }}font-size:14px;font-weight:800;color:#fff;line-height:1.2;white-space:normal;">{{ $featured['event_when'] }}</td>
              </tr>
              @endif
            </table>
          </td>
        </tr>

        <tr><td style="height:14px;line-height:14px;font-size:14px;">&nbsp;</td></tr>

        {{-- RISK & RETURN --}}
        <tr>
          <td style="background:#f6f7f9;border:3px solid #ff6b2c;border-radius:14px;padding:8px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="{{ $band }}border-radius:10px;">
              <tr>
                <td style="padding:10px;">
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#fff;border-radius:8px;">
                    <tr>
                      <td width="34%" align="center" style="padding:8px 6px;{{ $oswald }}font-size:16px;font-weight:700;color:#0b2545;letter-spacing:.04em;">SDXPERTS</td>
                      <td width="32%" align="center" style="padding:8px 6px;">
                        <img src="{{ $mlbLogo }}" alt="SportsData Odds" width="110" height="36" style="display:block;margin:0 auto;max-width:110px;height:auto;border:0;">
                      </td>
                      <td width="34%" align="center" style="padding:8px 6px;{{ $oswald }}font-size:16px;font-weight:700;color:#0b2545;letter-spacing:.04em;">MARQUEE</td>
                    </tr>
                  </table>
                  <div style="padding:8px 0 2px;text-align:center;{{ $oswald }}font-size:16px;font-weight:600;color:#fff;">All-Time Risk &amp; Return</div>
                </td>
              </tr>
            </table>
            <div style="{{ $font }}font-size:12px;font-weight:600;color:#3d4a5c;padding:10px 8px 6px;">Year: All years &nbsp;·&nbsp; Month: All months</div>
            @php
              $kpiCards = [
                [$kpis['record_label'] ?? 'All-time record', $kpis['record'] ?? '—', $kpis['win_rate'] ?? '', '#0b2545'],
                ['Net units', $kpis['net_units'] ?? '—', $kpis['total_picks'] ?? '', ((float) ($kpis['net_units_raw'] ?? 0)) >= 0 ? '#1e9e5b' : '#d64545'],
                ['ROI on capital', $kpis['roi'] ?? '—', $kpis['risked_sub'] ?? '', ((float) ($kpis['roi_raw'] ?? 0)) >= 0 ? '#1e9e5b' : '#d64545'],
                ['Monthly ledger', $kpis['monthly_ledger'] ?? '—', $kpis['monthly_ledger_sub'] ?? '', '#0b2545'],
                ['Profit days', $kpis['profit_days'] ?? '—', $kpis['profit_days_sub'] ?? '', '#1e9e5b'],
                ['Loss days', $kpis['loss_days'] ?? '—', $kpis['loss_days_sub'] ?? '', '#d64545'],
                ['Best day', $kpis['best_day'] ?? '—', $kpis['best_day_sub'] ?? '', '#1e9e5b'],
                ['Worst day', $kpis['worst_day'] ?? '—', $kpis['worst_day_sub'] ?? '', '#d64545'],
              ];
              $kpiRows = array_chunk($kpiCards, 2);
            @endphp
            @foreach($kpiRows as $kpiRow)
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  @foreach($kpiRow as $kpi)
                    <td width="50%" valign="top" style="padding:4px;">
                      <div style="background:#fff;border:1px solid #e4e7ec;border-radius:10px;padding:10px;">
                        <div style="{{ $font }}font-size:10px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;color:#6b7686;">{{ $kpi[0] }}</div>
                        <div style="{{ $oswald }}font-size:20px;font-weight:700;color:{{ $kpi[3] }};line-height:1.15;">{{ $kpi[1] }}</div>
                        <div style="{{ $font }}font-size:11px;color:#6b7686;">{{ $kpi[2] }}</div>
                      </div>
                    </td>
                  @endforeach
                </tr>
              </table>
            @endforeach
            <div style="{{ $font }}font-size:11px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;color:#6b7686;padding:10px 4px 4px;">{{ $chartLabel }}</div>
            <div style="{{ $font }}font-size:11px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;color:#6b7686;padding:0 4px 6px;">Monthly breakdown</div>
            @foreach($monthRows as $mRow)
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  @foreach($mRow as $mo)
                    <td width="50%" valign="top" style="padding:4px;">
                      <div style="background:#fff;border:1px solid #e4e7ec;border-left:3px solid {{ !empty($mo['win']) ? '#1e9e5b' : '#d64545' }};border-radius:8px;padding:8px 10px;">
                        <div style="{{ $font }}font-size:11px;font-weight:700;color:#6b7686;">{{ $mo['name'] ?? '' }}</div>
                        <div style="{{ $font }}font-size:13px;font-weight:700;color:#0b2545;">{{ $mo['rec'] ?? '' }}</div>
                        <div style="{{ $font }}font-size:12px;font-weight:700;color:{{ !empty($mo['win']) ? '#1e9e5b' : '#d64545' }};">{{ $mo['net'] ?? '' }}</div>
                      </div>
                    </td>
                  @endforeach
                  @if(count($mRow) === 1)
                    <td width="50%">&nbsp;</td>
                  @endif
                </tr>
              </table>
            @endforeach
          </td>
        </tr>

        <tr><td style="height:14px;line-height:14px;font-size:14px;">&nbsp;</td></tr>

        {{-- SDXPERTS Y'DAY --}}
        <tr>
          <td style="background:#1a0c1e;border:2px solid #f58220;border-radius:14px;padding:12px 10px 8px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td width="28%" style="{{ $oswald }}font-size:16px;font-weight:700;color:#ffd84a;text-transform:uppercase;padding:6px;">Y'day</td>
                <td width="44%" align="center" style="{{ $oswald }}font-size:16px;font-weight:700;color:#fff;letter-spacing:.04em;">SDXPERTS</td>
                <td width="28%" align="right" style="{{ $oswald }}font-size:16px;font-weight:700;color:rgba(255,255,255,.55);text-transform:uppercase;padding:6px;">Today</td>
              </tr>
            </table>
            <div style="{{ $font }}font-size:12px;color:rgba(255,255,255,.7);padding:0 6px 8px;">Yesterday's results</div>
            @foreach($experts as $rank => $expert)
              @php
                $expPhoto = $abs($expert['photo'] ?? '');
                $expUrl = (string) ($expert['url'] ?? '#');
                $expUrl = ($expUrl === '' || $expUrl === '#') ? $seeAllUrl : $abs($expUrl);
                $panelRecord = (string) ($expert['yday'] ?? '0-0');
                $l10 = (string) ($expert['l10'] ?? '0-0');
                $isTrophy = !empty($expert['is_trophy']);
                $l10Bg = '#e7ebf0';
                $l10Color = '#3d4a5c';
                if (preg_match('/^(\d+)\s*-\s*(\d+)/', $l10, $l10Match)) {
                    $l10Wins = (int) $l10Match[1];
                    $l10Losses = (int) $l10Match[2];
                    if ($l10Wins > $l10Losses) {
                        $l10Bg = '#1e9e5b';
                        $l10Color = '#fff';
                    } elseif ($l10Wins < $l10Losses) {
                        $l10Bg = '#f4d6d6';
                        $l10Color = '#8d2d2d';
                    }
                }
              @endphp
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-bottom:1px solid rgba(255,255,255,.08);">
                <tr>
                  <td width="24" valign="middle" style="padding:8px 4px;{{ $oswald }}font-size:14px;font-weight:700;color:#ffd84a;">{{ $rank + 1 }}</td>
                  <td width="52" valign="middle" style="padding:8px 4px;">
                    @if($expPhoto !== '')
                      <img src="{{ $expPhoto }}" alt="{{ $expert['name'] ?? '' }}" width="44" height="44" style="display:block;width:44px;height:44px;border-radius:50%;border:2px solid rgba(255,255,255,.25);">
                    @else
                      <div style="width:44px;height:44px;line-height:44px;text-align:center;border-radius:50%;background:#243556;color:#fff;{{ $oswald }}font-size:14px;">{{ $expert['initials'] ?? '?' }}</div>
                    @endif
                  </td>
                  <td valign="middle" style="padding:8px 4px;">
                    <a href="{{ $expUrl }}" style="text-decoration:none;">
                      <div style="{{ $oswald }}font-size:16px;font-weight:700;color:#fff;line-height:1.15;">{{ $expert['name'] ?? '' }}</div>
                      <div style="{{ $font }}font-size:12px;font-weight:600;color:rgba(255,255,255,.86);">Y'day {{ $panelRecord }}</div>
                    </a>
                  </td>
                  <td width="28" align="center" valign="middle" style="font-size:18px;">{{ $isTrophy ? '🏆' : '' }}</td>
                  <td width="58" valign="middle" style="padding:8px 4px;">
                    <div style="background:{{ $l10Bg }};color:{{ $l10Color }};border-radius:8px;padding:6px 4px;text-align:center;">
                      <div style="{{ $font }}font-size:9px;font-weight:700;letter-spacing:.04em;">L10</div>
                      <div style="{{ $font }}font-size:13px;font-weight:800;">{{ $l10 }}</div>
                    </div>
                  </td>
                </tr>
              </table>
            @endforeach
            <div style="background:rgba(255,255,255,.06);border-radius:10px;padding:12px;margin-top:10px;">
              <div style="{{ $oswald }}font-size:12px;font-weight:700;letter-spacing:.04em;color:#ffd84a;text-transform:uppercase;">Combined Y'day</div>
              <div style="{{ $oswald }}font-size:28px;font-weight:700;color:#fff;line-height:1.1;">{{ $panelWins }}-{{ $panelLosses }}</div>
              <div style="{{ $font }}font-size:13px;color:rgba(255,255,255,.8);">{{ $panelTotal > 0 ? $panelRate.'% win rate' : 'No results yet' }}</div>
              @if($panelTotal > 0)
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:8px;">
                  <tr>
                    <td width="{{ max($panelRate, 1) }}%" style="height:8px;background:#1e9e5b;font-size:8px;line-height:8px;">&nbsp;</td>
                    <td width="{{ max(100 - $panelRate, 1) }}%" style="height:8px;background:#d64545;font-size:8px;line-height:8px;">&nbsp;</td>
                  </tr>
                </table>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                  <tr>
                    <td style="{{ $font }}font-size:11px;color:rgba(255,255,255,.75);padding-top:4px;">{{ $panelWins }} wins</td>
                    <td align="right" style="{{ $font }}font-size:11px;color:rgba(255,255,255,.75);padding-top:4px;">{{ $panelLosses }} losses</td>
                  </tr>
                </table>
              @endif
            </div>
            <div style="text-align:center;padding:12px 0 4px;">
              <a href="{{ $seeAllUrl }}" style="{{ $oswald }}font-size:14px;font-weight:700;color:#fff;text-decoration:underline;">See all →</a>
            </div>
          </td>
        </tr>

        <tr><td style="height:14px;line-height:14px;font-size:14px;">&nbsp;</td></tr>

        {{-- FOOTER --}}
        <tr>
          <td style="background:#0b1c2e;border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:12px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td align="center" style="padding:4px;">
                  <a href="{{ $registerUrl }}" style="display:inline-block;{{ $font }}font-size:14px;font-weight:700;color:#fff;background:#f58220;text-decoration:none;border-radius:8px;padding:10px 16px;">Register</a>
                  <a href="{{ $loginUrl }}" style="display:inline-block;{{ $font }}font-size:14px;font-weight:700;color:#fff;background:#1f4e8c;text-decoration:none;border-radius:8px;padding:10px 16px;margin-left:8px;">Sign in</a>
                </td>
              </tr>
              <tr>
                <td align="center" style="padding:10px 4px 4px;{{ $font }}font-size:14px;font-weight:600;color:#fff;">
                  🇺🇸 {{ $P['tagline'] ?? 'May The Ball Bounce Our Way' }}
                </td>
              </tr>
            </table>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>
</body>
</html>
