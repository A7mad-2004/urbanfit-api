@extends('admin.layout.layout')

@section('title', 'تعديل تصنيف - UrbanFit')
@section('page-title', 'تعديل التصنيف')

@section('content')

<div class="form-container" data-aos="fade-up">
    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <!-- اسم التصنيف -->
            <div class="form-group full-width">
                <label>اسم التصنيف <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" placeholder="أدخل اسم التصنيف" required>
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- الصورة الحالية -->
            <div class="form-group full-width">
                <label>الصورة الحالية</label>
                @if($category->image)
                    <div class="current-image">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                        <p>{{ $category->image }}</p>
                    </div>
                @else
                    <p class="no-image-text">لا توجد صورة لهذا التصنيف</p>
                @endif
            </div>

            <!-- رفع صورة جديدة -->
            <div class="form-group full-width">
                <label>تغيير الصورة</label>
                <div class="file-upload" id="fileUpload">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>اسحب الصورة هنا أو اضغط للاختيار</p>
                    <input type="file" name="image" accept="image/*" id="imageInput">
                </div>
                <div id="imagePreview"></div>
                <small class="helper-text">اتركه فارغاً إذا لا تريد تغيير الصورة</small>
                @error('image')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('categories.index') }}" class="btn-cancel">إلغاء</a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> تحديث التصنيف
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

    .helper-text {
        color: #9ca3af;
        font-size: 0.8rem;
        margin-top: 5px;
        display: block;
    }

    .current-image {
        background: #f7f8fc;
        border: 1px solid #e7e9f2;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .current-image img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e7e9f2;
    }

    .current-image p {
        color: #6b7280;
        font-size: 0.85rem;
        word-break: break-all;
    }

    .no-image-text {
        color: #9ca3af;
        padding: 15px;
        background: #f7f8fc;
        border-radius: 12px;
        border: 1px dashed #d1d5db;
    }

    #imagePreview {
        margin-top: 15px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    #imagePreview img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e7e9f2;
    }
</style>

@push('scripts')
<script>
    // معاينة الصورة الجديدة
    document.getElementById('imageInput')?.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const img = document.createElement('img');
                img.src = event.target.result;
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection
