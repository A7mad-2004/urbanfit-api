<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الكمية - UrbanFit</title>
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
            padding: 20px;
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

        /* ===== PRODUCT DETAIL ===== */
        .product-detail {
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e7e9f2;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 18px 45px rgba(31, 41, 55, 0.08);
        }

        .product-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        /* ===== GALLERY ===== */
        .product-gallery {
            position: relative;
        }

        .product-gallery .main-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(255, 255, 255, 0.02);
        }

        .no-image {
            width: 100%;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f8fc;
            border-radius: 20px;
            font-size: 4rem;
            color: #d1d5db;
            border: 1px solid #e7e9f2;
        }

        /* ===== PRODUCT INFO ===== */
        .product-category-badge {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 30px;
            background: rgba(102, 126, 234, 0.15);
            color: #667eea;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .product-info-detail h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 15px;
            color: #1f2937;
        }

        .product-price-detail {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .product-price-detail .new {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
        }

        .product-stock {
            padding: 15px 20px;
            background: #f7f8fc;
            border: 1px solid #e7e9f2;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .in-stock {
            color: #43e97b;
            font-weight: 600;
        }

        .stock-count {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .product-description {
            margin: 25px 0;
        }

        .product-description h3 {
            font-size: 1rem;
            margin-bottom: 10px;
            color: #374151;
        }

        .product-description p {
            color: #6b7280;
            line-height: 1.8;
        }

        /* ===== FORM ===== */
        .size-select {
            border-radius: 12px;
            border: 1.5px solid #e7e9f2;
            padding: 12px 16px;
            font-size: 0.95rem;
            color: #1f2937;
            background: #fff;
            width: 100%;
            transition: 0.3s;
            outline: none;
        }

        .size-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            border: 1.5px solid #e7e9f2;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            width: 100%;
        }

        .quantity-selector button {
            width: 46px;
            height: 46px;
            background: #f7f8fc;
            border: none;
            color: #374151;
            font-size: 1.2rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .quantity-selector button:hover {
            background: #667eea;
            color: #fff;
        }

        .quantity-selector input {
            flex: 1;
            height: 46px;
            text-align: center;
            background: transparent;
            border: none;
            color: #1f2937;
            font-size: 1rem;
            outline: none;
            -moz-appearance: textfield;
        }

        .quantity-selector input::-webkit-inner-spin-button,
        .quantity-selector input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* ===== BUTTONS ===== */
        .btn-update {
            width: 100%;
            padding: 14px 30px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-cancel {
            display: block;
            width: 100%;
            padding: 14px 30px;
            border: 2px solid #e7e9f2;
            border-radius: 12px;
            background: #f7f8fc;
            color: #6b7280;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            text-align: center;
            margin-top: 12px;
        }

        .btn-cancel:hover {
            background: #e7e9f2;
            transform: translateY(-2px);
        }

        .product-meta {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e7e9f2;
        }

        .product-meta p {
            color: #6b7280;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }

        .product-meta p i {
            margin-left: 10px;
            width: 20px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .product-detail-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .product-gallery .main-image {
                height: 300px;
            }

            .no-image {
                height: 300px;
            }

            .product-info-detail h1 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 768px) {
            .page-header .container {
                flex-direction: column;
                text-align: center;
            }

            .breadcrumb-custom {
                justify-content: center;
            }

            .product-detail {
                padding: 20px;
                border-radius: 16px;
            }

            .product-price-detail .new {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .page-header h1 {
                font-size: 1.2rem;
            }

            .product-detail {
                padding: 15px;
            }

            .product-gallery .main-image {
                height: 220px;
            }

            .no-image {
                height: 220px;
            }

            .product-info-detail h1 {
                font-size: 1.4rem;
            }

            .quantity-selector button {
                width: 38px;
                height: 40px;
                font-size: 1rem;
            }

            .quantity-selector input {
                height: 40px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="page-header">
    <div class="container">
        <h1>
            <i class="fas fa-edit"></i> تعديل الكمية
        </h1>
        <nav class="breadcrumb-custom">
            <a href="{{ route('landing') }}">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="{{ route('cart.index') }}">سلة التسوق</a>
            <i class="fas fa-chevron-left"></i>
            <span>تعديل الكمية</span>
        </nav>
    </div>
</header>

<!-- ===== TOAST MESSAGES ===== -->


<!-- ===== PRODUCT DETAIL ===== -->
  @if ($product)
                <section class="product-detail">
    <div class="product-detail-grid">

        <!-- ===== الصورة ===== -->
        <div class="product-gallery">
            @if($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="main-image">
            @else
                <div class="no-image">
                    <i class="fas fa-image"></i>
                </div>
            @endif
        </div>

        <!-- ===== المعلومات ===== -->
        <div class="product-info-detail">


            <div class="product-category-badge">
                <i class="fas fa-tag"></i> {{ $product->category->name ?? 'بدون تصنيف' }}
            </div>
            @if(session()->has('exist'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>تنبيه!</strong> هذا المنتج موجود بالفعل في السلة.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <strong>تم!</strong> تم إضافة المنتج إلى السلة بنجاح.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div>
                        <i class="fas fa-check-circle"></i>
                        <strong>خطأ!</strong> {{ session('error') }}

                    </div>
                </div>
            @endif

            <h1>{{ $product->name }}</h1>

            <div class="product-price-detail">
                <span class="new">{{ number_format($product->price) }} شيكل</span>
            </div>

            <div class="product-stock">
                <span class="in-stock">
                    <i class="fas fa-check-circle"></i> متوفر
                </span>
                <span class="stock-count">{{ $product->quantity }} قطعة متبقية</span>
            </div>

            <div class="product-description">
                <h3>الوصف</h3>
                <p>{{ $product->description ?? 'لا يوجد وصف لهذا المنتج' }}</p>
            </div>

            <!-- ===== FORM ===== -->
            <form action="{{ route('Caer.product.update.user', $cart_item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- المقاس والكمية جنب بعض -->
                <div class="row g-3">
                    <div class="col-md-6">

                        @if($product->size)
                            <label for="size" class="form-label fw-bold">
                                المقاس
                            </label>
                            <select name="size"  class="form-select size-select">
                                @foreach(explode(',', $product->size) as $size)
                                    <option value="{{ trim($size) }}"
                                        {{ $cart_item->size == trim($size) ? 'selected' : '' }}>
                                        {{ trim($size) }}
                                    </option>
                                @endforeach
                            </select>
                        @endif

                    </div>

                    <div class="col-md-6">
                        <label for="quantity" class="form-label fw-bold">
                            الكمية
                        </label>
                        <div class="quantity-selector">
                                 <input type="number" value="{{old('quantity',$cart_item->quantity)}}" name="quantity">
                        </div>
                    </div>
                </div>

                <!-- زر التحديث بالعرض الكامل -->
                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i> تحديث الكمية
                </button>
            </form>

            <!-- زر الإلغاء بالعرض الكامل -->
            <a href="{{ route('cart.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> إلغاء
            </a>

            <div class="product-meta">
                <p><i class="fas fa-barcode"></i> SKU: {{ $product->sku ?? 'N/A' }}</p>
                <p><i class="fas fa-calendar-alt"></i> تاريخ الإضافة: {{ $product->created_at->format('Y-m-d') }}</p>
            </div>

        </div>
    </div>


            @else
                
                <div class="alert alert-danger text-center" role="alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    عذرًا، هذا المنتج لست انت صاحبه.
                </div>
            @endif
            </section>


</body>
</html>
