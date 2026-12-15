<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;color:#0f172a;font-family:Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f1f5f9;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <!--[if mso]><table role="presentation" width="600" cellspacing="0" cellpadding="0"><tr><td><![endif]-->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border:1px solid #e2e8f0;border-radius:12px;">
                <tr>
                    <td style="padding:22px 24px;border-top:4px solid #2563eb;border-bottom:1px solid #e2e8f0;">
                        <img src="{{ $logoUrl }}" width="112" height="34" alt="FRILO" style="display:block;border:0;font-size:22px;font-weight:bold;color:#0f172a;">
                    </td>
                </tr>
                <tr>
                    <td style="padding:26px 24px;font-size:16px;line-height:1.6;color:#334155;">
                        <h1 style="margin:0 0 18px;font-size:26px;line-height:1.25;color:#0f172a;">{{ $heading }}</h1>
                        <p style="margin:0 0 14px;">{{ $greeting ?: 'Bonjour,' }}</p>
                        @foreach ($introLines as $line)
                            <p style="margin:0 0 14px;">{!! nl2br(e($line)) !!}</p>
                        @endforeach
                        @if ($actionText && $actionUrl)
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:20px 0;">
                                <tr>
                                    <td bgcolor="#2563eb" style="border-radius:8px;mso-padding-alt:12px 18px;">
                                        <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 18px;color:#ffffff;font-size:16px;font-weight:bold;line-height:1.4;text-decoration:none;">{{ $actionText }}</a>
                                    </td>
                                </tr>
                            </table>
                        @endif
                        @foreach ($outroLines as $line)
                            <p style="margin:0 0 14px;">{!! nl2br(e($line)) !!}</p>
                        @endforeach
                        <p style="margin:20px 0 0;">{{ $salutation ?: 'L’équipe FRILO' }}</p>
                    </td>
                </tr>
                @if ($actionText && $actionUrl)
                    <tr>
                        <td style="padding:18px 24px;border-top:1px solid #e2e8f0;font-size:13px;line-height:1.6;color:#475569;">
                            Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur.<br>
                            <a href="{{ $actionUrl }}" style="color:#1d4ed8;overflow-wrap:anywhere;word-break:break-word;">{{ $displayableActionUrl }}</a>
                        </td>
                    </tr>
                @endif
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
</body>
</html>
