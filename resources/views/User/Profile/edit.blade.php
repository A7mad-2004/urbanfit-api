<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حسابي | UrbanFit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
                    <li><a href="{{ route('shop') }}">المتجر</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="{{ route('cart.index') }}" class="cart-icon" title="السلة">
                        <i class="fas fa-shopping-cart"></i>
                    </a>
                    <a href="{{ route('order.index') }}" class="cart-icon" title="طلباتي">
                        <i class="fas fa-box"></i> طلباتي
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <section class="profile-page">
        <div class="container">
            <!-- Breadcrumb -->
            <nav class="breadcrumb">
                <a href="{{ route('landing') }}">الرئيسية</a>
                <i class="fas fa-chevron-left"></i>
                <span>حسابي</span>
            </nav>

            <div class="profile-header">
                <h1><i class="fas fa-user-circle"></i> حسابي</h1>
                <p class="profile-subtitle">تعديل معلوماتك الشخصية وكلمة المرور</p>
            </div>

            @if(session()->has('success'))
                <div class="alert-success">
                    <i class="fas fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="profile-grid">
                <!-- ===== بيانات الحساب ===== -->
                <div class="profile-card">
                    <h3><i class="fas fa-id-card"></i> البيانات الشخصية</h3>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>الاسم الكامل</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>رقم الهاتف</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="fas fa-check"></i> حفظ التعديلات
                        </button>
                    </form>
                </div>

                <!-- ===== تغيير كلمة المرور ===== -->
                <div class="profile-card">
                    <h3><i class="fas fa-lock"></i> تغيير كلمة المرور</h3>
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>كلمة المرور الحالية</label>
                            <input type="password" name="current_password" placeholder="••••••••" required>
                            @error('current_password')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>كلمة المرور الجديدة</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                            @error('password')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>تأكيد كلمة المرور الجديدة</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="fas fa-key"></i> تغيير كلمة المرور
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</body>
</html>

<style>
    .profile-page {
        padding: 120px 0 60px;
        min-height: 100vh;
        background: #f7f8fc;
    }

    .profile-page .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(31, 41, 55, 0.4);
        font-size: 0.85rem;
        margin-bottom: 25px;
    }

    .profile-page .breadcrumb a {
        color: rgba(31, 41, 55, 0.5);
        transition: 0.3s;
        text-decoration: none;
    }

    .profile-page .breadcrumb a:hover {
        color: #667eea;
    }

    .profile-page .breadcrumb i {
        font-size: 0.6rem;
    }

    .profile-header {
        margin-bottom: 30px;
    }

    .profile-header h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .profile-header h1 i {
        color: #667eea;
    }

    .profile-subtitle {
        color: #6b7280;
        font-size: 1rem;
        margin-top: 5px;
    }

    .alert-success {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(67, 233, 123, 0.1);
        border: 1px solid rgba(67, 233, 123, 0.25);
        color: #1f9d5a;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 25px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e7e9f2;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }

    .profile-card h3 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-card h3 i {
        color: #667eea;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        color: #4b5563;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1.5px solid #e7e9f2;
        background: #f7f8fc;
        color: #1f2937;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-group input:focus {
        border-color: #667eea;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .field-error {
        color: #f5576c;
        font-size: 0.8rem;
        margin-top: 6px;
        font-weight: 600;
    }

    .btn-save {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    @media (max-width: 576px) {
        .profile-header h1 {
            font-size: 1.7rem;
        }
    }
</style>
