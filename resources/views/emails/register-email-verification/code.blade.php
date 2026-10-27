<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Your SportsData verification code</title>
    <!--[if mso]>
    <style type="text/css">
        table, td, div, p, a, span { font-family: Arial, Helvetica, sans-serif !important; }
    </style>
    <![endif]-->
</head>
<body style="margin:0;padding:0;background-color:#f3f4f8;font-family:Arial,Helvetica,sans-serif;color:#1f2430;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;mso-hide:all;">
        Your SportsData verification code is {{ $code }}. It expires in 10 minutes.
    </div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f4f8;margin:0;padding:0;width:100%;">
        <tr>
            <td align="center" style="padding:28px 12px 36px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:560px;width:100%;">
                    <tr>
                        <td align="center" style="padding:0 0 16px;">
                            <a href="https://sportsdata.com/" target="_blank" style="text-decoration:none;">
                                <img src="https://sportsdata.com/img/newsletter-img.png" alt="SportsData Odds" width="64" height="64" style="display:block;border:0;width:64px;height:64px;max-width:64px;">
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#ffffff;border:1px solid #e4e7ef;border-radius:16px;overflow:hidden;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" bgcolor="#5b4fd6" style="background-color:#5b4fd6;background-image:linear-gradient(135deg,#667eea 0%,#5b4fd6 48%,#764ba2 100%);padding:28px 24px 24px;">
                                        <p style="margin:0 0 6px;font-size:12px;letter-spacing:1.6px;text-transform:uppercase;font-weight:700;color:#d9d6ff;">Account verification</p>
                                        <h1 style="margin:0;font-size:24px;line-height:1.3;font-weight:700;color:#ffffff;">Confirm your email</h1>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:28px 28px 8px;font-size:16px;line-height:1.6;color:#3a4150;">
                                        Use this one-time code to continue creating your SportsData Odds account.
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:18px 24px 8px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="background-color:#f6f5ff;border:1px solid #d9d6f5;border-radius:12px;">
                                            <tr>
                                                <td align="center" style="padding:18px 28px;">
                                                    <p style="margin:0 0 8px;font-size:12px;letter-spacing:1px;text-transform:uppercase;font-weight:700;color:#6b63b8;">Verification code</p>
                                                    <p style="margin:0;font-size:34px;line-height:1.2;font-weight:700;letter-spacing:8px;color:#3d2a86;font-family:Arial,Helvetica,sans-serif;">{{ $code }}</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:8px 28px 22px;">
                                        <p style="margin:0;font-size:13px;line-height:1.5;color:#6b7280;">This code expires in <strong style="color:#3d2a86;">10 minutes</strong>.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:0 28px 28px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" bgcolor="#5b4fd6" style="background-color:#5b4fd6;border-radius:10px;">
                                                    <a href="{{ $registerUrl ?? 'https://sportsdata.com/register' }}" target="_blank" style="display:inline-block;padding:14px 28px;min-height:20px;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;letter-spacing:0.2px;">
                                                        Continue registration
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:22px 16px 0;font-size:12px;line-height:1.7;color:#6b7280;">
                            <p style="margin:0 0 8px;">If you did not ask to create an account, you can ignore this email.</p>
                            <p style="margin:0 0 8px;">© {{ date('Y') }} SportsData Odds. All rights reserved.</p>
                            <p style="margin:0;font-size:11px;color:#9aa1ad;">This is an automated message. Please do not reply.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
