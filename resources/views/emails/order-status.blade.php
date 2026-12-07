@extends('emails.layout')

@php
    // الأيقونات PNG بتنضمّن جوّا الإيميل نفسه (cid)، كلها بنفس الستايل ولون الهوية #D97757
    $icon = fn (string $name) => $message->embed(public_path("email/icons/{$name}.png"));
    $money = fn ($amount) => number_format((float) $amount, 2) . ' شيكل';

    // مراحل الطلب بالترتيب (نفس أسماء الفرونت). الملغي ما إله شريط تتبّع.
    $steps = ['تم الطلب', 'قيد المراجعة', 'مقبول'];
    $reached = ['قيد_المراجعة' => 1, 'مقبول' => 2][$statusKey] ?? null;
@endphp

@section('title', $status['title'])
@section('preheader', "طلبك رقم #{$order->id} صار: {$status['label']}")

@section('content')
    {{-- أيقونة الحالة والعنوان --}}
    <tr>
        <td align="right" style="padding:18px 36px 0; text-align:right;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td width="64" height="64" align="center" valign="middle" bgcolor="#F5EFE6" style="width:64px; height:64px; border-radius:32px; background-color:#F5EFE6;">
                        <img src="{{ $icon($status['icon']) }}" width="32" height="32" alt="" style="display:block; width:32px; height:32px; border:0;">
                    </td>
                </tr>
            </table>
            <h1 style="margin:18px 0 0; font-size:22px; line-height:1.5; font-weight:800; color:#2D2A26;">{{ $status['title'] }}</h1>
            <p style="margin:8px 0 0; font-size:14.5px; line-height:1.9; color:#6B655C;">
                أهلاً {{ $name }}، حالة طلبك رقم <strong style="color:#2D2A26;">#{{ $order->id }}</strong> صارت
                <strong style="color:#D97757;">{{ $status['label'] }}</strong>.
                {{ $status['message'] }}
            </p>
        </td>
    </tr>

    {{-- شريط تتبّع الطلب --}}
    @if ($reached !== null)
        <tr>
            <td style="padding:26px 24px 0;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" dir="rtl">
                    <tr>
                        @foreach ($steps as $i => $step)
                            @php
                                $done      = $i <= $reached;
                                // نص الخط اليمين بيوصل للمرحلة اللي قبل، والشمال للمرحلة اللي بعد (الاتجاه RTL)
                                $rightLine = $i === 0 ? 'transparent' : ($i <= $reached ? '#D97757' : '#E8DCC8');
                                $leftLine  = $i === count($steps) - 1 ? 'transparent' : ($i + 1 <= $reached ? '#D97757' : '#E8DCC8');
                            @endphp
                            <td width="33%" align="center" valign="top" style="width:33%; text-align:center; vertical-align:top;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" dir="rtl">
                                    <tr>
                                        <td width="50%" valign="middle" style="width:50%; font-size:0; line-height:0;">
                                            <div style="height:2px; background-color:{{ $rightLine }};"></div>
                                        </td>
                                        <td width="16" valign="middle" style="width:16px;">
                                            <div style="width:12px; height:12px; border-radius:8px; background-color:{{ $done ? '#D97757' : '#ffffff' }}; border:2px solid {{ $done ? '#D97757' : '#E8DCC8' }};"></div>
                                        </td>
                                        <td width="50%" valign="middle" style="width:50%; font-size:0; line-height:0;">
                                            <div style="height:2px; background-color:{{ $leftLine }};"></div>
                                        </td>
                                    </tr>
                                </table>
                                <div style="margin-top:8px; font-size:12.5px; font-weight:{{ $i === $reached ? '700' : '500' }}; color:{{ $i === $reached ? '#2D2A26' : ($done ? '#6B655C' : '#A8A099') }};">{{ $step }}</div>
                            </td>
                        @endforeach
                    </tr>
                </table>
            </td>
        </tr>
    @endif

    {{-- ملخص الطلب --}}
    <tr>
        <td style="padding:28px 36px 0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                   style="border:1px solid #E8DCC8; border-radius:14px; border-collapse:separate; overflow:hidden;">

                {{-- رأس الملخص --}}
                <tr>
                    <td bgcolor="#FAF7F2" style="padding:14px 18px; background-color:#FAF7F2; border-bottom:1px solid #E8DCC8;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td width="26" valign="middle" style="width:26px;">
                                    <img src="{{ $icon('package') }}" width="20" height="20" alt="" style="display:block; width:20px; height:20px; border:0;">
                                </td>
                                <td align="right" valign="middle" style="text-align:right; font-size:14px; font-weight:700; color:#2D2A26;">ملخص الطلب #{{ $order->id }}</td>
                                <td align="left" valign="middle" style="text-align:left; font-size:12.5px; color:#A8A099;">{{ $order->created_at?->format('Y/m/d') }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- المنتجات --}}
                @foreach ($items as $item)
                    <tr>
                        <td style="padding:14px 18px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="right" valign="top" style="text-align:right;">
                                        <div style="font-size:14px; font-weight:600; color:#2D2A26;">{{ $item['name'] }}</div>
                                        <div style="margin-top:3px; font-size:12px; color:#A8A099;">
                                            @if ($item['size']) المقاس: {{ $item['size'] }} &nbsp;·&nbsp; @endif
                                            الكمية: {{ $item['quantity'] }}
                                        </div>
                                    </td>
                                    <td align="left" valign="top" style="text-align:left; white-space:nowrap; font-size:14px; font-weight:600; color:#2D2A26;">{{ $money($item['total']) }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                @endforeach

                {{-- المجاميع --}}
                <tr>
                    <td style="padding:16px 18px 16px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px dashed #E8DCC8;">
                            <tr>
                                <td align="right" style="padding-top:12px; text-align:right; font-size:13px; color:#6B655C;">المجموع</td>
                                <td align="left" style="padding-top:12px; text-align:left; font-size:13px; color:#6B655C;">{{ $money($subtotal) }}</td>
                            </tr>
                            @if ($discount > 0)
                                <tr>
                                    <td align="right" style="padding-top:6px; text-align:right; font-size:13px; color:#6B655C;">
                                        الخصم @if ($couponCode)<span style="color:#D97757;">· كوبون {{ $couponCode }}</span>@endif
                                    </td>
                                    <td align="left" style="padding-top:6px; text-align:left; font-size:13px; color:#D97757;">{{ $money($discount) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td align="right" style="padding-top:10px; text-align:right; font-size:15px; font-weight:800; color:#2D2A26;">الإجمالي</td>
                                <td align="left" style="padding-top:10px; text-align:left; font-size:15px; font-weight:800; color:#2D2A26;">{{ $money($total) }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- العنوان وطريقة الدفع --}}
    <tr>
        <td style="padding:20px 36px 0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @foreach ([
                    ['map-pin',  'عنوان التوصيل', $order->address],
                    ['banknote', 'طريقة الدفع',   $order->payment_method],
                ] as [$iconName, $label, $value])
                    @if ($value)
                        <tr>
                            <td width="30" valign="top" style="width:30px; padding:6px 0;">
                                <img src="{{ $icon($iconName) }}" width="20" height="20" alt="" style="display:block; width:20px; height:20px; border:0;">
                            </td>
                            <td align="right" valign="top" style="padding:6px 0; text-align:right;">
                                <div style="font-size:12px; color:#A8A099;">{{ $label }}</div>
                                <div style="margin-top:2px; font-size:13.5px; line-height:1.7; color:#2D2A26;">{{ $value }}</div>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </table>
        </td>
    </tr>

    {{-- الزر --}}
    <tr>
        <td align="right" style="padding:24px 36px 0; text-align:right;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td bgcolor="#2D2A26" style="border-radius:12px; background-color:#2D2A26;">
                        <a href="{{ $orderUrl }}" style="display:inline-block; padding:14px 34px; font-size:14.5px; font-weight:700; color:#F5EFE6; text-decoration:none; border-radius:12px;">عرض تفاصيل الطلب</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
@endsection

@section('footer_note')
    وصلك هذا الإيميل لأنه في تحديث على طلب من حسابك على UrbanFit.
@endsection
