{{-- Shared wrapper for all transactional / newsletter emails --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
</head>
<body style="margin:0;padding:0;background:#f4f4f5;-webkit-font-smoothing:antialiased;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:28px 14px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.07);border:1px solid #e4e4e7;">
                <tr>
                    <td style="background:linear-gradient(135deg,#facc15 0%,#eab308 50%,#ca8a04 100%);padding:22px 24px;text-align:center;">
                        <span style="display:block;font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;font-size:21px;font-weight:800;color:#000000;letter-spacing:0.02em;">Hand of Goodness</span>
                        <span style="display:block;font-family:system-ui,sans-serif;font-size:13px;color:rgba(0,0,0,0.72);margin-top:6px;">يد الخير · Gaza relief</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 26px 8px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;font-size:16px;line-height:1.65;color:#18181b;">
                        {!! $bodyHtml !!}
                    </td>
                </tr>
                <tr>
                    <td style="padding:8px 26px 28px;font-family:system-ui,sans-serif;font-size:12px;line-height:1.5;color:#71717a;text-align:center;border-top:1px solid #f4f4f5;">
                        <p style="margin:16px 0 6px;">Hand of Goodness · <a href="https://handgoodness.org" style="color:#ca8a04;">handgoodness.org</a></p>
                        <p style="margin:0;font-size:11px;">You receive this email because you subscribed to our newsletter or made a donation.</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
