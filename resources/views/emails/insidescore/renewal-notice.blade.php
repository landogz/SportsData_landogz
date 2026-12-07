<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>InsideScore renewal</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f4f4f4;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" style="max-width:560px;background:#ffffff;border-radius:8px;overflow:hidden;">
          <tr>
            <td style="background:#0b2545;color:#fff;padding:20px 24px;font-size:20px;font-weight:700;">
              SportsData · InsideScore
            </td>
          </tr>
          <tr>
            <td style="padding:24px;">
              <p style="margin:0 0 12px;font-size:16px;line-height:1.5;">
                A friendly reminder: an InsideScore package is coming up for renewal.
                You can renew online anytime — no auto-charge.
              </p>
              @foreach($inmates as $inmate)
                <div style="border:1px solid #e5e7eb;border-radius:8px;padding:14px 16px;margin:0 0 12px;">
                  <p style="margin:0 0 6px;font-weight:700;">{{ $inmate['name'] }}</p>
                  <p style="margin:0 0 6px;font-size:14px;color:#555;">Inmate ID ending · {{ substr($inmate['inmate_id'], -4) }}</p>
                  <p style="margin:0 0 14px;font-size:14px;">Expires {{ $inmate['sub_exp_date'] }}</p>
                  <a href="{{ $inmate['pay_url'] }}" style="display:inline-block;background:#e85d04;color:#fff;text-decoration:none;padding:12px 18px;border-radius:6px;font-weight:700;min-height:44px;line-height:20px;">
                    Renew now
                  </a>
                </div>
              @endforeach
              <p style="margin:18px 0 0;font-size:13px;color:#666;line-height:1.45;">
                Prefer Cash App or Zelle? Visit the pricing page after you sign in, or reply to this email.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 24px 24px;font-size:12px;color:#888;">
              <a href="{{ $unsubscribeUrl }}" style="color:#888;">Unsubscribe from InsideScore renewal reminders</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
