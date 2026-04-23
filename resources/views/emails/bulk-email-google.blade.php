<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Email</title>
</head>
<body style="margin:0;padding:0;background-color:#F5F5F5;-webkit-text-size-adjust:100%;text-size-adjust:100%;">
    {{-- Google-style shell: outer gray, 800px white card; body = module from /email-custom (no top logo strip). --}}
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" width="100%" bgcolor="#F5F5F5" style="margin:0;padding:0;background-color:#F5F5F5;">
        <tbody>
        <tr>
            <td align="center" valign="top" style="padding:0 8px 24px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" width="800" style="max-width:800px;width:100%;">
                    <tbody>
                    <tr>
                        <td align="center" valign="top" bgcolor="#FFFFFF" style="background-color:#FFFFFF;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" width="100%">
                                <tbody>
                                <tr>
                                    <td align="left" valign="top" style="padding:24px 20px 32px;font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:14px;line-height:22px;color:#202124;">
                                        @php
                                            $renderedBody = $emailBody;
                                            $map = $inlineImageMap ?? [];
                                            if (!empty($map) && isset($message)) {
                                                foreach ($map as $placeholder => $path) {
                                                    if (!is_string($placeholder) || !is_string($path) || !is_file($path)) {
                                                        continue;
                                                    }
                                                    $renderedBody = str_replace($placeholder, $message->embed($path), $renderedBody);
                                                }
                                            }
                                        @endphp
                                        {!! $renderedBody !!}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>
</body>
</html>
