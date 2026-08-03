@extends('admin.layout.layout')

@section('title', 'تفاصيل العميل - ' . $customer->name . ' - UrbanFit')
@section('page-title', 'تفاصيل العميل')

@section('content')

<a href="{{ route('customers.index') }}" class="back-link">
    <i class="fas fa-arrow-right"></i> رجوع لقائمة العملاء
</a>

<div class="order-show-grid" data-aos="fade-up">

    <div class="order-info-cards">
        <div class="form-container info-card">
            <h3 class="info-card-title"><i class="fas fa-user"></i> بيانات العميل</h3>
            <ul class="info-list">
                <li><span>الاسم</span><strong>{{ $customer->name }}</strong></li>
                <li><span>البريد الإلكتروني</span><strong>{{ $customer->email }}</strong></li>
                <li><span>الهاتف</span><strong>{{ $customer->phone ?? 'غير متوفر' }}</strong></li>
                <li><span>تاريخ التسجيل</span><strong>{{ $customer->created_at->format('Y-m-d') }}</strong></li>
            </ul>
        </div>

        <div class="form-container info-card">
            <h3 class="info-card-title"><i class="fas fa-chart-simple"></i> ملخص المشتريات</h3>
            <ul class="info-list">
                <li><span>عدد الطلبات</span><strong>{{ $customer->orders_count }}</strong></li>
                <li><span>عدد المنتجات المشتراة</span><strong>{{ $customer->order_items_sum_quantity ?? 0 }}</strong></li>
                <li><span>إجمالي المشتريات</span><strong>{{ number_format($customer->orders_sum_total_amount ?? 0, 2) }} شيكل</strong></li>
            </ul>
        </div>
    </div>

    <div class="form-container">
        <h3 class="info-card-title"><i class="fas fa-shopping-cart"></i> طلبات العميل</h3>

        <div class="table-wrapper">
            <table dir="rtl">
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>المبلغ</th>
                        <th>عدد المنتجات</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ number_format($order->total_amount, 2) }} شيكل</td>
                        <td>{{ $order->items->sum('quantity') }}</td>
                        <td>
                            <span class="status {{ $order->status }}">{{ $order->status }}</span>
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('AdminOrders.show', $order->id) }}" class="btn-view">
                                <i class="fas fa-eye"></i> عرض
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="table-empty">لا توجد طلبات لهذا العميل</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $orders->links() }}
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

    .table-wrapper table {
        direction: rtl;
    }

    .table-wrapper thead th,
    .table-wrapper tbody td {
        text-align: right;
    }

    .pagination-wrapper {
        margin-top: 25px;
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper nav > div:first-child {
        display: none;
    }

    .pagination-wrapper nav > div:last-child {
        display: flex !important;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .pagination-wrapper nav p {
        display: none;
    }

    .pagination-wrapper nav a[class*="items-center"],
    .pagination-wrapper nav span[class*="items-center"] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 12px;
        border-radius: 10px;
        background: #fff;
        border: 1px solid #e7e9f2;
        color: #6b7280;
        font-size: 0.85rem;
        text-decoration: none;
        transition: 0.3s;
    }

    .pagination-wrapper nav a[class*="items-center"]:hover {
        background: #f7f8fc;
        border-color: #667eea;
        color: #667eea;
    }

    .pagination-wrapper nav span[aria-current] span[class*="items-center"] {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border-color: transparent;
    }

    .pagination-wrapper nav span[aria-disabled] span[class*="items-center"] {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .pagination-wrapper nav svg {
        width: 14px;
        height: 14px;
    }
</style>

@endsection
