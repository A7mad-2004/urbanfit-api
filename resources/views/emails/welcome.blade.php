<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>أهلاً فيك بعيلة UrbanFit</title>
</head>
<body style="margin:0;padding:0;background-color:#f2f0fa;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f2f0fa;padding:28px 0;">
        <tr>
            <td align="center">

                <table role="presentation" class="email-root" width="600" cellpadding="0" cellspacing="0" border="0" dir="rtl" style="width:600px;max-width:92%;background-color:#ffffff;border-radius:16px;overflow:hidden;font-family:'Segoe UI',Tahoma,Arial,sans-serif;">

                    <!-- شريط علوي -->
                    <tr>
                        <td style="height:6px;line-height:6px;font-size:0;background-color:#667eea;background-image:linear-gradient(90deg,#667eea,#764ba2);">&nbsp;</td>
                    </tr>

                    <!-- الشعار -->
                    <tr>
                        <td style="padding:32px 36px 12px;text-align:right;">
                            <span style="font-size:22px;font-weight:800;color:#1f2937;">Urban<span style="color:#6c56d8;">Fit</span></span>
                            <span style="font-size:20px;margin-inline-start:6px;">👟</span>
                        </td>
                    </tr>

                    <!-- الترحيب -->
                    <tr>
                        <td style="padding:8px 36px 0;text-align:right;">
                            <div style="font-size:22px;line-height:1.4;font-weight:700;color:#1f2937;">أهلاً فيك، {{ $name }} 👋</div>
                            <p style="margin:10px 0 0;font-size:14.5px;line-height:1.9;color:#5b5f6d;">
                                حسابك على UrbanFit صار جاهز. من هلق فيك تتصفح أحدث صيحات الأحذية، تتابع طلباتك أول بأول، وتستخدم كوبونات الخصم مباشرة من حسابك.
                            </p>
                        </td>
                    </tr>

                    <!-- زر الدعوة للعمل -->
                    <tr>
                        <td style="padding:26px 36px 8px;text-align:right;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="border-radius:12px;background-color:#6c56d8;background-image:linear-gradient(135deg,#667eea,#764ba2);">
                                        <a href="{{ $shopUrl }}" style="display:inline-block;padding:14px 34px;font-size:14.5px;font-weight:700;color:#ffffff;text-decoration:none;">
                                            تصفّح المجموعة الآن
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- المميزات الثلاثة -->
                    <tr>
                        <td style="padding:30px 36px 6px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="33.33%" style="text-align:center;padding:0 6px;vertical-align:top;">
                                        <div style="font-size:22px;">📦</div>
                                        <div style="margin-top:8px;font-size:13px;font-weight:700;color:#1f2937;">توصيل سريع</div>
                                        <div style="margin-top:3px;font-size:12px;color:#8a8fa0;line-height:1.6;">لعنوانك خلال أيام قليلة</div>
                                    </td>
                                    <td width="33.33%" style="text-align:center;padding:0 6px;vertical-align:top;">
                                        <div style="font-size:22px;">🔄</div>
                                        <div style="margin-top:8px;font-size:13px;font-weight:700;color:#1f2937;">إرجاع سهل</div>
                                        <div style="margin-top:3px;font-size:12px;color:#8a8fa0;line-height:1.6;">غيّر المقاس بكل بساطة</div>
                                    </td>
                                    <td width="33.33%" style="text-align:center;padding:0 6px;vertical-align:top;">
                                        <div style="font-size:22px;">🎟️</div>
                                        <div style="margin-top:8px;font-size:13px;font-weight:700;color:#1f2937;">كوبونات حصرية</div>
                                        <div style="margin-top:3px;font-size:12px;color:#8a8fa0;line-height:1.6;">خصومات لأعضاء UrbanFit بس</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- كوبون الترحيب (شكل تذكرة) -->
                    @if($couponCode)
                    <tr>
                        <td style="padding:26px 36px 6px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1.5px dashed #c9bff0;border-radius:14px;background-color:#f6f4fd;">
                                <tr>
                                    <td style="padding:18px 20px;text-align:center;">
                                        <div style="font-size:11px;letter-spacing:0.08em;color:#8a6fe0;font-weight:700;text-transform:uppercase;">هديتك الأولى</div>
                                        <div style="margin-top:6px;font-size:22px;font-weight:800;color:#3f2f7a;letter-spacing:0.04em;">{{ $couponCode }}</div>
                                        <div style="margin-top:6px;font-size:12.5px;color:#6b5f99;">خصم على أول طلب — استخدمه من صفحة السلة</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <!-- فاصل -->
                    <tr>
                        <td style="padding:30px 36px 0;">
                            <div style="border-top:1px solid #eceaf6;"></div>
                        </td>
                    </tr>

                    <!-- الفوتر -->
                    <tr>
                        <td style="padding:18px 36px 32px;text-align:center;">
                            <p style="margin:0;font-size:11.5px;color:#a3a1b3;line-height:1.8;">
                                وصلك هذا الإيميل لأنك سجّلت حساب جديد على UrbanFit.<br>
                                <a href="{{ $helpUrl ?? '#' }}" style="color:#8a6fe0;text-decoration:none;">مركز المساعدة</a>
                                &nbsp;·&nbsp;
                                <a href="{{ $unsubscribeUrl ?? '#' }}" style="color:#a3a1b3;text-decoration:none;">إلغاء الاشتراك</a>
                            </p>
                            <p style="margin:10px 0 0;font-size:11px;color:#c3c1d1;">© {{ date('Y') }} UrbanFit. جميع الحقوق محفوظة.</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
