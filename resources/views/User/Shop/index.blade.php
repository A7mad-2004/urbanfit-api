<?php

use Illuminate\Support\Facades\Auth;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المتجر | UrbanFit</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('landing.css') }}">
</head>

<body>

    <!-- ========== HEADER ========== -->
    <header class="header scrolled" id="header">
        <div class="container">
            <nav class="navbar">
                <a href="{{ route('landing') }}" class="logo" style="text-decoration:none;">👟 Urban<span>Fit</span></a>
                <ul class="nav-links">
                    <li><a href="{{ route('landing') }}">الرئيسية</a></li>
                    <li><a href="{{ route('shop') }}" class="active-link">المتجر</a></li>
                    <li><a href="{{ route('landing') }}#features">المميزات</a></li>
                    <li><a href="{{ route('landing') }}#testimonials">آراء العملاء</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="{{ route('cart.index') }}" class="cart-icon" title="السلة">
                        <i class="fas fa-shopping-cart"></i>
                    </a>
                    @if(Auth::check())
                    <a href="{{ route('order.index') }}" class="cart-icon" title="طلباتي">
                        <i class="fas fa-box"></i> طلباتي
                    </a>
                    <a href="{{ route('profile.edit') }}" class="profile-icon" title="حسابي">
                        <i class="fas fa-user"></i>
                    </a>
                    @endif
                    @if(!Auth::check())
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="fas fa-user"></i> تسجيل الدخول
                    </a>
                    <a href="{{ route('register') }}" class="btn-signup">
                        <i class="fas fa-user-plus"></i> إنشاء حساب
                    </a>
                    @else
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                        </button>
                    </form>
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <!-- ========== SHOP HERO ========== -->
    <section class="shop-hero">
        <div class="container">
            <nav class="breadcrumb">
                <a href="{{ route('landing') }}">الرئيسية</a>
                <i class="fas fa-chevron-left"></i>
                <span>المتجر</span>
            </nav>
            <h1 class="shop-title">تسوق <span class="text-gradient">تشكيلتنا</span></h1>
            <p class="shop-subtitle">اكتشف أحدث الملابس والأحذية والإكسسوارات بأفضل الأسعار</p>
        </div>
    </section>

    <!-- ========== TABS ========== -->
    <section class="shop-tabs-section">
        <div class="container">
            <div class="shop-tabs">
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'all']) }}" class="shop-tab @if($tab === 'all') active @endif">
                    <i class="fas fa-th-large"></i> كل المنتجات
                </a>
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'bestsellers']) }}" class="shop-tab @if($tab === 'bestsellers') active @endif">
                    <i class="fas fa-fire"></i> الأكثر مبيعاً
                </a>
                <a href="{{ request()->fullUrlWithQuery(['tab' => 'featured']) }}" class="shop-tab @if($tab === 'featured') active @endif">
                    <i class="fas fa-star"></i> موصى به
                </a>
            </div>
        </div>
    </section>

    <!-- ========== FILTERS ========== -->
    <section class="shop-filters">
        <div class="container">
            <form action="{{ route('shop') }}" method="GET" class="filters-bar">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div class="filter-search">
                    <i class="fas fa-search"></i>
                    <input type="text" name="name" value="{{ $name }}" placeholder="ابحث عن منتج..." onchange="this.form.submit()">
                </div>

                <select name="category_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">كل التصنيفات</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($category_id == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" class="filter-select" onchange="this.form.submit()">
                    <option value="latest" @selected($sort === 'latest')>الأحدث</option>
                    <option value="asc" @selected($sort === 'asc')>السعر: من الأقل للأعلى</option>
                    <option value="desc" @selected($sort === 'desc')>السعر: من الأعلى للأقل</option>
                </select>

                <button type="submit" class="btn-primary filter-submit">
                    <i class="fas fa-filter"></i> تصفية
                </button>

                @if($name || $category_id || $sort !== 'latest' || $tab !== 'all')
                    <a href="{{ route('shop') }}" class="filter-reset">
                        <i class="fas fa-times"></i> إعادة تعيين
                    </a>
                @endif
            </form>
        </div>
    </section>

    <!-- ========== PRODUCTS ========== -->
    <section class="products shop-products">
        <div class="container">
            @if($products->count() > 0)
                <p class="shop-results-count">{{ $products->count() }} منتج متوفر</p>

                <div class="products-grid">
                    @foreach($products as $product)
                        <article class="product-card" data-aos="fade-up">
                            <div class="product-image">
                                @if($product->quantity <= 0)
                                    <span class="product-badge sale">نفذ من المخزون</span>
                                @elseif($product->is_featured)
                                    <span class="product-badge"><i class="fas fa-star"></i>  </span>
                                @endif

                                @if($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <i class="fas fa-image" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="product-info">
                                @if($product->category)
                                    <div class="product-category">{{ $product->category->name }}</div>
                                @endif
                                <h4>{{ $product->name }}</h4>
                                <div class="product-price">{{ number_format($product->price, 2) }} شيكل</div>
                                @if($product->size)
                                    <div class="product-size">المقاس: {{ $product->size }}</div>
                                @endif
                                <br>
                                <a class="btn-cart" href="{{ route('Product.show.user', $product->id) }}">تفاصيل</a>
                            </div>
                        </article>
                    @endforeach
                </div>
         

            @else
                <div class="shop-empty">
                    <i class="fas fa-box-open"></i>
                    <h3>لا توجد منتجات مطابقة</h3>
                    <p>جرّب تعديل كلمة البحث أو إزالة الفلاتر</p>
                    <a href="{{ route('shop') }}" class="btn-primary">
                        <i class="fas fa-arrow-rotate-right"></i> عرض كل المنتجات
                    </a>
                </div>
            @endif
        </div>
           <div class="pagination-wrapper">
            {{ $products->links() }}
           </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-socials">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
            <p>© 2026 UrbanFit. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true,
            offset: 80
        });
    </script>
    <style>
        /* ===== NAV ACTIVE LINK ===== */
        .nav-links a.active-link {
            color: #fff;
        }

        .nav-links a.active-link::after {
            width: 100%;
        }

        /* ===== SHOP HERO ===== */
        .shop-hero {
            padding: 150px 0 40px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.85rem;
            margin-bottom: 20px;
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

        .shop-title {
            font-size: 2.4rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .shop-subtitle {
            color: rgba(255, 255, 255, 0.5);
            font-size: 1.05rem;
        }

        /* ===== TABS ===== */
        .shop-tabs-section {
            padding-bottom: 15px;
        }

        .shop-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .shop-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.3s;
        }

        .shop-tab:hover {
            border-color: #667eea;
            color: #fff;
        }

        .shop-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: transparent;
            color: #fff;
        }

        /* ===== FILTERS ===== */
        .shop-filters {
            padding-bottom: 20px;
        }

        .filters-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 20px;
        }

        .filter-search {
            position: relative;
            flex: 1 1 240px;
        }

        .filter-search i {
            position: absolute;
            top: 50%;
            right: 18px;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.3);
        }

        .filter-search input {
            width: 100%;
            padding: 14px 45px 14px 18px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            transition: 0.3s;
        }

        .filter-search input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .filter-search input:focus {
            border-color: #667eea;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }

        .filter-select {
            padding: 14px 18px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            font-size: 0.9rem;
            font-family: inherit;
            outline: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-select:focus {
            border-color: #667eea;
        }

        .filter-select option {
            background: #0a0a0f;
            color: #fff;
        }

        .filter-submit {
            padding: 13px 28px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .filter-reset {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .filter-reset:hover {
            color: #f5576c;
        }

        /* ===== PRODUCTS ===== */
        .shop-products {
            padding-top: 30px;
        }

        @media (min-width: 769px) {
            .shop-products .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .shop-results-count {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .product-category {
            color: #667eea;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .product-size {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.8rem;
            margin-top: 4px;
        }

        /* ===== EMPTY STATE ===== */
        .shop-empty {
            text-align: center;
            padding: 80px 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
        }

        .shop-empty i {
            font-size: 3rem;
            color: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .shop-empty h3 {
            font-size: 1.3rem;
            margin-bottom: 8px;
        }

        .shop-empty p {
            color: rgba(255, 255, 255, 0.4);
            margin-bottom: 25px;
        }

        /* ===== PAGINATION ===== */
        .pagination-wrapper {
            margin-top: 50px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav {
            width: 100%;
        }

        .pagination-wrapper nav > div:first-child {
            display: none;
        }

        .pagination-wrapper nav > div:last-child {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .pagination-wrapper nav p {
            display: none;
        }

        .pagination-wrapper nav span.inline-flex {
            display: inline-flex;
            gap: 8px;
        }

        .pagination-wrapper nav a[class*="items-center"],
        .pagination-wrapper nav span[class*="items-center"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
        }

        .pagination-wrapper nav a[class*="items-center"]:hover {
            background: rgba(102, 126, 234, 0.15);
            border-color: #667eea;
            color: #fff;
        }

        .pagination-wrapper nav span[aria-current] span[class*="items-center"] {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            border-color: transparent;
        }

        .pagination-wrapper nav span[aria-disabled] span[class*="items-center"] {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .pagination-wrapper nav svg {
            width: 16px;
            height: 16px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .shop-hero {
                padding: 130px 0 30px;
            }

            .shop-title {
                font-size: 1.9rem;
            }

            .filters-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-submit {
                justify-content: center;
            }

            .filter-reset {
                justify-content: center;
            }

            .pagination-wrapper nav > div:last-child {
                flex-direction: column;
                text-align: center;
            }
        }

        /* ===== LIGHT SHOP THEME ===== */
        body {
            background: #f7f8fc;
            color: #1f2937;
        }

        .header,
        .header.scrolled {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e7e9f2;
            box-shadow: 0 2px 15px rgba(31, 41, 55, 0.04);
        }

        .nav-links a {
            color: #4b5563;
        }

        .nav-links a:hover,
        .nav-links a.active-link {
            color: #1f2937;
        }

        .btn-login {
            border-color: #e7e9f2;
            color: #1f2937;
        }

        .btn-login:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .cart-icon {
            color: #1f2937;
        }

        .cart-icon:hover {
            color: #667eea;
        }

        .profile-icon {
            background: rgba(31,41,55,0.06);
            color: #1f2937;
        }

        .profile-icon:hover {
            background: #667eea;
            color: #fff;
        }

        .breadcrumb,
        .breadcrumb a {
            color: #6b7280;
        }

        .breadcrumb a:hover {
            color: #667eea;
        }

        .shop-subtitle {
            color: #6b7280;
        }

        .shop-tab {
            background: #fff;
            border-color: #e7e9f2;
            color: #6b7280;
        }

        .shop-tab:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .shop-tab.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: transparent;
            color: #fff;
        }

        .filters-bar {
            background: #fff;
            border: 1px solid #e7e9f2;
            box-shadow: 0 4px 15px rgba(31, 41, 55, 0.03);
        }

        .filter-search i {
            color: #9ca3af;
        }

        .filter-search input,
        .filter-select {
            border-color: #e7e9f2;
            background: #f7f8fc;
            color: #1f2937;
        }

        .filter-search input::placeholder {
            color: #9ca3af;
        }

        .filter-search input:focus,
        .filter-select:focus {
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.12);
        }

        .filter-select option {
            background: #fff;
            color: #1f2937;
        }

        .filter-reset {
            color: #9ca3af;
        }

        .filter-reset:hover {
            color: #f5576c;
        }

        .shop-results-count {
            color: #6b7280;
        }

        .product-size {
            color: #9ca3af;
        }

        .product-card {
            background: #fff;
            border: 1px solid #e7e9f2;
            box-shadow: 0 4px 15px rgba(31, 41, 55, 0.03);
        }

        .product-card:hover {
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 15px 35px rgba(31, 41, 55, 0.08);
        }

        .product-image {
            background: #f7f8fc;
            color: #d1d5db;
        }

        .product-info h4 {
            color: #1f2937;
        }

        .btn-cart {
            background: rgba(102, 126, 234, 0.1);
            color: #4c51bf;
        }

        .btn-cart:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
        }

        .shop-empty {
            background: #fff;
            border: 1px solid #e7e9f2;
        }

        .shop-empty i {
            color: #d1d5db;
        }

        .shop-empty h3 {
            color: #1f2937;
        }

        .shop-empty p {
            color: #6b7280;
        }

        .pagination-wrapper nav a[class*="items-center"],
        .pagination-wrapper nav span[class*="items-center"] {
            background: #fff;
            border: 1px solid #e7e9f2;
            color: #6b7280;
        }

        .pagination-wrapper nav a[class*="items-center"]:hover {
            background: #f7f8fc;
            border-color: #667eea;
            color: #667eea;
        }

        .footer {
            border-top-color: #e7e9f2;
            color: #9ca3af;
        }

        .footer-socials a {
            color: #d1d5db;
        }

        .footer-socials a:hover {
            color: #667eea;
        }
    </style>

</body>

</html>
