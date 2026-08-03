<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UrbanFit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('landing.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <section class="cart-page">
        <div class="container">
            <!-- Breadcrumb -->
            <nav class="breadcrumb">
                <a href="{{ route('landing') }}">الرئيسية</a>
                <i class="fas fa-chevron-left"></i>
                <a href="">المتجر</a>
                <i class="fas fa-chevron-left"></i>
                <span>سلة التسوق</span>
            </nav>

            <div class="cart-header">
                <h1>🛒 سلة التسوق</h1>
                <p class="cart-subtitle">مراجعة المنتجات التي اخترتها</p>
            </div>

            @if($items && $items->count() > 0)
                <div class="cart-items-grid">
                    @foreach($items as $item)
                        <div class="cart-item-card" data-id="{{ $item->id }}">
                            <!-- صورة المنتج -->
                            <div class="item-image">
                                @if($item->product && $item->product->image_path)
                                    <img src="{{ asset('storage/' . $item->product->image_path) }}" alt="{{ $item->product->name }}">
                                @else
                                    <i class="fas fa-image"></i>
                                @endif
                            </div>

                            <!-- معلومات المنتج -->
                            <div class="item-details">
                                <h4><a href="{{route('Product.show.user',$item->product->id)}}"> {{ $item->product->name ?? 'منتج غير معروف' }}</a></h4>

                                <div class="item-meta">
                                    <span class="item-price">{{ number_format($item->product->price ) }} شيكل</span>
                                    @if($item->size)
                                        <span class="size-badge">المقاس: {{ $item->size }}</span>
                                    @endif
                                </div>
                                <div class="item-meta">


                                        <span class="size-badge">الكمية: {{ $item->quantity ? $item->quantity :1 }}</span>

                                </div>



                                <!-- الإجمالي -->
                                <div class="item-total">
                                    <span>الإجمالي:</span>
                                    <strong>{{ number_format($item->product->price * $item->quantity ) }}</strong>
                                </div>
                            </div>
                            <div class="item-actions">
                                <!-- زر التعديل -->
                                <a href="{{route('Product.edit.user', $item->id)}}"
                                   class="btn-edit"
                                   title="تعديل المنتج">
                                    <i class="fas fa-edit"></i>
                                </a>

                            </div>

                            <!-- زر الحذف -->
                            <form action="{{route('cart.remove',$item->id)}}" method="post">
                                  @csrf
                                  @method('DELETE')
                                 <button class="btn-remove" >
                                   <i class="fas fa-trash-alt"></i>
                                 </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <!-- ===== ملخص السلة ===== -->
                <div class="cart-summary">
                    <div class="summary-left">
                        <div class="summary-item">
                            <span>عدد المنتجات:</span>
                            <strong>{{ $items->count() }}</strong>
                        </div>
                        <div class="summary-item">
                            <span>الإجمالي الفرعي:</span>
                            <strong>{{ number_format($total, 2) }} شيكل</strong>
                        </div>
                        <div class="summary-item">
                            <span>الشحن:</span>
                            <strong class="free-shipping">مجاني</strong>
                        </div>
                        <div class="summary-total">
                            <span>الإجمالي الكلي:</span>
                            <strong>{{ number_format($total, 2) }} شيكل</strong>
                        </div>
                    </div>
                    <div class="summary-right">
                        <a href="{{ route('landing') }}" class="btn-continue">
                            <i class="fas fa-arrow-right"></i> متابعة التسوق
                        </a>
                        <form action="{{route('order.store')}}" method="post" id="checkoutForm">
                            @csrf
                           <div class="coupon-section">
                            <div class="coupon-box">
                                <div class="address-group">
                                    <label for="address">عنوان التوصيل</label>
                                    <textarea id="address" name="address" class="address-input" placeholder="ادخل عنوانك بالتفصيل (المدينة، الحي، الشارع...)" required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="address-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="coupon-input-group">
                                    <input type="text" id="coupon-code" placeholder="كود الخصم (اختياري)"   class="coupon-input" name="coupon_code">
                                    <input type="number" hidden="hidden" value="{{$total}}" name="total" id="cart-total">
                                    <button type="button" id="check-coupon-btn" class="coupon-apply-btn">
                                        <i class="fas fa-tag"></i> تحقق من الكود
                                    </button>
                                </div>

                                <div id="coupon-result" class="coupon-result"></div>

                                <button type="submit" class="btn-checkout" style="width:100%; margin-top:15px;">
                                    <i class="fas fa-credit-card"></i>  إتمام الطلب
                                </button>

                                <hr>
                                @if(session()->has('error'))
                                    <div class="alert-error">
                                        <i class="fas fa-circle-exclamation"></i>
                                        <span> {{ session('error') }}</span>
                                    </div>
                                @endif
                            </div>

                        </div>
                        </form>

                        <button class="btn-clear" >
                            <i class="fas fa-trash-alt"></i>
                            <a href="{{ route('cart.clear') }}">
                                تفريع السلة
                            </a>
                        </button>

                    </div>

                </div>

            @else
                <!-- ===== السلة فارغة ===== -->
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h2>سلة التسوق فارغة</h2>
                    <p>يبدو أنك لم تضف أي منتجات إلى سلة التسوق بعد</p>
                    <a href="{{ route('landing') }}" class="btn-primary">
                        <i class="fas fa-store"></i> تسوق الآن
                    </a>
                </div>
            @endif
        </div>
    </section>

</body>
</html>

    <style>
        /* ===== COUPON SECTION ===== */

        /* زر التعديل - الزاوية العلوية اليسرى */
        .btn-edit {
            position: absolute;
            top: 12px;
            left: 12px;
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 10px;
            background: rgba(102, 126, 234, 0.08);
            color: #667eea;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            z-index: 5;
        }

        .btn-edit:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: scale(1.1);
        }

        /* زر الحذف - الزاوية العلوية اليمنى */
        .btn-remove {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 10px;
            background: rgba(245, 87, 108, 0.08);
            color: #f5576c;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-remove:hover {
            background: rgba(245, 87, 108, 0.2);
            transform: scale(1.1);
        }

        /* ===== بطاقة المنتج ===== */
        .cart-item-card {
            background: #fff;
            border: 1px solid #e7e9f2;
            border-radius: 20px;
            padding: 25px 20px;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .cart-item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            border-color: #d1d5db;
        }
        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(245, 87, 108, 0.08);
            border: 1px solid rgba(245, 87, 108, 0.25);
            color: #f5576c;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .alert-error i {
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .coupon-section {
            margin: 25px 0 30px;
        }

        .coupon-box {
            background: #fff;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            padding: 20px 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .coupon-input-group {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .address-group {
            margin-bottom: 18px;
        }

        .address-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #1f2937;
        }

        .address-input {
            width: 100%;
            padding: 12px 18px;
            border: 1.5px solid #e7e9f2;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #f7f8fc;
            color: #1f2937;
            transition: all 0.3s ease;
            outline: none;
            resize: vertical;
            min-height: 70px;
            font-family: inherit;
        }

        .address-input:focus {
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .address-input::placeholder {
            color: #9ca3af;
        }

        .address-error {
            margin-top: 6px;
            font-size: 0.85rem;
            color: #f5576c;
            font-weight: 600;
        }

        .coupon-input {
            flex: 1;
            padding: 12px 18px;
            border: 1.5px solid #e7e9f2;
            border-radius: 12px;
            font-size: 0.95rem;
            background: #f7f8fc;
            color: #1f2937;
            transition: all 0.3s ease;
            outline: none;
        }

        .coupon-input:focus {
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .coupon-input::placeholder {
            color: #9ca3af;
        }

        .coupon-apply-btn {
            padding: 12px 28px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #f5a623, #f7c948);
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .coupon-apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 166, 35, 0.35);
        }

        /* ===== COUPON RESULT ===== */
        .coupon-result {
            margin-top: 15px;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            display: none;
            transition: all 0.3s ease;
        }

        .coupon-result.success {
            display: block;
            background: rgba(67, 233, 123, 0.1);
            border: 1px solid rgba(67, 233, 123, 0.2);
            color: #43e97b;
        }

        .coupon-result.error {
            display: block;
            background: rgba(245, 87, 108, 0.1);
            border: 1px solid rgba(245, 87, 108, 0.2);
            color: #f5576c;
        }

        .coupon-result .result-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
        }

        .coupon-result .result-total {
            font-size: 1.1rem;
            font-weight: 800;
            color: #667eea;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 8px;
            margin-top: 4px;
        }

        @media (max-width: 576px) {
            .coupon-input-group {
                flex-direction: column;
            }

            .coupon-apply-btn {
                width: 100%;
                justify-content: center;
            }

            .coupon-box {
                padding: 15px;
            }
        }
        /* ===== CART PAGE ===== */
        .cart-page {
            padding: 120px 0 60px;
            min-height: 100vh;
            background: #f7f8fc;
        }

        .cart-page .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(31, 41, 55, 0.4);
            font-size: 0.85rem;
            margin-bottom: 25px;
        }

        .cart-page .breadcrumb a {
            color: rgba(31, 41, 55, 0.5);
            transition: 0.3s;
            text-decoration: none;
        }

        .cart-page .breadcrumb a:hover {
            color: #667eea;
        }

        .cart-page .breadcrumb i {
            font-size: 0.6rem;
        }

        .cart-header {
            margin-bottom: 35px;
        }

        .cart-header h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1f2937;
        }

        .cart-subtitle {
            color: #6b7280;
            font-size: 1rem;
            margin-top: 5px;
        }

        /* ===== CART ITEMS GRID (بطاقات) ===== */
        .cart-items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }

        .cart-item-card {
            background: #fff;
            border: 1px solid #e7e9f2;
            border-radius: 20px;
            padding: 25px 20px;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .cart-item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            border-color: #d1d5db;
        }

        /* ===== PRODUCT IMAGE ===== */
        .item-image {
            width: 120px;
            height: 120px;
            border-radius: 16px;
            overflow: hidden;
            background: #f7f8fc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            border: 1px solid #e7e9f2;
            flex-shrink: 0;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-image i {
            font-size: 3rem;
            color: #d1d5db;
        }

        /* ===== PRODUCT DETAILS ===== */
        .item-details {
            width: 100%;
        }

        .item-details h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .item-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .item-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #667eea;
        }

        .size-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 8px;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* ===== QUANTITY ===== */
        .item-quantity {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 12px 0;
        }

        .qty-btn {
            width: 36px;
            height: 36px;
            border: 1px solid #e7e9f2;
            background: #fff;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .qty-btn:hover {
            background: #667eea;
            border-color: #667eea;
            color: #fff;
        }

        .qty-value {
            font-weight: 700;
            font-size: 1.1rem;
            min-width: 32px;
            text-align: center;
            color: #1f2937;
        }

        /* ===== ITEM TOTAL ===== */
        .item-total {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid #f0f1f6;
            width: 100%;
            font-size: 0.95rem;
            color: #6b7280;
        }

        .item-total strong {
            color: #667eea;
            font-size: 1.1rem;
            font-weight: 700;
        }

        /* ===== REMOVE BUTTON ===== */
        .btn-remove {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 10px;
            background: rgba(245, 87, 108, 0.08);
            color: #f5576c;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-remove:hover {
            background: rgba(245, 87, 108, 0.2);
            transform: scale(1.05);
        }

        /* ===== SUMMARY ===== */
        .cart-summary {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e7e9f2;
            padding: 30px 35px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            flex-wrap: wrap;
        }

        .summary-left {
            flex: 1;
            min-width: 200px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            color: #6b7280;
            font-size: 0.95rem;
            border-bottom: 1px solid #f0f1f6;
        }

        .summary-item:last-of-type {
            border-bottom: none;
        }

        .summary-item strong {
            color: #1f2937;
        }

        .free-shipping {
            color: #43e97b !important;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 15px 0 0;
            margin-top: 10px;
            border-top: 2px solid #e7e9f2;
            font-size: 1.2rem;
        }

        .summary-total strong {
            color: #667eea;
            font-size: 1.5rem;
        }

        .summary-right {
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-width: 180px;
        }

        .btn-continue,
        .btn-checkout,
        .btn-clear {
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            border: none;
            cursor: pointer;
            text-align: center;
            font-size: 0.95rem;
        }

        .btn-continue {
            background: #f7f8fc;
            color: #6b7280;
            border: 1px solid #e7e9f2;
        }

        .btn-continue:hover {
            background: #e7e9f2;
            transform: translateY(-2px);
        }

        .btn-checkout {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-clear {
            background: rgba(245, 87, 108, 0.08);
            color: #f5576c;
            border: 1px solid rgba(245, 87, 108, 0.15);
        }

        .btn-clear:hover {
            background: rgba(245, 87, 108, 0.15);
            transform: translateY(-2px);
        }

        /* ===== EMPTY CART ===== */
        .empty-cart {
            text-align: center;
            padding: 80px 20px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e7e9f2;
        }

        .empty-cart-icon {
            font-size: 5rem;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .empty-cart h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .empty-cart p {
            color: #6b7280;
            margin-bottom: 30px;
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .cart-items-grid {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                flex-direction: column;
            }

            .summary-right {
                width: 100%;
            }

            .summary-right .btn-continue,
            .summary-right .btn-checkout,
            .summary-right .btn-clear {
                width: 100%;
            }

            .cart-header h1 {
                font-size: 1.8rem;
            }

            .item-image {
                width: 100px;
                height: 100px;
            }
        }

        @media (max-width: 480px) {
            .cart-item-card {
                padding: 20px 15px;
            }

            .item-meta {
                flex-direction: column;
                gap: 5px;
            }

            .item-total {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
<script>
    document.getElementById('checkoutForm').addEventListener('keyup', function(e) {
        if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            this.submit();
        }
    });

    document.getElementById('check-coupon-btn').addEventListener('click', function () {
        const code = document.getElementById('coupon-code').value.trim();
        const total = document.getElementById('cart-total').value;
        const resultBox = document.getElementById('coupon-result');

        if (!code) {
            resultBox.className = 'coupon-result error';
            resultBox.innerHTML = '<div class="result-row"><span>الرجاء إدخال كود الخصم</span></div>';
            return;
        }

        resultBox.className = 'coupon-result';
        resultBox.innerHTML = '';

        fetch('{{ route('cart.applyCoupon') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ coupon_code: code, total: total }),
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.valid) {
                    resultBox.className = 'coupon-result success';
                    resultBox.innerHTML =
                        '<div class="result-row"><span>قيمة الخصم:</span><strong>' + data.discount + ' شيكل</strong></div>' +
                        '<div class="result-row result-total"><span>الإجمالي بعد الخصم:</span><strong>' + data.new_total + ' شيكل</strong></div>';
                } else {
                    resultBox.className = 'coupon-result error';
                    resultBox.innerHTML = '<div class="result-row"><span>' + data.message + '</span></div>';
                }
            })
            .catch(function () {
                resultBox.className = 'coupon-result error';
                resultBox.innerHTML = '<div class="result-row"><span>حدث خطأ أثناء التحقق من الكوبون</span></div>';
            });
    });
</script>








