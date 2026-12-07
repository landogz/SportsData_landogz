<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <title>InsideScore renewal</title>
  <!--[if mso]>
  <style type="text/css">
    body, table, td { font-family: Arial, Helvetica, sans-serif !important; }
  </style>
  <![endif]-->
</head>
<body style="margin:0;padding:0;background:#eef2f7;font-family:Arial,Helvetica,sans-serif;color:#0f172a;-webkit-text-size-adjust:100%;">
  {{-- Inbox preview text --}}
  <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;mso-hide:all;">
    InsideScore renewal — no auto-charge. Renew online when you’re ready.
  </div>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#eef2f7;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #dbe3ee;">

          {{-- Brand header --}}
          <tr>
            <td style="background:#0b2545;padding:22px 24px;">
              <p style="margin:0 0 4px;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#93c5fd;">
                SportsData
              </p>
              <p style="margin:0;font-size:22px;font-weight:700;line-height:1.25;color:#ffffff;">
                InsideScore renewal
              </p>
            </td>
          </tr>

          {{-- Trust strip --}}
          <tr>
            <td style="background:#fff7ed;border-bottom:1px solid #fed7aa;padding:12px 24px;">
              <p style="margin:0;font-size:13px;font-weight:700;line-height:1.4;color:#9a3412;">
                One-time PayPal renew · No auto-charge · Cancel anytime by not renewing
              </p>
            </td>
          </tr>

          <tr>
            <td style="padding:24px;">
              <h1 style="margin:0 0 10px;font-size:20px;line-height:1.3;font-weight:700;color:#0b2545;">
                A package is coming up for renewal
              </h1>
              <p style="margin:0 0 20px;font-size:15px;line-height:1.55;color:#334155;">
                You can renew online whenever you’re ready. Nothing will charge unless you complete checkout.
              </p>

              @foreach($inmates as $inmate)
                @php
                  $expLabel = $inmate['sub_exp_date'] ?? '';
                  try {
                    if ($expLabel !== '') {
                      $expLabel = \Carbon\Carbon::parse($expLabel)->format('M j, Y');
                    }
                  } catch (\Throwable $e) {
                    // keep raw
                  }
                  $idTail = substr((string) ($inmate['inmate_id'] ?? ''), -4);
                @endphp
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #e2e8f0;border-radius:10px;margin:0 0 14px;background:#f8fafc;">
                  <tr>
                    <td style="padding:16px 18px;">
                      <p style="margin:0 0 12px;font-size:17px;font-weight:700;color:#0b2545;">
                        {{ $inmate['name'] }}
                      </p>
                      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                          <td style="padding:0 0 6px;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#64748b;width:88px;vertical-align:top;">
                            Inmate ID
                          </td>
                          <td style="padding:0 0 6px;font-size:14px;font-weight:600;color:#0f172a;">
                            ending · {{ $idTail !== '' ? $idTail : '—' }}
                          </td>
                        </tr>
                        <tr>
                          <td style="padding:0;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#64748b;width:88px;vertical-align:top;">
                            Expires
                          </td>
                          <td style="padding:0;font-size:14px;font-weight:700;color:#c2410c;">
                            {{ $expLabel !== '' ? $expLabel : '—' }}
                          </td>
                        </tr>
                      </table>
                      <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:16px 0 0;">
                        <tr>
                          <td align="center" bgcolor="#ea580c" style="border-radius:8px;">
                            <a href="{{ $inmate['pay_url'] }}"
                               style="display:inline-block;background:#ea580c;color:#ffffff;text-decoration:none;padding:14px 22px;border-radius:8px;font-size:15px;font-weight:700;line-height:1.2;min-height:44px;box-sizing:border-box;">
                              Renew now
                            </a>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              @endforeach

              <p style="margin:8px 0 0;font-size:14px;line-height:1.5;color:#475569;">
                Prefer PayPal? Tap Renew now above, or sign in and open the pricing page — or reply to this email and we’ll help.
              </p>
            </td>
          </tr>

          {{-- Footer --}}
          <tr>
            <td style="padding:18px 24px 22px;background:#f8fafc;border-top:1px solid #e2e8f0;">
              <p style="margin:0 0 10px;font-size:12px;line-height:1.45;color:#475569;">
                You’re receiving this because you’re listed as the contact for an InsideScore package.
              </p>
              <p style="margin:0;font-size:12px;line-height:1.45;">
                <a href="{{ $unsubscribeUrl }}" style="color:#0b2545;font-weight:700;text-decoration:underline;">
                  Unsubscribe from InsideScore renewal reminders
                </a>
              </p>
            </td>
          </tr>
        </table>

        <p style="margin:14px 0 0;font-size:11px;line-height:1.4;color:#94a3b8;">
          © {{ date('Y') }} SportsData · InsideScore
        </p>
      </td>
    </tr>
  </table>
</body>
</html>
