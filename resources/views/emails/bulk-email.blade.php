<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportsData Odds</title>
</head>
<body style="margin:0; padding:0; background-color:#0f1220; font-family: Arial, Helvetica, sans-serif; color:#eaeaf0;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f1220; padding:20px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background-color:#161a2b; border-radius:10px; padding:24px; max-width:600px;">

          <!-- Header -->
          <tr>
            <td style="text-align:center; padding-bottom:24px; border-bottom:1px solid #2c3154;">
              <a href="https://sportsdata.com/" target="_blank" style="text-decoration:none;">
                <img src="https://sportsdata.com/img/newsletter-img.png" alt="SportsData Odds" width="80" height="auto" style="display:block; margin:0 auto; max-width:80px; height:auto;" />
              </a>
              <a href="https://sportsdata.com/" target="_blank" style="text-decoration:none; color:#eaeaf0;">
                <p style="margin:12px 0 0 0; font-size:22px; font-weight:700; letter-spacing:0.5px;">SportsData ODDS</p>
              </a>
            </td>
          </tr>

          <!-- Body content (from CKEditor) -->
          <tr>
            <td style="font-size:15px; line-height:1.6; padding-top:24px;">
              {!! $emailBody !!}
            </td>
          </tr>

          <tr><td style="border-top:1px solid #2c3154; padding:20px 0 0 0;"></td></tr>

          <!-- Footer -->
          <tr>
            <td style="text-align:center; padding-top:24px; font-size:12px; color:#9ca3af; line-height:1.6;">
              <p style="margin:0 0 12px 0;">
                This notification was sent to you by SportsData Odds. If you have any questions, please contact the administrator.
              </p>
              <p style="margin:0 0 12px 0;">
                © {{ date('Y') }} SportsData Odds. All rights reserved.
              </p>
              <p style="margin:0; font-size:11px; color:#6b7280;">
                This is an automated email. Please do not reply to this message.
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
