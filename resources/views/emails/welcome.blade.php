@extends('emails.layout')

@php
    // الأيقونات PNG بتنضمّن جوّا الإيميل نفسه (cid) عشان تظهر بكل برامج الإيميل حتى بدون إنترنت للسيرفر
    $icon = fn (string $name) => $message->embed(public_path("email/icons/{$name}.png"));
@endphp

@section('title', 'أهلاً فيك بعيلة UrbanFit')
@section('preheader', 'حسابك صار جاهز — وهديتك الأولى مستنياك بالإيميل.')

@section('content')
    {{-- الترحيب --}}
    <tr>
        <td align="right" style="padding:14px 36px 0; text-align:right;">
            <h1 style="margin:0; font-size:22px; line-height:1.5; font-weight:800; color:#2D2A26;">أهلاً فيك، {{ $name }}</h1>
            <p style="margin:10px 0 0; font-size:14.5px; line-height:1.9; color:#6B655C;">
                حسابك على UrbanFit صار جاهز. من هلق فيك تتصفح أحدث التشكيلات، تضيف اللي بيعجبك للسلة، وتتابع طلباتك أول بأول من حسابك.
            </p>
        </td>
    </tr>

    {{-- الزر --}}
    <tr>
        <td align="right" style="padding:24px 36px 4px; text-align:right;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td bgcolor="#2D2A26" style="border-radius:12px; background-color:#2D2A26;">
                        <a href="{{ $shopUrl }}" style="display:inline-block; padding:14px 34px; font-size:14.5px; font-weight:700; color:#F5EFE6; text-decoration:none; border-radius:12px;">تصفّح المتجر الآن</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- المزايا --}}
    <tr>
        <td style="padding:32px 24px 4px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    @foreach ([
                        ['truck',    'توصيل لباب البيت',   'لعنوانك اللي بتحدده بالطلب'],
                        ['banknote', 'الدفع عند الاستلام', 'ادفع لما يوصلك طلبك'],
                        ['ticket',   'كوبونات حصرية',      'خصومات لأعضاء UrbanFit بس'],
                    ] as [$iconName, $title, $desc])
                        <td width="33%" align="center" valign="top" style="width:33%; padding:0 8px; text-align:center; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                                <tr>
                                    <td width="56" height="56" align="center" valign="middle" bgcolor="#F5EFE6" style="width:56px; height:56px; border-radius:28px; background-color:#F5EFE6;">
                                        <img src="{{ $icon($iconName) }}" width="26" height="26" alt="" style="display:block; width:26px; height:26px; border:0;">
                                    </td>
                                </tr>
                            </table>
                            <div style="margin-top:10px; font-size:13px; font-weight:700; color:#2D2A26;">{{ $title }}</div>
                            <div style="margin-top:3px; font-size:12px; line-height:1.6; color:#A8A099;">{{ $desc }}</div>
                        </td>
                    @endforeach
                </tr>
            </table>
        </td>
    </tr>

    {{-- كوبون الترحيب --}}
    @if ($couponCode)
        <tr>
            <td style="padding:28px 36px 0;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#FAF7F2"
                       style="background-color:#FAF7F2; border:1.5px dashed #D97757; border-radius:14px;">
                    <tr>
                        <td align="center" style="padding:20px; text-align:center;">
                            <div style="font-size:12px; font-weight:700; color:#D97757;">هديتك الأولى</div>
                            <div style="margin-top:6px; font-size:24px; font-weight:800; letter-spacing:2px; color:#2D2A26; direction:ltr;">{{ $couponCode }}</div>
                            <div style="margin-top:6px; font-size:12.5px; color:#6B655C;">خصم على أول طلب — اكتب الكود بصفحة السلة</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    @endif
@endsection

@section('footer_note')
    وصلك هذا الإيميل لأنك سجّلت حساب جديد على UrbanFit.
@endsection
