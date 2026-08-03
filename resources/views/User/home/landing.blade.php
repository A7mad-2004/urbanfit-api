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

<body class="landing-page">

    <!-- ========== SCROLL PROGRESS ========== -->
    <div class="scroll-progress" id="scrollProgress"></div>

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
                        <a href="{{ route('profile.edit') }}" class="profile-icon" title="حسابي">
                            <i class="fas fa-user"></i>
                        </a>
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

    <!-- ========== 3D SHIRT SHOWCASE (own section, before the landing hero) ========== -->
    <section class="showcase-section" id="showcase3d">
        <div class="showcase-bg">
            <div class="orb orb1"></div>
            <div class="orb orb2"></div>
            <div class="showcase-flow" aria-hidden="true">
                @for ($i = 0; $i < 18; $i++)
                    @php $left = ($i * 57) % 100; @endphp
                    <span class="flow-line" style="left:{{ $left }}%;"></span>
                @endfor
            </div>
        </div>

        <div class="container showcase-container">
            <div class="showcase-heading" data-aos="fade-up">
                <span class="showcase-eyebrow">استكشف بالتفصيل</span>
                <h2 class="section-title">تفاصيل تستحق النظر</h2>
                <p class="section-subtitle">مرّر للأسفل لتكتشف كل ميزة في تصميمنا</p>
            </div>

            <div class="showcase-stage" id="showcaseStage">
                <div class="showcase-canvas-wrap">
                    <canvas id="shirtCanvas"></canvas>
                </div>

                <div class="showcase-points" id="showcasePoints">
                    <div class="showcase-point" id="featurePoint-0"><span class="point-dot"></span></div>
                    <div class="showcase-point" id="featurePoint-1"><span class="point-dot"></span></div>
                    <div class="showcase-point" id="featurePoint-2"><span class="point-dot"></span></div>
                    <div class="showcase-point" id="featurePoint-3"><span class="point-dot"></span></div>
                </div>

                <div class="showcase-info-panel" id="showcaseInfoPanel">
                    <div class="info-slide" id="featureSlide-0">
                        <span class="info-slide-index">01</span>
                        <h4>خامة قطنية ناعمة</h4>
                        <p>ملمس مريح وناعم يدوم طوال اليوم</p>
                    </div>
                    <div class="info-slide" id="featureSlide-1">
                        <span class="info-slide-index">02</span>
                        <h4>تصميم عصري أنيق</h4>
                        <p>قصّة عصرية تناسب كل الإطلالات</p>
                    </div>
                    <div class="info-slide" id="featureSlide-2">
                        <span class="info-slide-index">03</span>
                        <h4>ألوان صيفية زاهية</h4>
                        <p>تشكيلة ألوان مستوحاة من صيف نابض بالحياة</p>
                    </div>
                    <div class="info-slide" id="featureSlide-3">
                        <span class="info-slide-index">04</span>
                        <h4>جودة عالية بسعر مناسب</h4>
                        <p>خامات متينة دون أن تثقل ميزانيتك</p>
                    </div>
                </div>

                <div class="showcase-progress">
                    <svg viewBox="0 0 100 100" class="progress-ring">
                        <circle class="progress-ring__bg" cx="50" cy="50" r="42"></circle>
                        <circle class="progress-ring__fill" id="showcaseRingFill" cx="50" cy="50" r="42"></circle>
                    </svg>
                    <span class="progress-ring__label" id="showcaseRingLabel">0%</span>
                </div>
            </div>
        </div>

        <a href="#hero" class="scroll-cue" aria-label="مرر للأسفل"><i class="fas fa-chevron-down"></i></a>
    </section>

    <!-- ========== HERO ========== -->
    <section class="hero" id="hero">
        <div class="hero-bg" id="heroBg">
            <div class="orb orb1"></div>
            <div class="orb orb2"></div>
            <div class="hero-particles" aria-hidden="true">
                @for ($i = 0; $i < 18; $i++)
                    @php
                        $left = ($i * 53) % 100;
                        $delay = round(fmod($i * 0.37, 6), 2);
                        $duration = 6 + ($i % 5) * 1.4;
                        $size = 3 + ($i % 4) * 2;
                    @endphp
                    <span class="particle" style="left:{{ $left }}%; animation-delay:{{ $delay }}s; animation-duration:{{ $duration }}s; width:{{ $size }}px; height:{{ $size }}px;"></span>
                @endfor
            </div>
        </div>
        <div class="cursor-glow" id="heroCursorGlow"></div>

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
                    <a href="{{ route('shop') }}" class="btn-primary"><i class="fas fa-shopping-bag"></i> تسوق الآن</a>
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

        <a href="#features" class="scroll-cue" aria-label="مرر للأسفل"><i class="fas fa-chevron-down"></i></a>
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
                <article class="product-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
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

    <!-- ========== BACK TO TOP ========== -->
    <button id="backToTop" class="back-to-top" aria-label="العودة للأعلى"><i class="fas fa-arrow-up"></i></button>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- ===== 3D SHOWCASE LIBS (Three.js + GSAP + ScrollTrigger) ===== -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>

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

        // ===== SCROLL PROGRESS BAR =====
        const scrollProgress = document.getElementById('scrollProgress');
        window.addEventListener('scroll', function() {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
            scrollProgress.style.width = pct + '%';
        });

        // ===== HERO CURSOR GLOW + PARALLAX ORBS =====
        const heroSection = document.getElementById('hero');
        const heroBg = document.getElementById('heroBg');
        const cursorGlow = document.getElementById('heroCursorGlow');

        if (heroSection && heroBg && cursorGlow) {
            heroSection.addEventListener('mousemove', function(e) {
                const rect = heroSection.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                cursorGlow.style.opacity = '1';
                cursorGlow.style.left = x + 'px';
                cursorGlow.style.top = y + 'px';

                const relX = (x / rect.width) - 0.5;
                const relY = (y / rect.height) - 0.5;
                heroBg.style.transform = `translate(${relX * 40}px, ${relY * 40}px)`;
            });

            heroSection.addEventListener('mouseleave', function() {
                cursorGlow.style.opacity = '0';
                heroBg.style.transform = 'translate(0, 0)';
            });
        }

        // ===== FEATURE CARD 3D TILT =====
        document.querySelectorAll('.feature-card').forEach(function(card) {
            card.addEventListener('mousemove', function(e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rotateX = ((y - rect.height / 2) / (rect.height / 2)) * -8;
                const rotateY = ((x - rect.width / 2) / (rect.width / 2)) * 8;
                card.style.transform = `perspective(700px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
            });

            card.addEventListener('mouseleave', function() {
                card.style.transform = '';
            });
        });

        // ===== BACK TO TOP =====
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

    <!-- ===== 3D SHIRT SHOWCASE (Three.js + GSAP ScrollTrigger) ===== -->
    <script>
    (function() {
        if (typeof THREE === 'undefined' || typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
            console.warn('UrbanFit 3D showcase: THREE/GSAP/ScrollTrigger failed to load, skipping.');
            return;
        }
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return; // respect reduced-motion users: skip the scroll-jacked 3D sequence entirely
        }

        gsap.registerPlugin(ScrollTrigger);

        const section = document.getElementById('showcase3d');
        const wrapper = document.getElementById('showcaseStage');
        const canvas = document.getElementById('shirtCanvas');
        const ringFill = document.getElementById('showcaseRingFill');
        const ringLabel = document.getElementById('showcaseRingLabel');
        if (!section || !wrapper || !canvas) return;

        const RING_CIRCUMFERENCE = 2 * Math.PI * 42;
        if (ringFill) {
            ringFill.style.strokeDasharray = RING_CIRCUMFERENCE;
            ringFill.style.strokeDashoffset = RING_CIRCUMFERENCE;
        }

        function updateProgress(progress) {
            if (ringFill) {
                ringFill.style.strokeDashoffset = RING_CIRCUMFERENCE * (1 - progress);
            }
            if (ringLabel) {
                ringLabel.textContent = Math.round(progress * 100) + '%';
            }
        }

        // ----- background "flow lines": position/opacity are a pure function of scroll
        // progress (not a timed CSS loop), so they only move exactly while — and in the
        // exact direction — the user is scrolling, and reverse instantly on scroll-up -----
        const flowBgEl = section.querySelector('.showcase-bg');
        const flowLineEls = Array.from(section.querySelectorAll('.flow-line'));
        const flowPhaseOffsets = flowLineEls.map((_, i) => i / flowLineEls.length);
        const FLOW_LINE_H = 150;
        const FLOW_CYCLES = 3; // how many times each line loops top-to-bottom across the whole sequence

        function updateFlowLines(progress) {
            if (!flowLineEls.length || !flowBgEl) return;
            const bgH = flowBgEl.getBoundingClientRect().height || 500;
            const travel = bgH + FLOW_LINE_H * 2;
            flowLineEls.forEach(function(el, i) {
                let phase = (progress * FLOW_CYCLES + flowPhaseOffsets[i]) % 1;
                if (phase < 0) phase += 1;
                const y = phase * travel - FLOW_LINE_H;
                let opacity = 0.9;
                if (phase < 0.1) opacity *= phase / 0.1;
                if (phase > 0.85) opacity *= (1 - phase) / 0.15;
                el.style.transform = 'translateY(' + y + 'px)';
                el.style.opacity = Math.max(opacity, 0).toFixed(2);
            });
        }

        // ----- feature anchor points (local shape-space coords on the shirt) -----
        const FEATURES = [
            { anchor: new THREE.Vector3(0, -0.2, 0.42) },   // خامة قطنية ناعمة - lower chest
            { anchor: new THREE.Vector3(0, 0.86, 0.42) },   // تصميم عصري أنيق - collar
            { anchor: new THREE.Vector3(1.85, 0.55, 0.38) }, // ألوان صيفية زاهية - sleeve
            { anchor: new THREE.Vector3(0, -1.25, 0.42) },  // جودة عالية بسعر مناسب - hem
        ];

        const dotEls = FEATURES.map((_, i) => document.querySelector('#featurePoint-' + i + ' .point-dot'));
        const boxEls = FEATURES.map((_, i) => document.getElementById('featureSlide-' + i));
        const pointEls = FEATURES.map((_, i) => document.getElementById('featurePoint-' + i));
        const infoPanelEl = document.getElementById('showcaseInfoPanel');
        const panelAnchor = new THREE.Vector3();

        // ----- scene setup -----
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);

        const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

        const SHAPE_HALF_HEIGHT = 1.35;
        const SHAPE_TRAVEL_X = 1.1; // how far the shirt sways left/right while scrolling
        const SHAPE_HALF_WIDTH = 2.15 + SHAPE_TRAVEL_X; // wider now: the polo's boxy sleeves reach further out

        function sizeRenderer() {
            const rect = wrapper.getBoundingClientRect();
            const w = Math.max(rect.width, 1);
            const h = Math.max(rect.height, 1);
            renderer.setSize(w, h, false);

            const aspect = w / h;
            camera.aspect = aspect;

            const vFov = THREE.MathUtils.degToRad(camera.fov);
            const distForHeight = SHAPE_HALF_HEIGHT / Math.tan(vFov / 2);
            const distForWidth = SHAPE_HALF_WIDTH / (Math.tan(vFov / 2) * aspect);
            const dist = Math.max(distForHeight, distForWidth) * 1.15;

            camera.position.set(0, -0.1, dist);
            camera.lookAt(0, -0.1, 0);
            camera.updateProjectionMatrix();
        }
        sizeRenderer();

        // ----- lights -----
        scene.add(new THREE.AmbientLight(0xffffff, 0.7));
        const keyLight = new THREE.DirectionalLight(0xffffff, 0.9);
        keyLight.position.set(3, 5, 4);
        scene.add(keyLight);
        const rimLight = new THREE.DirectionalLight(0x667eea, 0.8);
        rimLight.position.set(-4, -2, -3);
        scene.add(rimLight);

        // ----- procedural oversized polo silhouette (modeled after the reference photo:
        // black body, white contrast collar + placket, two chest logo decals) -----
        function createShirtShape() {
            const s = new THREE.Shape();
            s.moveTo(-1.1, -1.3);
            s.lineTo(1.1, -1.3);
            s.lineTo(1.1, 0.55);
            s.lineTo(2.05, 0.75);
            s.lineTo(2.05, 0.35);
            s.lineTo(1.15, 0.15);
            s.lineTo(1.15, 0.95);
            s.quadraticCurveTo(0.55, 1.15, 0.32, 0.85);
            s.quadraticCurveTo(0, 0.62, -0.32, 0.85);
            s.quadraticCurveTo(-0.55, 1.15, -1.15, 0.95);
            s.lineTo(-1.15, 0.15);
            s.lineTo(-2.05, 0.35);
            s.lineTo(-2.05, 0.75);
            s.lineTo(-1.1, 0.55);
            s.lineTo(-1.1, -1.3);
            return s;
        }

        const shirtGeometry = new THREE.ExtrudeGeometry(createShirtShape(), {
            depth: 0.32,
            bevelEnabled: true,
            bevelThickness: 0.06,
            bevelSize: 0.05,
            bevelSegments: 3,
            curveSegments: 24,
        });
        const shirtMaterial = new THREE.MeshStandardMaterial({ color: 0x161616, roughness: 0.7, metalness: 0.04 });
        const shirtMesh = new THREE.Mesh(shirtGeometry, shirtMaterial);

        // open polo collar: two mirrored lapel points sitting at the neckline
        function createLapelShape() {
            const s = new THREE.Shape();
            s.moveTo(0, 0);
            s.lineTo(0.4, -0.08);
            s.lineTo(0.46, -0.38);
            s.lineTo(0.08, -0.24);
            s.closePath();
            return s;
        }
        const lapelGeometry = new THREE.ExtrudeGeometry(createLapelShape(), {
            depth: 0.05,
            bevelEnabled: false,
            curveSegments: 12,
        });
        const collarMaterial = new THREE.MeshStandardMaterial({ color: 0xf2f2f0, roughness: 0.6 });

        const rightLapel = new THREE.Mesh(lapelGeometry, collarMaterial);
        rightLapel.position.set(0.16, 0.86, 0.4);
        rightLapel.rotation.z = -0.12;

        const leftLapel = new THREE.Mesh(lapelGeometry, collarMaterial);
        leftLapel.position.set(-0.16, 0.86, 0.4);
        leftLapel.rotation.z = Math.PI + 0.12;
        leftLapel.scale.x = -1;

        // placket + buttons
        const placketMesh = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.5, 0.04), collarMaterial);
        placketMesh.position.set(0, 0.55, 0.42);

        const buttonMaterial = new THREE.MeshStandardMaterial({ color: 0x2a2a2a, roughness: 0.4 });
        const button1 = new THREE.Mesh(new THREE.CircleGeometry(0.025, 12), buttonMaterial);
        button1.position.set(0, 0.68, 0.445);
        const button2 = new THREE.Mesh(new THREE.CircleGeometry(0.025, 12), buttonMaterial);
        button2.position.set(0, 0.5, 0.445);

        // ----- chest logo decals, drawn on canvas textures like the reference photo -----
        function makeLogoTexture(draw, w, h) {
            const c = document.createElement('canvas');
            c.width = w;
            c.height = h;
            draw(c.getContext('2d'), w, h);
            const tex = new THREE.CanvasTexture(c);
            tex.needsUpdate = true;
            return tex;
        }

        function makeLogoMesh(texture, w, h) {
            const mat = new THREE.MeshBasicMaterial({ map: texture, transparent: true, depthWrite: false });
            return new THREE.Mesh(new THREE.PlaneGeometry(w, h), mat);
        }

        const driftTexture = makeLogoTexture(function(ctx, w, h) {
            ctx.clearRect(0, 0, w, h);
            ctx.fillStyle = '#f2f2f0';
            ctx.font = 'italic 700 42px Georgia, serif';
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'left';
            ctx.fillText('Drift!', 8, h / 2);
        }, 260, 90);

        const worldTexture = makeLogoTexture(function(ctx, w, h) {
            ctx.clearRect(0, 0, w, h);
            ctx.strokeStyle = '#f2f2f0';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(w / 2, 32, 22, 0, Math.PI * 2);
            ctx.stroke();
            ctx.beginPath();
            ctx.ellipse(w / 2, 32, 22, 9, 0, 0, Math.PI * 2);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(w / 2, 10);
            ctx.lineTo(w / 2, 54);
            ctx.stroke();
            ctx.fillStyle = '#f2f2f0';
            ctx.font = '700 18px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('TRAPPED WORLD', w / 2, 78);
        }, 260, 100);

        const driftLogo = makeLogoMesh(driftTexture, 0.5, 0.17);
        driftLogo.position.set(-0.6, 0.12, 0.43);

        const worldLogo = makeLogoMesh(worldTexture, 0.42, 0.16);
        worldLogo.position.set(0.5, 0.15, 0.43);

        const shirtGroup = new THREE.Group();
        shirtGroup.add(shirtMesh, rightLapel, leftLapel, placketMesh, button1, button2, driftLogo, worldLogo);
        scene.add(shirtGroup);

        // ----- ambient particles behind the shirt -----
        const particleCount = window.innerWidth < 600 ? 120 : 260;
        const particlePositions = new Float32Array(particleCount * 3);
        for (let i = 0; i < particleCount; i++) {
            particlePositions[i * 3] = (Math.random() - 0.5) * 9;
            particlePositions[i * 3 + 1] = (Math.random() - 0.5) * 7;
            particlePositions[i * 3 + 2] = -2 - Math.random() * 4;
        }
        const particleGeometry = new THREE.BufferGeometry();
        particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
        const particleMaterial = new THREE.PointsMaterial({
            color: 0x667eea,
            size: 0.045,
            transparent: true,
            opacity: 0.55,
            depthWrite: false,
        });
        const particles = new THREE.Points(particleGeometry, particleMaterial);
        scene.add(particles);

        // ----- project 3D anchor points to 2D screen coords each frame -----
        function updateMarkerPositions() {
            shirtGroup.updateMatrixWorld(true);
            const rect = wrapper.getBoundingClientRect();
            FEATURES.forEach((f, i) => {
                const pos = f.anchor.clone().applyMatrix4(shirtGroup.matrixWorld);
                pos.project(camera);
                const x = (pos.x * 0.5 + 0.5) * rect.width;
                const y = (-pos.y * 0.5 + 0.5) * rect.height;
                const el = pointEls[i];
                if (el) {
                    el.style.left = x + 'px';
                    el.style.top = y + 'px';
                }
            });
        }

        // ----- keep the info panel tracking the model's left/right sway -----
        const PANEL_WIDTH = 260;
        const PANEL_GAP = 36;

        function updatePanelPosition() {
            if (!infoPanelEl) return;
            if (window.innerWidth <= 900) {
                infoPanelEl.style.left = ''; // let the mobile CSS (bottom bar) take over
                return;
            }
            const rect = wrapper.getBoundingClientRect();
            panelAnchor.set(shirtGroup.position.x, -0.1, 0);
            const pos = panelAnchor.clone().project(camera);
            const modelScreenX = (pos.x * 0.5 + 0.5) * rect.width;

            let left = modelScreenX - PANEL_WIDTH - PANEL_GAP;
            left = Math.max(12, Math.min(left, rect.width - PANEL_WIDTH - 12));
            infoPanelEl.style.left = left + 'px';
        }

        function renderLoop() {
            requestAnimationFrame(renderLoop);
            particles.rotation.y += 0.0009;
            particles.rotation.x += 0.0003;
            updateMarkerPositions();
            updatePanelPosition();
            renderer.render(scene, camera);
        }
        renderLoop();

        window.addEventListener('resize', function() {
            sizeRenderer();
            ScrollTrigger.refresh();
        });

        // ----- scroll-driven rotation + staggered feature reveals -----
        // NOTE: shirtGroup.rotation.y is ONLY ever changed by this scrubbed timeline,
        // so the model stays perfectly still until the user actually scrolls.
        updateFlowLines(0);
        gsap.set([dotEls, boxEls], { opacity: 0 });
        gsap.set(boxEls, { y: 10 });

        const tl = gsap.timeline({
            defaults: { ease: 'none' },
            scrollTrigger: {
                trigger: '#showcase3d',
                start: 'top top',
                end: () => '+=' + Math.round(window.innerHeight * 2.4),
                scrub: 1,
                pin: true,
                anticipatePin: 1,
                invalidateOnRefresh: true,
                onUpdate: function(self) {
                    updateProgress(self.progress);
                    updateFlowLines(self.progress);
                },
                onToggle: function(self) {
                    section.classList.toggle('is-active', self.isActive);
                    const bar = document.getElementById('scrollProgress');
                    if (bar) bar.classList.toggle('is-hidden', self.isActive);
                },
            },
        });

        tl.to(shirtGroup.rotation, { y: Math.PI * 2, duration: 10 }, 0);

        // sways left/right while scrolling, on top of the rotation
        tl.to(shirtGroup.position, { x: -SHAPE_TRAVEL_X, duration: 3.3, ease: 'sine.inOut' }, 0);
        tl.to(shirtGroup.position, { x: SHAPE_TRAVEL_X, duration: 3.4, ease: 'sine.inOut' }, 3.3);
        tl.to(shirtGroup.position, { x: 0, duration: 3.3, ease: 'sine.inOut' }, 6.7);

        const revealAt = [1.0, 3.2, 5.4, 7.6];
        FEATURES.forEach((_, i) => {
            const start = revealAt[i];
            tl.to(dotEls[i], { opacity: 1, duration: 0.5 }, start)
              .to(boxEls[i], { opacity: 1, y: 0, duration: 0.5 }, start);

            if (i < FEATURES.length - 1) {
                tl.to(boxEls[i], { opacity: 0, y: -10, duration: 0.5 }, revealAt[i + 1] - 0.6);
            }
        });
    })();
    </script>

    <style>
        @media (min-width: 769px) {
            #products .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</body>

</html>
