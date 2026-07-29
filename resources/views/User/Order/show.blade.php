<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الطلب #{{ $order->order_number }} - UrbanFit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

        /* ===== ORDER DETAIL ===== */
        .order-detail-page {
            padding: 0 0 60px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .order-detail-card {
            background: #fff;
            border: 1px solid #e7e9f2;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.04);
        }

        /* ===== HEADER ===== */
        .order-detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f1f6;
            flex-wrap: wrap;
            gap: 15px;
        }

        .order-detail-header h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1f2937;
        }

        .order-detail-header .order-number {
            color: #667eea;
        }

        .order-date-detail {
            color: #6b7280;
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .order-date-detail i {
            margin-left: 6px;
        }

        .order-status {
            padding: 8px 22px;
            border-radius: 30px;
            font-size: 0.85rem;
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

        /* ===== ORDER INFO ===== */
        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #f0f1f6;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-size: 0.8rem;
            color: #6b7280;
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            color: #1f2937;
        }

        /* ===== ORDER ITEMS ===== */
        .order-items-section {
            padding: 25px 0;
            border-bottom: 1px solid #f0f1f6;
        }

        .order-items-section h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 20px;
        }

        .order-items-section h3 i {
            color: #667eea;
            margin-left: 8px;
        }

        .order-items-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .order-item-row {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 15px 20px;
            background: #f7f8fc;
            border-radius: 16px;
            border: 1px solid #e7e9f2;
            transition: 0.3s;
        }

        .order-item-row:hover {
            border-color: rgba(102, 126, 234, 0.2);
        }

        .order-item-image {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            background: #fff;
            border: 1px solid #e7e9f2;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .order-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-image i {
            font-size: 1.8rem;
            color: #d1d5db;
        }

        .order-item-details {
            flex: 1;
        }

        .order-item-details .item-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 1rem;
        }

        .order-item-details .item-meta {
            color: #6b7280;
            font-size: 0.85rem;
            margin-top: 2px;
        }

        .order-item-details .item-meta span {
            margin-left: 10px;
        }

        .order-item-details .item-meta i {
            margin-left: 4px;
        }

        .order-item-price {
            text-align: left;
        }

        .order-item-price .item-quantity {
            color: #6b7280;
            font-size: 0.85rem;
        }

        .order-item-price .item-total {
            font-weight: 700;
            color: #667eea;
            font-size: 1.1rem;
        }

        /* ===== ORDER SUMMARY ===== */
        .order-summary {
            padding: 25px 0;
            max-width: 350px;
            margin-right: auto;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .summary-item.discount {
            color: #43e97b;
        }

        .summary-item.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1f2937;
            border-top: 2px solid #e7e9f2;
            padding-top: 12px;
            margin-top: 8px;
        }

        .summary-item.total span:last-child {
            color: #667eea;
        }

        /* ===== ORDER ACTIONS ===== */
        .order-actions {
            display: flex;
            gap: 15px;
            padding-top: 25px;
            border-top: 1px solid #f0f1f6;
            flex-wrap: wrap;
        }

        .btn-back {
            padding: 12px 28px;
            border-radius: 12px;
            background: #f7f8fc;
            color: #6b7280;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #e7e9f2;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #e7e9f2;
            transform: translateY(-2px);
        }

        .btn-cancel {
            padding: 12px 28px;
            border-radius: 12px;
            background: rgba(245, 87, 108, 0.08);
            color: #f5576c;
            font-weight: 600;
            border: 1px solid rgba(245, 87, 108, 0.15);
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            background: rgba(245, 87, 108, 0.15);
            transform: translateY(-2px);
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

            .order-detail-card {
                padding: 20px;
                border-radius: 16px;
            }

            .order-detail-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-info-grid {
                grid-template-columns: 1fr 1fr;
            }

            .order-item-row {
                flex-wrap: wrap;
                gap: 12px;
            }

            .order-item-price {
                width: 100%;
                display: flex;
                justify-content: space-between;
                padding-top: 10px;
                border-top: 1px solid #e7e9f2;
            }

            .order-summary {
                max-width: 100%;
            }

            .order-actions {
                flex-direction: column;
            }

            .order-actions .btn-back,
            .order-actions .btn-cancel {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .order-info-grid {
                grid-template-columns: 1fr;
            }

            .order-item-image {
                width: 55px;
                height: 55px;
            }
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="page-header">
    <div class="container">
        <h1>
            <i class="fas fa-file-invoice"></i> تفاصيل الطلب
        </h1>
        <nav class="breadcrumb-custom">
            <a href="{{ route('landing') }}">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="{{ route('order.index') }}">طلباتي</a>
            <i class="fas fa-chevron-left"></i>
            <span>{{ $order->id}}</span>
        </nav>
    </div>
</header>

<!-- ===== ORDER DETAIL ===== -->
<section class="order-detail-page">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="order-detail-card">

            <!-- ===== HEADER ===== -->
            <div class="order-detail-header">
                <div>
                    <h2>
                        طلب <span class="order-number">{{ $order->id }}</span>
                    </h2>
                    <p class="order-date-detail">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $order->created_at->format('y-m-d') }}

                    </p>
                </div>
                @if($order->status == 'قيد_المراجعة')
                    <span class="order-status status-pending">
                        {{ $order->status }}
                    </span>
                @elseif($order->status == 'مقبول')
                    <span class="order-status status-shipped">
                        {{ $order->status }}
                    </span>
                @else
                    <span class="order-status status-processing">
                        {{ $order->status }}
                    </span>
                @endif

            </div>

            <!-- ===== معلومات الطلب ===== -->
            <div class="order-info-grid">
                <div class="info-item">
                    <span class="info-label">طريقة الدفع</span>
                    <span class="info-value">{{ $order->payment_method ?? 'غير محدد' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">عنوان الشحن</span>
                    <span class="info-value">{{ $order->shipping_address ?? 'غير محدد' }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">عدد المنتجات</span>
                    <span class="info-value">{{ $order->items->count() }} منتج</span>
                </div>
            </div>

            <!-- ===== المنتجات ===== -->
            <div class="order-items-section">
                <h3>
                    <i class="fas fa-box"></i> المنتجات
                </h3>

                <div class="order-items-list">
                    @foreach($order->items as $item)
                        <div class="order-item-row">
                            <!-- صورة المنتج -->
                            <div class="order-item-image">
                                @if($item->product && $item->product->image_path)
                                    <img src="{{ asset('storage/' . $item->product->image_path) }}" alt="{{ $item->product->name }}">
                                @else
                                    <i class="fas fa-image"></i>
                                @endif
                            </div>

                            <!-- معلومات المنتج -->
                            <div class="order-item-details">
                                <div class="item-name">
                                    {{ $item->product->name ?? 'منتج غير معروف' }}
                                </div>
                                <div class="item-meta">
                                    @if($item->size)
                                        <span><i class="fas fa-ruler"></i> {{ $item->size }}</span>
                                    @endif
                                    <span><i class="fas fa-tag"></i> {{ number_format($item->product->price, 2) }} شيكل</span>
                                </div>
                            </div>

                            <!-- السعر والإجمالي -->
                            <div class="order-item-price">
                                <div class="item-quantity">الكمية: {{ $item->quantity }}</div>
                                <div class="item-total">{{ number_format( $item->quantity * $item->product->price , 2) }} شيكل</div>
                            </div>
                            @if($order->coupon)

                            @endif
                        </div>
                    @endforeach
                </div>
            </div>



            <div class="order-summary">
                <div class="summary-item">
                    <span>الإجمالي الفرعي</span>
                    <span>{{ $total}} شيكل</span>
                </div>

                <!-- الخصم (يظهر فقط إذا كان هناك خصم) -->
                @if($order->coupon)
                    <div class="summary-item discount">
                 <span>
                         الخصم

                    <span class="discount-badge">({{ number_format($order->coupon->discount_amount) }}%)</span>
                </span>
                        <span>-{{ $discount }} شيكل</span>
                    </div>
                @endif
                @if($order->coupon)
                    <div class="summary-item total">
                        <span>الإجمالي الكلي</span>
                        <span>{{ number_format($order->total_amount - $discount) }} شيكل</span>
                    </div>
                @else
                    <div class="summary-item total">
                        <span>الإجمالي الكلي</span>
                        <span>{{ number_format($order->total_amount - $discount) }} شيكل</span>
                    </div>
                @endif

            </div>

            <!-- ===== الأزرار ===== -->
            <div class="order-actions">
                <a href="{{ route('order.index') }}" class="btn-back">
                    <i class="fas fa-arrow-right"></i> العودة إلى الطلبات
                </a>

                @if($order->status === 'قيد_المراجعة')
                    <form action="{{ route('order.destroy', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-cancel" onclick="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟')">
                            <i class="fas fa-times"></i> إلغاء الطلب
                        </button>
                    </form>
                @endif

            </div>

        </div>
    </div>
</section>

</body>
</html>
