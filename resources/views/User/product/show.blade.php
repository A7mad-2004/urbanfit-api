<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - UrbanFit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('landing.css') }}">
</head>
<body>

<section class="product-detail">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="{{ route('landing') }}">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="{{ route('shop') }}">المتجر</a>
            <i class="fas fa-chevron-left"></i>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="product-detail-grid">
            <!-- ===== صورة المنتج ===== -->
            <div class="product-gallery">
                @if( $product->image_path )
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="main-image">
                @else
                    <div class="no-image">
                        <i class="fas fa-image"></i>
                    </div>
                @endif


            </div>

            <!-- ===== معلومات المنتج ===== -->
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




                <!-- السعر -->
                <div class="product-price-detail">
                    @if($product->price)
                        <span class="new">{{ number_format($product->price, 2) }} شيكل</span>
                    @else
                        <span class="new">السعر غير متوفر</span>
                    @endif
                </div>

                <!-- المخزون -->
                <div class="product-stock">
                    @if($product->quantity > 0)
                        <span class="in-stock">
                            <i class="fas fa-check-circle"></i> متوفر
                        </span>
                        @if($product->quantity <= 5)
                            <span class="stock-warning">تبقى {{ $product->quantity }} قطعة فقط!</span>
                        @else
                            <span class="stock-count">{{ $product->quantity }} قطعة متبقية</span>
                        @endif
                    @else
                        <span class="out-of-stock">
                            <i class="fas fa-times-circle"></i> غير متوفر
                        </span>
                    @endif
                </div>



                <!-- الوصف -->
                <div class="product-description">
                    <h3>الوصف</h3>
                    <p>{{ $product->description ?? 'لا يوجد وصف لهذا المنتج' }}</p>
                </div>

                <!-- أزرار الإضافة -->
                <div class="product-actions-detail">
                    @if($product->quantity > 0)

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="width: 100%">
                            @csrf
                            <!-- الحجم -->
                            <div class="row g-3">
                                <div class="col-md-6">

                                    @if($product->size)
                                        <label for="size" class="form-label fw-bold">
                                            المقاس
                                        </label>
                                        {{-- <select name="size"  class="form-select size-select">
                                            @php
                                             $sizes = explode(',', $product->size)
                                            @endphp
                                            @foreach($sizes as $size)
                                                <option value="{{ trim($size) }}">
                                                    {{ trim($size) }}
                                                </option>
                                            @endforeach
                                        </select> --}}
                                        ```blade
                                             <select name="size"  class="form-select size-select">
                                            @foreach(explode(',', $product->size) as $size)
                                                <option value="{{ trim($size) }}">
                                                    {{ trim($size) }}
                                                </option>
                                            @endforeach
                                        </select>```
                                    @endif

                                </div>

                                <div class="col-md-6">
                                    <label for="quantity" class="form-label fw-bold">
                                        الكمية
                                    </label>
                                    <div class="quantity-selector">
                                        <input type="number" name="quantity" value="1" min="1">
                                    </div>
                                </div>
                            </div>
{{--                            <input type="hidden" name="product_id" value="{{ $product->id }}">--}}
                            <div class="cart-actions-row">
                                <button type="submit" class="btn-add-cart">
                                    <i class="fas fa-shopping-cart"></i> أضف إلى السلة
                                </button>
                                <a href="{{ route('cart.index') }}" class="btn-view-cart" title="عرض السلة">
                                    <i class="fas fa-shopping-cart"></i>
                                </a>
                            </div>
                        </form>

                    @else
                        <button class="btn-add-cart disabled" disabled>
                            <i class="fas fa-times"></i> غير متوفر
                        </button>
                    @endif
                </div>

                <!-- معلومات إضافية -->
                <div class="product-meta">
                    <p><i class="fas fa-barcode"></i> SKU: {{ $product->sku ?? 'N/A' }}</p>
                    <p><i class="fas fa-calendar-alt"></i> تاريخ الإضافة: {{ $product->created_at->format('Y-m-d') }}</p>

                </div>
            </div>
        </div>

    </div>
</section>

<style>
    /* ===== PRODUCT DETAIL ===== */
    .product-detail {
        padding: 130px 0 60px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.3);
        font-size: 0.85rem;
        margin-bottom: 30px;
    }

    .breadcrumb a {
        color: rgba(255, 255, 255, 0.4);
        transition: 0.3s;
    }

    .breadcrumb a:hover {
        color: #667eea;
    }

    .breadcrumb i {
        font-size: 0.6rem;
    }

    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        margin-bottom: 60px;
    }

    /* ===== GALLERY ===== */
    .product-gallery {
        position: relative;
    }

    .product-gallery .main-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(255, 255, 255, 0.02);
    }

    .no-image {
        width: 100%;
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .discount-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 8px 20px;
        border-radius: 30px;
        background: linear-gradient(135deg, #f093fb, #f5576c);
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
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
    }

    .product-rating-detail {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .product-rating-detail .stars {
        color: #f5a623;
        font-size: 1.1rem;
    }

    .product-rating-detail .rating-count {
        color: rgba(255, 255, 255, 0.4);
        font-size: 0.9rem;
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

    .product-price-detail .old {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.3);
        text-decoration: line-through;
    }

    .product-price-detail .discount-badge {
        position: static;
        padding: 4px 16px;
        border-radius: 20px;
        background: rgba(67, 233, 123, 0.15);
        color: #43e97b;
        font-size: 0.8rem;
    }

    .product-stock {
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.02);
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

    .out-of-stock {
        color: #f5576c;
        font-weight: 600;
    }

    .stock-warning {
        color: #f5a623;
        font-weight: 600;
    }

    .stock-count {
        color: rgba(255, 255, 255, 0.4);
        font-size: 0.9rem;
    }

    .product-size,
    .product-color {
        margin-bottom: 20px;
    }

    .product-size h4,
    .product-color h4 {
        font-size: 0.9rem;
        margin-bottom: 10px;
        color: rgba(255, 255, 255, 0.6);
    }

    .size-options {
        display: flex;
        gap: 10px;
    }

    .size-option {
        padding: 8px 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        font-size: 0.85rem;
    }

    .size-option:hover {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }

    .color-options {
        display: flex;
        gap: 10px;
    }

    .color-option {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid transparent;
        transition: 0.3s;
    }

    .color-option:hover {
        border-color: #667eea;
    }

    .product-description {
        margin: 25px 0;
    }

    .product-description h3 {
        font-size: 1rem;
        margin-bottom: 10px;
        color: rgba(255, 255, 255, 0.6);
    }

    .product-description p {
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.8;
    }

    .product-actions-detail {
        margin: 30px 0;
    }

    .cart-actions-row {
        display: flex;
        gap: 12px;
        align-items: stretch;
        margin-top: 20px;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        overflow: hidden;
    }

    .quantity-selector button {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.03);
        border: none;
        color: #fff;
        font-size: 1.2rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .quantity-selector button:hover {
        background: rgba(255, 255, 255, 0.06);
    }

    .quantity-selector input {
        width: 60px;
        height: 45px;
        text-align: center;
        background: transparent;
        border: none;
        color: #fff;
        font-size: 1rem;
        outline: none;
    }

    .btn-add-cart {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 30px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
    }

    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        color: #fff;
    }

    .btn-add-cart.disabled {
        width: 100%;
        opacity: 0.4;
        cursor: not-allowed;
    }

    .btn-add-cart.disabled:hover {
        transform: none;
        box-shadow: none;
    }

    .btn-view-cart {
        flex-shrink: 0;
        width: 54px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.03);
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.15rem;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-view-cart:hover {
        border-color: #667eea;
        color: #667eea;
        background: rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .product-meta {
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .product-meta p {
        color: rgba(255, 255, 255, 0.3);
        font-size: 0.85rem;
        margin-bottom: 8px;
    }

    .product-meta p i {
        margin-left: 10px;
        width: 20px;
    }

    /* ===== RELATED PRODUCTS ===== */
    .related-products {
        margin: 60px 0;
        padding-top: 40px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .related-products h3 {
        font-size: 1.5rem;
        margin-bottom: 30px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 25px;
    }

    .related-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        overflow: hidden;
        transition: 0.3s;
    }

    .related-card:hover {
        transform: translateY(-5px);
        border-color: rgba(102, 126, 234, 0.2);
    }

    .related-card a {
        text-decoration: none;
        color: inherit;
    }

    .related-image {
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.02);
        padding: 15px;
    }

    .related-image img {
        max-width: 100%;
        max-height: 120px;
        object-fit: contain;
    }

    .related-image i {
        font-size: 3rem;
        color: rgba(255, 255, 255, 0.05);
    }

    .related-info {
        padding: 15px 20px;
    }

    .related-info h4 {
        font-size: 0.95rem;
        font-weight: 600;
    }

    .related-info p {
        color: #667eea;
        font-weight: 700;
        margin-top: 5px;
    }

    /* ===== REVIEWS ===== */
    .product-reviews {
        padding-top: 40px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .reviews-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .reviews-header h3 {
        font-size: 1.3rem;
    }

    .btn-review {
        padding: 10px 24px;
        border-radius: 12px;
        background: rgba(102, 126, 234, 0.15);
        color: #667eea;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-review:hover {
        background: rgba(102, 126, 234, 0.25);
    }

    .review-form {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
    }

    .review-form .form-group {
        margin-bottom: 15px;
    }

    .review-form label {
        display: block;
        margin-bottom: 8px;
        color: rgba(255, 255, 255, 0.6);
    }

    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        gap: 5px;
    }

    .rating-input input {
        display: none;
    }

    .rating-input .star-label {
        font-size: 2rem;
        color: rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: 0.3s;
    }

    .rating-input input:checked~.star-label,
    .rating-input .star-label:hover,
    .rating-input .star-label:hover~.star-label {
        color: #f5a623;
    }

    .review-form textarea {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        background: rgba(255, 255, 255, 0.03);
        color: #fff;
        font-size: 0.95rem;
        outline: none;
        resize: vertical;
    }

    .review-form textarea:focus {
        border-color: rgba(102, 126, 234, 0.3);
    }

    .btn-submit-review {
        padding: 12px 30px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit-review:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .reviews-list {
        margin-top: 20px;
    }

    .review-item {
        padding: 20px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
    }

    .review-header {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }

    .review-header strong {
        font-weight: 600;
    }

    .review-stars {
        color: #f5a623;
        font-size: 0.9rem;
    }

    .review-date {
        color: rgba(255, 255, 255, 0.3);
        font-size: 0.8rem;
    }

    .review-item p {
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.6;
    }

    .no-reviews {
        color: rgba(255, 255, 255, 0.3);
        text-align: center;
        padding: 40px 0;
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
        .quantity-selector {
            width: 100%;
            justify-content: center;
        }

        .cart-actions-row {
            flex-wrap: wrap;
        }

        .btn-add-cart {
            width: 100%;
        }

        .btn-view-cart {
            flex: 1;
            width: auto;
        }

        .related-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .reviews-header {
            flex-direction: column;
            gap: 15px;
        }
    }

    @media (max-width: 480px) {
        .related-grid {
            grid-template-columns: 1fr;
        }

        .product-price-detail .new {
            font-size: 1.5rem;
        }
    }

    /* ===== LIGHT PRODUCT THEME ===== */
    body {
        background: #f7f8fc;
        color: #1f2937;
    }

    .product-detail {
        min-height: 100vh;
        background: #f7f8fc;
    }

    .product-detail-grid {
        background: #fff;
        border: 1px solid #e7e9f2;
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 18px 45px rgba(31, 41, 55, 0.08);
    }

    .breadcrumb,
    .breadcrumb a {
        color: #6b7280;
    }

    .breadcrumb a:hover {
        color: #667eea;
    }

    .product-info-detail h1 {
        color: #1f2937;
    }

    .product-stock {
        background: #f7f8fc;
        border: 1px solid #e7e9f2;
    }

    .product-size h4,
    .product-color h4,
    .product-description h3 {
        color: #374151;
    }

    .product-description p {
        color: #6b7280;
    }

    .product-meta {
        border-top-color: #e7e9f2;
    }

    .product-meta p {
        color: #6b7280;
    }

    .quantity-selector {
        border-color: #e7e9f2;
        background: #fff;
    }

    .quantity-selector button {
        background: #f7f8fc;
        color: #374151;
    }

    .quantity-selector input {
        color: #1f2937;
    }

    .btn-view-cart {
        border-color: #e7e9f2;
        background: #fff;
        color: #6b7280;
    }

    .btn-view-cart:hover {
        border-color: #667eea;
        color: #667eea;
        background: rgba(102, 126, 234, 0.08);
    }
</style>


</body>
</html>
