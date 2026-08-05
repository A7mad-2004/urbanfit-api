<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة الطلب #{{ $order->id }}</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            color: #1f2937;
            font-size: 13px;
            direction: rtl;
            text-align: right;
        }

        table {
            direction: rtl;
        }

        .ltr {
            direction: ltr;
            unicode-bidi: embed;
            display: inline-block;
        }

        .invoice-header {
            width: 100%;
            border-bottom: 2px solid #1f2937;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .invoice-header td {
            vertical-align: top;
            width: 50%;
        }

        .invoice-brand {
            font-size: 20px;
            font-weight: bold;
        }

        .invoice-brand span {
            color: #667eea;
        }

        .invoice-meta {
            text-align: left;
        }

        .invoice-meta h2 {
            font-size: 15px;
            margin: 0 0 6px;
        }

        .invoice-meta p {
            font-size: 11px;
            color: #4b5563;
            margin: 2px 0;
        }

        .invoice-info {
            width: 100%;
            margin-bottom: 24px;
        }

        .invoice-info td {
            vertical-align: top;
            width: 50%;
        }

        .invoice-info h3 {
            font-size: 13px;
            font-weight: bold;
            margin: 0 0 8px;
            color: #667eea;
        }

        .invoice-info p {
            font-size: 11px;
            margin: 3px 0;
        }

        .invoice-info p span {
            color: #6b7280;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .invoice-table th,
        .invoice-table td {
            text-align: right;
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }

        .invoice-table th {
            background: #f3f4f6;
            font-weight: bold;
        }

        .invoice-totals {
            width: 260px;
            margin-inline-start: auto;
        }

        .invoice-totals-row {
            width: 100%;
            font-size: 11px;
            color: #4b5563;
            padding: 4px 0;
        }

        .invoice-totals-row td {
            padding: 4px 0;
        }

        .invoice-totals-row td:last-child {
            text-align: left;
        }

        .invoice-totals-row.total {
            font-size: 13px;
            font-weight: bold;
            color: #1f2937;
            border-top: 1px solid #1f2937;
            padding-top: 8px;
            margin-top: 4px;
        }

        .invoice-footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            border-top: 1px dashed #d1d5db;
            padding-top: 16px;
        }
    </style>
</head>
<body>

    <table class="invoice-header">
        <tr>
            <td class="invoice-brand">Urban<span>Fit</span></td>
            <td class="invoice-meta">
                <h2>فاتورة الطلب <span class="ltr">#{{ $order->id }}</span></h2>
                <p>تاريخ الطلب: <span class="ltr">{{ $order->created_at->format('Y-m-d H:i') }}</span></p>
                <p>حالة الطلب: {{ $order->status }}</p>
            </td>
        </tr>
    </table>

    <table class="invoice-info">
        <tr>
            <td>
                <h3>بيانات العميل</h3><br>
                <p><span>الاسم:</span> {{ $order->user->name }}</p><br>
                <p><span>البريد الإلكتروني:</span> <span class="ltr">{{ $order->user->email }}</span></p><br>
                <p><span>الهاتف:</span> @if($order->user->phone)<span class="ltr">{{ $order->user->phone }}</span>@else غير متوفر @endif</p><br>
                <p><span>عنوان الشحن:</span> {{ $order->address ?? 'غير محدد' }}</p><br>
            </td>
            <td>
                <h3>بيانات الدفع</h3> <br>
                <p><span>طريقة الدفع:</span> {{ $order->payment_method }}</p><br>
                <p><span>رقم الطلب:</span> <span class="ltr">#{{ $order->id }}</span></p><br>
            </td>
        </tr>
    </table>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>المنتج</th>
                <th>المقاس</th>
                <th>الكمية</th>
                <th>سعر الوحدة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'منتج محذوف' }}</td>
                <td>{{ $item->size ?? '-' }}</td>
                <td>{{ $item->quantity }}</td>
                <td><span class="ltr">{{ number_format($item->product->price ?? 0) }}</span> شيكل</td>
                <td><span class="ltr">{{ number_format(($item->product->price ?? 0) * $item->quantity) }}</span> شيكل</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">لا توجد منتجات في هذا الطلب</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="invoice-totals">
        @if($order->coupon)
        <div class="invoice-totals-row">
            <span>كوبون الخصم <span class="ltr">({{ $order->coupon->discount_amount }}%)</span></span>
            <br>
            <br>
            <strong>- <span class="ltr">{{ number_format($discount) }}</span> شيكل</strong>
        </div>
        @endif
        <div class="invoice-totals-row total">
            <span>الإجمالي النهائي</span>
            <strong><span class="ltr">{{ number_format($order->total_amount) }}</span> شيكل</strong>
        </div>
    </div>

    <div class="invoice-footer">
        <p>شكراً لتسوقكم من <span class="ltr">UrbanFit</span></p>
    </div>

</body>
</html>
