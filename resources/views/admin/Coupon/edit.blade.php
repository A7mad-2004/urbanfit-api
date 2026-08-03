@extends('admin.layout.layout')

@section('title', 'تعديل كوبون - UrbanFit')
@section('page-title', 'تعديل الكوبون')

@section('content')

<div class="form-container" data-aos="fade-up">
    <form action="{{ route('coupons.update', $coupon->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <!-- كود الكوبون -->
            <div class="form-group full-width">
                <label>كود الكوبون <span class="required">*</span></label>
                <input type="text" name="code" value="{{ old('code', $coupon->code) }}" placeholder="مثال: SALE20" required>
                @error('code')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- نسبة الخصم -->
            <div class="form-group">
                <label>نسبة الخصم (%) <span class="required">*</span></label>
                <input type="number" step="0.01" min="0" max="100" name="discount_amount" value="{{ old('discount_amount', $coupon->discount_amount) }}" placeholder="مثال: 20" required>
                @error('discount_amount')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- الحد المسموح للاستخدام -->
            <div class="form-group">
                <label>الحد المسموح للاستخدام <span class="required">*</span></label>
                <input type="number" min="0" name="limited_order" value="{{ old('limited_order', $coupon->limited_order) }}" placeholder="مثال: 100" required>
                @error('limited_order')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- مرات الاستخدام -->
            <div class="form-group">
                <label>مرات الاستخدام حتى الآن</label>
                <input type="text" value="{{ $coupon->used_count }}" disabled>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('coupons.index') }}" class="btn-cancel">إلغاء</a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> تحديث الكوبون
            </button>
        </div>
    </form>
</div>

<style>
    .error {
        color: #f5576c;
        font-size: 0.8rem;
        margin-top: 5px;
        display: block;
    }
</style>

@endsection
