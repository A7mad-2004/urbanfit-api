@extends('admin.layout.layout')

@section('title', 'تفاصيل الطلب #' . $order->id . ' - UrbanFit')
@section('page-title', 'تفاصيل الطلب')

@section('content')

<div class="order-show-topbar">
    <a href="{{ route('admin.dashboard') }}" class="back-link">
        <i class="fas fa-arrow-right"></i> رجوع للوحة التحكم
    </a>

    @if($order->status === 'مقبول')
    <a href="{{ route('AdminOrders.invoice', $order->id) }}" target="_blank" class="btn-print">
        <i class="fas fa-print"></i> طباعة الطلب
    </a>
    @endif
</div>

@if (session()->has('success'))
<div class="alert alert-success">
    <i class="fas fa-circle-check"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if (session()->has('error'))
<div class="alert alert-error">
    <i class="fas fa-circle-exclamation"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<div class="order-show-grid" data-aos="fade-up">

    <div class="order-info-cards">
        <div class="form-container info-card">
            <h3 class="info-card-title"><i class="fas fa-receipt"></i> ملخص الطلب</h3>
            <ul class="info-list">
                <li><span>رقم الطلب</span><strong>#{{ $order->id }}</strong></li>
                <li><span>الحالة</span> <span class="status {{ $order->status }}">{{ $order->status }}</span></li>
                <li><span>طريقة الدفع</span><strong>{{ $order->payment_method }}</strong></li>
                <li><span>تاريخ الطلب</span><strong>{{ $order->created_at->format('Y-m-d H:i') }}</strong></li>
            </ul>

            @if($order->status === 'قيد_المراجعة')
            <div class="order-actions">
                <form action="{{ route('AdminOrders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من قبول هذا الطلب؟');">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="مقبول">
                    <button type="submit" class="btn-accept">
                        <i class="fas fa-check"></i> قبول الطلب
                    </button>
                </form>
                <form action="{{ route('AdminOrders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من رفض هذا الطلب؟');">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="مرفوض">
                    <button type="submit" class="btn-reject">
                        <i class="fas fa-xmark"></i> رفض الطلب
                    </button>
                </form>
            </div>
            @endif
        </div>

        <div class="form-container info-card">
            <h3 class="info-card-title"><i class="fas fa-user"></i> بيانات العميل</h3>
            <ul class="info-list">
                <li><span>الاسم</span><strong>{{ $order->user->name }}</strong></li>
                <li><span>البريد الإلكتروني</span><strong>{{ $order->user->email }}</strong></li>
                <li><span>الهاتف</span><strong>{{ $order->user->phone ?? 'غير متوفر' }}</strong></li>
                <li><span>عنوان الشحن</span><strong>{{ $order->address ?? 'غير محدد' }}</strong></li> 
            </ul>
        </div>
    </div>

    <div class="form-container">
        <h3 class="info-card-title"><i class="fas fa-box"></i> منتجات الطلب</h3>

        <div class="table-wrapper">
            <table>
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
                        <td>
                            <div class="order-item-product">
                                @if($item->product && $item->product->image_path)
                                    <img src="{{ asset('storage/' . $item->product->image_path) }}" alt="{{ $item->product->name }}">
                                @else
                                    <div class="order-item-noimage"><i class="fas fa-image"></i></div>
                                @endif
                                <span>{{ $item->product->name ?? 'منتج محذوف' }}</span>
                            </div>
                        </td>
                        <td>{{ $item->size ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->product->price ?? 0 ) }} شيكل</td>
                        <td>{{ number_format(($item->product->price ?? 0) * $item->quantity ) }} شيكل</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="table-empty">لا توجد منتجات في هذا الطلب</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="order-totals">
            @if($order->coupon)
            <div class="order-totals-row">
                <span>كوبون الخصم ({{ $order->coupon->discount_amount }})%</span>
                <strong>- {{ number_format($discount, ) }} شيكل</strong>
            </div>
            @endif
            <div class="order-totals-row total">
                <span>الإجمالي النهائي</span>
                <strong>{{ number_format($order->total_amount, ) }} شيكل</strong>
            </div>
        </div>
    </div>
</div>

<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #6b7280;
        font-size: 0.9rem;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .back-link:hover {
        color: #667eea;
    }

    .back-link i {
        transform: scaleX(-1);
    }

    .order-show-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .order-info-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .info-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 18px;
    }

    .info-card-title i {
        color: #667eea;
    }

    .info-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .info-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
        color: #6b7280;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f1f6;
    }

    .info-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-list strong {
        color: #1f2937;
        font-weight: 600;
    }

    .order-item-product {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .order-item-product img,
    .order-item-noimage {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #e7e9f2;
        flex-shrink: 0;
    }

    .order-item-noimage {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f7f8fc;
        color: #d1d5db;
    }

    .order-totals {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #e7e9f2;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 320px;
        margin-inline-start: auto;
    }

    .order-totals-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .order-totals-row.total {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1f2937;
        padding-top: 10px;
        border-top: 1px solid #e7e9f2;
    }

    .order-actions {
        display: flex;
        gap: 10px;
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #f0f1f6;
    }

    .order-actions form {
        flex: 1;
    }

    .btn-accept,
    .btn-reject {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border: none;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-accept {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
    }

    .btn-accept:hover {
        opacity: 0.9;
    }

    .btn-reject {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-reject:hover {
        background: #fee2e2;
    }

    .order-show-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .order-show-topbar .back-link {
        margin-bottom: 0;
    }

    .btn-print {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
</style>

@endsection
