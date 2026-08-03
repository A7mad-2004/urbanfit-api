@extends('admin.layout.layout')

@section('title', 'الطلبات - UrbanFit')
@section('page-title', 'الطلبات')

@section('content')

<div class="products-header">
    <form action="{{ route('AdminOrders.index') }}" method="get">
        <div class="products-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="ابحث برقم الطلب..." name="order_id" value="{{ $orderId }}" onchange="this.form.submit()">
            </div>
            <div>
                <select class="filter-select" name="status" onchange="this.form.submit()">
                    <option value="" @selected(!$status)>كل الحالات</option>
                    <option value="قيد_المراجعة" @selected($status === 'قيد_المراجعة')>قيد الانتظار</option>
                    <option value="مقبول" @selected($status === 'مقبول')>مقبول</option>
                    <option value="مرفوض" @selected($status === 'مرفوض')>مرفوض</option>
                    <option value="مرجع" @selected($status === 'مرجع')>مرجع</option>
                </select>
            </div>
        </div>
    </form>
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

<div class="recent-orders" data-aos="fade-up">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>مرجع</th>
                    <th>إجراءات</th>
                    
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ number_format($order->total_amount, 2) }} شيكل</td>
                    <td>
                        <span class="status {{ $order->status }}">{{ $order->status }}</span>
                    </td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    
                    <td>
                      @if ($order->status === 'مقبول')
                        <form action="{{ route('AdminOrders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من وضع هذا الطلب كمرجع؟');">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="مرجع">
                            <button type="submit" class="btn-reference">
                                <i class="fas fa-rotate-left"></i> مرجع
                            </button>
                        </form>
                   
                     @endif
                      </td>

                    <td>
                        <a href="{{ route('AdminOrders.show', $order->id) }}" class="btn-view">
                            <i class="fas fa-eye"></i> عرض
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty">لا توجد طلبات مطابقة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $orders->links() }}
    </div>
</div>

<style>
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
