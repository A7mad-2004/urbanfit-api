
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>@yield('title', 'UrbanFit')</title>
</head>
<body style="margin:0; padding:0; background-color:#F5EFE6; -webkit-text-size-adjust:100%;">

    {{-- نص المعاينة اللي بيطلع جنب العنوان بصندوق الوارد --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:#F5EFE6;">@yield('preheader')</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#F5EFE6" style="background-color:#F5EFE6;">
        <tr>
            <td align="center" style="padding:32px 12px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" dir="rtl"
                       style="width:600px; max-width:100%; background-color:#ffffff; border:1px solid #E8DCC8; border-radius:16px; overflow:hidden; font-family:'Inter','Segoe UI',Tahoma,Arial,sans-serif; color:#2D2A26;">

                    {{-- شريط الهوية --}}
                    <tr>
                        <td height="6" bgcolor="#D97757" style="height:6px; line-height:6px; font-size:0; background-color:#D97757; background-image:linear-gradient(135deg,#D97757,#B85C3F);">&nbsp;</td>
                    </tr>

                    {{-- الشعار --}}
                    <tr>
                        <td align="right" style="padding:28px 36px 4px; text-align:right;">
                            <a href="{{ $frontendUrl }}/User/landing" style="text-decoration:none; font-size:24px; font-weight:800; color:#2D2A26; letter-spacing:-0.3px;">Urban<span style="color:#D97757;">Fit</span></a>
                        </td>
                    </tr>

                    @yield('content')

                    {{-- فاصل --}}
                    <tr>
                        <td style="padding:32px 36px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr><td height="1" style="height:1px; line-height:1px; font-size:0; background-color:#E8DCC8;">&nbsp;</td></tr>
                            </table>
                        </td>
                    </tr>

                    {{-- الفوتر --}}
                    <tr>
                        <td align="center" style="padding:20px 36px 28px; text-align:center;">
                            <p style="margin:0; font-size:12px; line-height:1.9; color:#A8A099;">@yield('footer_note')</p>
                            <p style="margin:8px 0 0; font-size:11.5px; color:#A8A099;">© {{ date('Y') }} UrbanFit. جميع الحقوق محفوظة.</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
