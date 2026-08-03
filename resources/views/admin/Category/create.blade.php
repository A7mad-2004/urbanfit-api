@extends('admin.layout.layout')

@section('title', 'إضافة تصنيف - UrbanFit')
@section('page-title', 'إضافة تصنيف جديد')

@section('content')

<div class="form-container" data-aos="fade-up">
    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <!-- اسم التصنيف -->
            <div class="form-group full-width">
                <label>اسم التصنيف <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="أدخل اسم التصنيف" required>
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- صورة التصنيف -->
            <div class="form-group full-width">
                <label>صورة التصنيف</label>
                <div class="file-upload" id="fileUpload">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>اسحب الصورة هنا أو اضغط للاختيار</p>
                    <input type="file" name="image" accept="image/*" id="imageInput">
                </div>
                <div id="imagePreview"></div>
                @error('image')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('categories.index') }}" class="btn-cancel">إلغاء</a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> حفظ التصنيف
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
    // معاينة الصورة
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
