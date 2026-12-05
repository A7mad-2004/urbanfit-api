<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أهلاً فيك بعيلة UrbanFit</title>
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    
    <link rel="stylesheet" href="emailwelcom.css">
</head>
<body>

    <table role="presentation" class="email-container" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center">

                <table role="presentation" class="email-root" cellpadding="0" cellspacing="0" border="0" dir="rtl">
                    
                   
                    <tr>
                        <td class="top-bar">&nbsp;</td>
                    </tr>

                    
                    <tr>
                        <td class="logo-area">
                            <span class="logo-text">Urban<span>Fit</span></span>
                        </td>
                    </tr>

                  
                    <tr>
                        <td class="welcome-area">
                            <div class="welcome-title">أهلاً فيك، {{ $name }}</div>
                            <p class="welcome-text">
                                حسابك على UrbanFit صار جاهز. من هلق فيك تتصفح أحدث صيحات الأحذية، تتابع طلباتك أول بأول، وتستخدم كوبونات الخصم مباشرة من حسابك.
                            </p>
                        </td>
                    </tr>

                   
                    <tr>
                        <td class="btn-area">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="btn-primary">
                                        <a href="{{ $shopUrl }}">تصفّح المجموعة الآن</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    
                    <tr>
                        <td class="features-area">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="feature-col">
                                        <i class="fas fa-box feature-icon"></i>
                                        <div class="feature-title">توصيل سريع</div>
                                        <div class="feature-desc">لعنوانك خلال أيام قليلة</div>
                                    </td>
                                    <td class="feature-col">
                                        <i class="fas fa-undo feature-icon"></i>
                                        <div class="feature-title">إرجاع سهل</div>
                                        <div class="feature-desc">غيّر المقاس بكل بساطة</div>
                                    </td>
                                    <td class="feature-col">
                                        <i class="fas fa-ticket-alt feature-icon"></i>
                                        <div class="feature-title">كوبونات حصرية</div>
                                        <div class="feature-desc">خصومات لأعضاء UrbanFit بس</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                   
                    @if($couponCode)
                    <tr>
                        <td class="coupon-area">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="coupon-box">
                                <tr>
                                    <td class="coupon-content">
                                        <div class="coupon-label">هديتك الأولى</div>
                                        <div class="coupon-code">{{ $couponCode }}</div>
                                        <div class="coupon-desc">خصم على أول طلب — استخدمه من صفحة السلة</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    <!-- الفاصل -->
                    <tr>
                        <td class="divider">
                            <div class="divider-line"></div>
                        </td>
                    </tr>

                    <!-- الفوتر -->
                    <tr>
                        <td class="footer-area">
                            <p class="footer-text">
                                وصلك هذا الإيميل لأنك سجّلت حساب جديد على UrbanFit.<br>
                                <a href="{{ $helpUrl ?? '#' }}" class="footer-link">مركز المساعدة</a>
                                &nbsp;·&nbsp;
                                <a href="{{ $unsubscribeUrl ?? '#' }}" class="footer-link-muted">إلغاء الاشتراك</a>
                            </p>
                            <p class="copyright">© {{ date('Y') }} UrbanFit. جميع الحقوق محفوظة.</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>