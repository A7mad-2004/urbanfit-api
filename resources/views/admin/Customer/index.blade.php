@extends('admin.layout.layout')

@section('title', 'العملاء - UrbanFit')
@section('page-title', 'العملاء')

@section('content')

<div class="products-header">
    <form action="{{ route('customers.index') }}" method="get">
        <div class="products-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="بحث بالاسم أو الإيميل أو الهاتف..." name="search" value="{{ request('search') }}" onchange="this.form.submit()">
            </div>
        </div>
    </form>
</div>

<div class="recent-orders" data-aos="fade-up">
    <div class="table-wrapper">
        <table dir="rtl">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>عدد الطلبات</th>
                    <th>عدد المنتجات المشتراة</th>
                    <th>إجمالي المشتريات</th>
                    <th>تاريخ التسجيل</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone ?? 'غير متوفر' }}</td>
                    <td>{{ $customer->orders_count }}</td>
                    <td>{{ $customer->order_items_sum_quantity ?? 0 }}</td>
                    <td>{{ number_format($customer->orders_sum_total_amount ?? 0, 2) }} شيكل</td>
                    <td>{{ $customer->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}" class="btn-view">
                            <i class="fas fa-eye"></i> عرض
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty">لا يوجد عملاء مطابقون</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $customers->links() }}
    </div>
</div>

<style>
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
