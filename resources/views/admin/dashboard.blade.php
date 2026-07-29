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
            <h3>1,234</h3>
            <p>إجمالي الطلبات</p>
            <span class="stat-change up">+8.2% <i class="fas fa-arrow-up"></i></span>
        </div>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3>1,567</h3>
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
        <a href="#" class="view-all">عرض الكل <i class="fas fa-arrow-right"></i></a>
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
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD-001</td>
                    <td>أحمد القوصي</td>
                    <td>$149.99</td>
                    <td><span class="status delivered">تم التوصيل</span></td>
                    <td>2026-07-22</td>
                </tr>
                <tr>
                    <td>#ORD-002</td>
                    <td>سارة محمد</td>
                    <td>$89.50</td>
                    <td><span class="status processing">قيد التجهيز</span></td>
                    <td>2026-07-21</td>
                </tr>
                <tr>
                    <td>#ORD-003</td>
                    <td>خالد العتيبي</td>
                    <td>$210.00</td>
                    <td><span class="status pending">قيد الانتظار</span></td>
                    <td>2026-07-20</td>
                </tr>
                <tr>
                    <td>#ORD-004</td>
                    <td>نورة الفهد</td>
                    <td>$75.25</td>
                    <td><span class="status delivered">تم التوصيل</span></td>
                    <td>2026-07-19</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@stop

@push('scripts')

@endpush