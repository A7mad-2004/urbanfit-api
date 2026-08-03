@extends('admin.layout.layout')

@section('title', 'لوحة التحكم - UrbanFit')
@section('page-title', 'لوحة التحكم')

@section('content')

<!-- ===== STATS CARDS ===== -->
<div class="stats-grid">
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <h3>$45,231.89</h3>
            <p>إجمالي المبيعات</p>
            <span class="stat-change up">+12.5% <i class="fas fa-arrow-up"></i></span>
        </div>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $order_count }}</h3>
            <p>إجمالي الطلبات</p>
            <span class="stat-change up">+8.2% <i class="fas fa-arrow-up"></i></span>
        </div>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $user_count }}</h3>
            <p>العملاء </p>
            <span class="stat-change up">+23.4% <i class="fas fa-arrow-up"></i></span>
        </div>
    </div>

    
</div>

<!-- ===== CHARTS ROW ===== -->



<!-- ===== RECENT ORDERS ===== -->
<div class="recent-orders" data-aos="fade-up">
    <div class="section-header">
        <h3>آخر الطلبات</h3>
        <a href="{{ route('AdminOrders.index') }}" class="view-all">عرض الكل <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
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
                        <a href="{{ route('AdminOrders.show', $order->id) }}" class="btn-view">
                            <i class="fas fa-eye"></i> عرض
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty">لا توجد طلبات بعد</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@stop

@push('scripts')

@endpush