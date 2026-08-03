@extends('admin.layout.layout')

@section('title', 'الكوبونات - UrbanFit')
@section('page-title', 'الكوبونات')

@section('content')

<div class="products-header">
    <form action="{{ route('coupons.index')}}" method="get">
        <div class="products-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="بحث عن كوبون..." name="code" value="{{ request('code') }}" onchange="this.form.submit()">
            </div>
        </div>
    </form>
    <a href="{{ route('coupons.create') }}" class="btn-add">
        <i class="fas fa-plus"></i> إضافة كوبون جديد
    </a>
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
        <table dir="rtl">
            <thead>
                <tr>
                    <th>الكود</th>
                    <th>نسبة الخصم</th>
                    <th>الحد المسموح للاستخدام</th>
                    <th>مرات الاستخدام</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($coupons as $coupon)
                <tr>
                    <td>{{ $coupon->code }}</td>
                    <td>{{ $coupon->discount_amount }}%</td>
                    <td>{{ $coupon->limited_order }}</td>
                    <td>{{ $coupon->used_count }}</td>
                    <td>
                        @if ($coupon->limited_order > 0)
                            <span class="status مقبول">فعال</span>
                        @else
                            <span class="status مرفوض">منتهي</span>
                        @endif
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('coupons.edit', $coupon->id) }}" class="btn-edit">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكوبون؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <i class="fas fa-trash"></i> حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty">لا توجد كوبونات مطابقة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $coupons->links() }}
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

    .table-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-actions a,
    .table-actions form {
        display: inline-flex;
    }

    .table-actions a,
    .table-actions button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.3s;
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
