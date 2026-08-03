<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلباتي - UrbanFit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f7f8fc;
            color: #1f2937;
            min-height: 100vh;
        }

        /* ===== HEADER ===== */
        .page-header {
            background: #fff;
            border-bottom: 1px solid #e7e9f2;
            padding: 20px 0;
            margin-bottom: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .page-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1f2937;
        }

        .page-header h1 i {
            color: #667eea;
            margin-left: 10px;
        }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            font-size: 0.85rem;
        }

        .breadcrumb-custom a {
            color: #6b7280;
            text-decoration: none;
            transition: 0.3s;
        }

        .breadcrumb-custom a:hover {
            color: #667eea;
        }

        .breadcrumb-custom i {
            font-size: 0.5rem;
            color: #d1d5db;
        }

        .breadcrumb-custom span {
            color: #1f2937;
            font-weight: 500;
        }

        /* ===== ORDERS PAGE ===== */
        .orders-page {
            padding: 0 0 60px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .orders-header {
            margin-bottom: 35px;
        }

        .orders-header h2 {
            font-size: 2rem;
            font-weight: 800;
            color: #1f2937;
        }

        .orders-subtitle {
            color: #6b7280;
            font-size: 1rem;
            margin-top: 5px;
        }

        /* ===== ORDER CARD ===== */
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .order-card {
            background: #fff;
            border: 1px solid #e7e9f2;
            border-radius: 20px;
            padding: 25px 30px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
            border-color: #d1d5db;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f1f6;
            flex-wrap: wrap;
            gap: 10px;
        }

        .order-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .order-number {
            font-weight: 700;
            font-size: 1.1rem;
            color: #1f2937;
        }

        .order-date {
            color: #6b7280;
            font-size: 0.85rem;
        }

        .order-date i {
            margin-left: 6px;
        }

        .order-status {
            padding: 6px 18px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(245, 166, 35, 0.12);
            color: #f5a623;
        }

        .status-processing {
            background: rgba(79, 172, 254, 0.12);
            color: #4facfe;
        }

        .status-shipped {
            background: rgba(102, 126, 234, 0.12);
            color: #667eea;
        }

        .status-delivered {
            background: rgba(67, 233, 123, 0.12);
            color: #43e97b;
        }

        .status-cancelled {
            background: rgba(245, 87, 108, 0.12);
            color: #f5576c;
        }

        /* ===== ORDER BODY ===== */
        .order-body {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .order-items-preview {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .order-item-preview {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            overflow: hidden;
            background: #f7f8fc;
            border: 1px solid #e7e9f2;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .order-item-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-preview i {
            font-size: 1.2rem;
            color: #d1d5db;
        }

        .order-item-more {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #667eea;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .order-details {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .order-total {
            text-align: left;
        }

        .order-total span {
            display: block;
            font-size: 0.75rem;
            color: #6b7280;
        }

        .order-total strong {
            font-size: 1.2rem;
            color: #667eea;
            font-weight: 700;
        }

        .order-items-count {
            color: #6b7280;
            font-size: 0.85rem;
        }

        .order-items-count i {
            margin-left: 5px;
        }

        /* ===== ORDER FOOTER ===== */
        .order-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding-top: 15px;
            border-top: 1px solid #f0f1f6;
            flex-wrap: wrap;
        }

        .btn-view {
            padding: 10px 24px;
            border-radius: 12px;
            background: rgba(102, 126, 234, 0.08);
            color: #667eea;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
            text-decoration: none;
            border: 1px solid rgba(102, 126, 234, 0.15);
        }

        .btn-view:hover {
            background: rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }

        .btn-cancel-order {
            padding: 10px 24px;
            border-radius: 12px;
            background: rgba(245, 87, 108, 0.08);
            color: #f5576c;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
            border: 1px solid rgba(245, 87, 108, 0.15);
            cursor: pointer;
        }

        .btn-cancel-order:hover {
            background: rgba(245, 87, 108, 0.15);
            transform: translateY(-2px);
        }

        /* ===== EMPTY ORDERS ===== */
        .empty-orders {
            text-align: center;
            padding: 80px 20px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e7e9f2;
        }

        .empty-icon {
            font-size: 5rem;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .empty-orders h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .empty-orders p {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .btn-primary {
            display: inline-block;
            padding: 14px 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        /* ===== ORDERS FILTER ===== */
        .orders-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .filter-tab {
            padding: 10px 22px;
            border-radius: 30px;
            border: 1px solid #e7e9f2;
            background: #fff;
            color: #6b7280;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .filter-tab:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .filter-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: transparent;
            color: #fff;
        }

        /* ===== PAGINATION ===== */
        .pagination-wrapper {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper .pagination {
            display: flex;
            gap: 8px;
            list-style: none;
        }

        .pagination-wrapper .pagination li a,
        .pagination-wrapper .pagination li span {
            padding: 10px 18px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e7e9f2;
            color: #6b7280;
            transition: 0.3s;
            text-decoration: none;
        }

        .pagination-wrapper .pagination li.active span {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            border-color: transparent;
        }

        .pagination-wrapper .pagination li a:hover {
            background: #f7f8fc;
            border-color: #667eea;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .page-header .container {
                flex-direction: column;
                text-align: center;
            }

            .breadcrumb-custom {
                justify-content: center;
                flex-wrap: wrap;
            }

            .order-card {
                padding: 20px;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-body {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-details {
                width: 100%;
                justify-content: space-between;
            }

            .order-footer {
                flex-direction: column;
            }

            .order-footer .btn-view,
            .order-footer .btn-cancel-order {
                width: 100%;
                text-align: center;
            }

            .orders-header h2 {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 576px) {
            .order-items-preview {
                flex-wrap: wrap;
            }

            .order-item-preview,
            .order-item-more {
                width: 40px;
                height: 40px;
            }

            .order-details {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="page-header">
    <div class="container">
        <h1>
            <i class="fas fa-box"></i> طلباتي
        </h1>
        <nav class="breadcrumb-custom">
            <a href="{{ route('shop') }}">المتجر</a>
            <i class="fas fa-chevron-left"></i>
            <span>طلباتي</span>
        </nav>
    </div>
</header>

<!-- ===== ORDERS PAGE ===== -->
<section class="orders-page">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="orders-filter">
            <a href="{{ route('order.index') }}" class="filter-tab {{ !$status ? 'active' : '' }}">الكل</a>
            <a href="{{ route('order.index', ['status' => 'قيد_المراجعة']) }}" class="filter-tab {{ $status === 'قيد_المراجعة' ? 'active' : '' }}">قيد المراجعة</a>
            <a href="{{ route('order.index', ['status' => 'مقبول']) }}" class="filter-tab {{ $status === 'مقبول' ? 'active' : '' }}">مقبول</a>
            <a href="{{ route('order.index', ['status' => 'مرفوض']) }}" class="filter-tab {{ $status === 'مرفوض' ? 'active' : '' }}">مرفوض</a>
            <a href="{{ route('order.index', ['status' => 'تم الشحن']) }}" class="filter-tab {{ $status === 'تم الشحن' ? 'active' : '' }}">تم الشحن</a>
        </div>

        @if($orders->count() > 0)
            <div class="orders-list">
                @foreach($orders as $order)
                    <div class="order-card" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="order-header">
                            <div class="order-info">
                                <span class="order-number"> رقم الطلب : ({{$order->id}})</span>
                                <span class="order-date">
                                        <i class="fas fa-calendar-alt"></i>
                                    {{ $order->created_at->format('y-m-d') }}

                                </span>
                            </div>
                            @if($order->status == 'قيد_المراجعة')
                                <span class="order-status status-pending">
                                      {{ $order->status }}
                                </span>
                            @elseif($order->status == 'مقبول')
                                <span class="order-status status-delivered">
                                    {{ $order->status }}
                                </span>
                            @else
                                <span class="order-status status-cancelled">
                                    {{ $order->status }}
                                </span>
                            @endif
                        </div>

                        <div class="order-body">
                            <div class="order-items-preview">
                                @foreach($order->items->take(3) as $item)
                                    <div class="order-item-preview">
                                        @if($item->product && $item->product->image_path)
                                            <img src="{{ asset('storage/' . $item->product->image_path) }}" alt="{{ $item->product->name }}">
                                        @else
                                            <i class="fas fa-image"></i>
                                        @endif
                                    </div>
                                @endforeach
                                @if($order->items->count() > 3)
                                    <div class="order-item-more">
                                        +{{ $order->items->count() - 3 }}
                                    </div>
                                @endif
                            </div>

                            <div class="order-details">
                                <div class="order-total">
                                    <span>الإجمالي</span>
                                    <strong>{{ number_format($order->total_amount, 2) }} شيكل</strong>
                                </div>
                                <div class="order-items-count">
                                    <i class="fas fa-box"></i>
                                    {{ $order->items->count() }} منتج
                                </div>
                                <div class="order-items-count">
                                    <i class="fas fa-box"></i>
                                    {{ $order->items->sum('quantity') }} الكمية
                                </div>
                            </div>
                        </div>

                        <div class="order-footer">
                            <a href="{{ route('order.show', $order->id) }}" class="btn-view">
                                <i class="fas fa-eye"></i> عرض التفاصيل
                            </a>
                            @if($order->status === 'قيد_المراجعة')
                                <form action="{{ route('order.destroy', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-cancel-order" onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                                        <i class="fas fa-times"></i> إلغاء الطلب
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrapper">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-orders">
                <div class="empty-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                @if($status)
                    <h2>لا توجد طلبات بهذه الحالة</h2>
                    <p>جرّب اختيار حالة أخرى من الأعلى</p>
                    <a href="{{ route('order.index') }}" class="btn-primary">
                        <i class="fas fa-arrow-rotate-right"></i> عرض كل الطلبات
                    </a>
                @else
                    <h2>لا توجد طلبات</h2>
                    <p>لم تقم بأي طلب بعد، ابدأ التسوق الآن</p>
                    <a href="{{ route('landing') }}" class="btn-primary">
                        <i class="fas fa-store"></i> تسوق الآن
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50,
    });
</script>

</body>
</html>
