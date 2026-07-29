        @extends('admin.layout.layout')

@section('title', 'إضافة منتج - UrbanFit')
@section('page-title', 'إضافة منتج جديد')

@section('content')

<div class="form-container" data-aos="fade-up">
    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">
            <!-- اسم المنتج -->
            <div class="form-group">
                <label>اسم المنتج <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="أدخل اسم المنتج" required>
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- السعر -->
            <div class="form-group">
                <label>السعر <span class="required">*</span></label>
                <input type="number" name="price" step="0.01" value="{{ old('price') }}" placeholder="0" required>
                @error('price')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- المقاس -->
            <div class="form-group">
                <label>المقاس</label>
                <input type="text" name="size" value="{{ old('size') }}" placeholder="مثال: S, M, L أو 42">
                @error('size')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- التصنيف -->
            <div class="form-group">
                <label>التصنيف <span class="required">*</span></label>
                <select name="category_id" required>
                    <option value="">اختر تصنيف</option>
                    @foreach($categories as $category)

                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- الكمية -->
            <div class="form-group">
                <label>الكمية <span class="required">*</span></label>
                <input type="number" name="quantity" value="{{ old('quantity') }}" placeholder="0" required>
                @error('quantity')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- منتج موصى به -->
            <div class="form-group">
                <label>منتج موصى به</label>
                <div class="toggle-group">
                    <label class="toggle">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                        <span class="toggle-label">{{ old('is_featured') ? 'نعم' : 'لا' }}</span>
                    </label>
                </div>
                @error('is_featured')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- الوصف -->
            <div class="form-group full-width">
                <label>الوصف</label>
                <textarea name="description" rows="5" placeholder="أدخل وصف المنتج...">{{ old('description') }}</textarea>
                @error('description')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <!-- الصورة -->
            <div class="form-group full-width">
                <label>صورة المنتج</label>
                <div class="file-upload" id="fileUpload">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p>اسحب الصورة هنا أو اضغط للاختيار</p>
                    <input type="file" name="image_path" accept="image/*" id="imageInput">
                </div>
                <div id="imagePreview"></div>
                @error('image_path')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>


        </div>

        <div class="form-actions">
            <a href="{{ route('index.product') }}" class="btn-cancel">إلغاء</a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> حفظ المنتج
            </button>
        </div>
    </form>
</div>

<style>
    .error {
        color: #f5576c;
        font-size: 0.8rem;
        margin-top: 5px;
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
        border: 1px solid rgba(255,255,255,0.06);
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

    // تحديث النص في الـ Toggle
    document.querySelectorAll('.toggle input').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const label = this.closest('.toggle').querySelector('.toggle-label');
            label.textContent = this.checked ? 'نعم' : 'لا';
        });
    });
</script>
@endpush
@endsection
