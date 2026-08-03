<?php

use Illuminate\Support\Facades\Auth;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UrbanFit | متجر الأناقة</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Swiper JS (للكاروسيل) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('landing.css') }}">

</head>

<body>

    <!-- ========== HEADER ========== -->
    <header class="header" id="header">
        <div class="container">
            <nav class="navbar">
                <div class="logo">👟 Urban<span>Fit</span></div>
                <ul class="nav-links">
                    <li><a href="#hero">الرئيسية</a></li>
                    <!-- <li><a href="#hero">{{ $user->name ?? 'الضيف' }}</a></li> -->
                    <li><a href="#features">المميزات</a></li>
                    <li><a href="#products">المنتجات</a></li>
                    <li><a href="{{ route('shop') }}">المتجر</a></li>
                    <li><a href="#testimonials">آراء العملاء</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="{{ route('cart.index') }}" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </a>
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

    <!-- ========== HERO ========== -->
    <section class="hero" id="hero">
        <div class="hero-bg">
            <div class="orb orb1"></div>
            <div class="orb orb2"></div>
        </div>

        <div class="container hero-content">
            <div class="hero-text" data-aos="fade-up">
                <div class="hero-badge"><i class="fas fa-sparkles"></i> أحدث التشكيلات الشبابية</div>
                <h1 class="hero-title">
                    اكتشف أناقتك مع<br><span class="gradient">UrbanFit</span>
                </h1>
                <p class="hero-desc">
                    تشكيلة مميزة من الملابس والأحذية والإكسسوارات بأحدث الصيحات العالمية.
                </p>
                <div class="hero-buttons">
                    <a href="#products" class="btn-primary"><i class="fas fa-shopping-bag"></i> تسوق الآن</a>
                    <a href="#features" class="btn-outline"><i class="fas fa-play-circle"></i> اكتشف المزيد</a>
                </div>
            </div>


            <div class="hero-image" data-aos="fade-left">
                <div class="hero-card">
                    <div class="hero-card-icon"><i class="fas fa-truck"></i></div>
                    <div>
                        <h4>توصيل مجاني</h4>
                        <p>للطلبات فوق 250 شيكل</p>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-icon"><i class="fas fa-tag"></i></div>
                    <div>
                        <h4>شيكل 20 </h4>
                        <p>على أول طلب</p>
                    </div>
                </div>
                <div class="floating-icon"><i class="fas fa-shoe-prints"></i></div>
                <div class="floating-icon"><i class="fas fa-crown"></i></div>
            </div>
        </div>
    </section>

    <!-- ========== FEATURES ========== -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">لماذا UrbanFit؟</h2>
            <p class="section-subtitle" data-aos="fade-up">نقدم لك تجربة تسوق فريدة</p>

            <div class="features-grid">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-tshirt"></i>
                    <h3>أكثر من 200 منتج</h3>
                    <p>تشكيلة متنوعة من أحدث الصيحات</p>
                    <div class="feature-number"><span class="counter" data-target="500">0</span>+</div>
                </div>

                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-truck-fast"></i>
                    <h3>شحن سريع</h3>
                    <p>توصيل خلال 2-3 أيام</p>
                    <div class="feature-number"><span class="counter" data-target="99">0</span>%</div>
                </div>

                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-shield-halved"></i>
                    <h3>دفع آمن</h3>
                    <p>طرق دفع متعددة ومأمونة</p>
                    <div class="feature-number"><span class="counter" data-target="100">0</span>%</div>
                </div>

                <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                    <i class="fas fa-star"></i>
                    <h3>جودة عالية</h3>
                    <p>منتجات أصلية بضمان الجودة</p>
                    <div class="feature-number"><span class="counter" data-target="4.8">0</span>★</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== PRODUCTS ========== -->

    <section class="products" id="products">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">منتجات مميزة</h2>
            <p class="section-subtitle" data-aos="fade-up">أحدث وأفضل المنتجات التي نقدمها لك</p>
            <div class="products-grid">
                @foreach($products as $product)
                <article class="product-card">
                    <div class="product-image">
                        @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                        <i class="fas fa-image" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="product-info">
                        <h4>{{ $product->name }}</h4>
                        <div class="product-price">{{ $product->price }}</div>
                        @if($product->size)
                        <div class="product-size">المقاس: {{ $product->size }}</div>
                        @endif
                        <br>

                        <a class="btn-cart" href="{{ route('Product.show.user', $product->id) }}">تفاصيل</a>
                    </div>
                </article>
                @endforeach
            </div>
            <div class="products-cta">
                <a href="{{ route('shop') }}" class="btn-primary">
                    <i class="fas fa-store"></i> عرض جميع المنتجات
                </a>
            </div>
        </div>
    </section>




    <!-- ========== TESTIMONIALS ========== -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">ماذا يقول عملاؤنا؟</h2>
            <p class="section-subtitle" data-aos="fade-up">آراء حقيقية من أشخاص يحبون UrbanFit</p>

            <div class="testimonials-wrapper" data-aos="fade-up">
                <div class="swiper testimonials-slider">
                    <div class="swiper-wrapper">
                        <!-- Testimonial 1 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    أفضل متجر إلكتروني تسوقت منه! المنتجات جودتها عالية والتوصيل سريع جداً. أنصح الجميع بتجربة UrbanFit.
                                </p>
                                <div class="testimonial-author">
                                    <div class="testimonial-avatar">أحمد</div>
                                    <div class="testimonial-info">
                                        <h4>أحمد القوصي</h4>
                                        <p>عميل دائم</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    تشكيلة رائعة وأسعار منافسة. طلبت أكثر من مرة وكانت التجربة ممتازة. شكراً UrbanFit على هذا المتجر المميز.
                                </p>
                                <div class="testimonial-author">
                                    <div class="testimonial-avatar">سارة</div>
                                    <div class="testimonial-info">
                                        <h4>سارة محمد</h4>
                                        <p>مصممة أزياء</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    جودة المنتجات تفوق التوقعات! التعامل مع فريق الدعم كان رائعاً وساعدوني في اختيار المقاس المناسب. تجربة ممتازة.
                                </p>
                                <div class="testimonial-author">
                                    <div class="testimonial-avatar">خالد</div>
                                    <div class="testimonial-info">
                                        <h4>خالد العتيبي</h4>
                                        <p>رياضي محترف</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 4 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    أول مرة أطلب من UrbanFit وما كانت الأخيرة! التصاميم عصرية والخامات ممتازة. أنصح الجميع بالتسوق هنا.
                                </p>
                                <div class="testimonial-author">
                                    <div class="testimonial-avatar">نورة</div>
                                    <div class="testimonial-info">
                                        <h4>نورة الفهد</h4>
                                        <p>مؤثرة أزياء</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 5 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="testimonial-text">
                                    متجر ممتاز جداً! الطلبات تصل في الوقت المحدد والمنتجات كما هي موضحة في الصور. تجربة شراء مريحة وآمنة.
                                </p>
                                <div class="testimonial-author">
                                    <div class="testimonial-avatar">عبدالله</div>
                                    <div class="testimonial-info">
                                        <h4>عبدالله الدوسري</h4>
                                        <p>مدير تسويق</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination & Navigation -->
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        // ===== AOS =====
        AOS.init({
            duration: 900,
            once: true,
            offset: 80
        });

        // ===== HEADER SCROLL =====
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // ===== COUNTER ANIMATION =====
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter');

            counters.forEach(counter => {
                const target = parseFloat(counter.getAttribute('data-target'));
                const isFloat = target % 1 !== 0;
                let current = 0;
                const increment = target / 60;

                const update = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = isFloat ? current.toFixed(1) : Math.floor(current);
                        requestAnimationFrame(update);
                    } else {
                        counter.textContent = isFloat ? target.toFixed(1) : target;
                    }
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            update();
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.5
                });

                observer.observe(counter);
            });
        });

        // ===== SWIPER (TESTIMONIALS CAROUSEL) =====
        const swiper = new Swiper('.testimonials-slider', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            speed: 800,
            slidesPerView: 1,
            spaceBetween: 30,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
            effect: 'slide',
        });
    </script>
</body>

</html>
