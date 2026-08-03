@extends('admin.layout.layout')

@section('title', 'المنتجات - UrbanFit')
@section('page-title', 'المنتجات')

@section('content')

<div class="products-header">
    <form action="{{ route('products.index')}}" method="get">
        <div class="products-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="بحث عن منتج..." name="name" value="{{ request('name') }}" onchange="this.form.submit()">
            </div>
            <div>
                <select class="filter-select" id="categoryFilter" name="category_id" onchange="this.form.submit()">
                    <option value="">جميع التصنيفات</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select class="filter-select" id="statusFilter" name="status" onchange="this.form.submit()" style="">
                    <option value="" @selected($status==='letset')>الحالة</option>
                    <option value="1" @selected($status=== '1')>متاح</option>
                    <option value="0" @selected($status === '0')>غير متاح</option>
                </select>
            </div>


        </div>
    </form>
    <a href="{{ route('products.create') }}" class="btn-add">
        <i class="fas fa-plus"></i> إضافة منتج جديد
    </a>
</div>
@if (session()->has('success'))
<div class="alert alert-success">
    <i class="fas fa-circle-check"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if (session()->has('error'))
<div class="alert alert-error">
    <i class="fas fa-circle-exclamation"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<div class="products-grid-admin" id="productsGrid">
    @forelse($products as $product)
    <div class="product-card-admin" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
        <div class="product-image-admin">
            @if($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
            @else
            <i class="fas fa-image"></i>
            @endif
            <span class="product-status {{$product->quantity  >  0   ? 'active' : 'inactive' }}">
                {{ $product->stutas  ? 'غير متاح' : ' متاح'  }}
            </span>
        </div>
        <div class="product-info-admin">
            <h4>{{ $product->name }}</h4>
            <p class="product-price-admin">{{ number_format($product->price, 2) }} شيكل</p>
            @if($product->size)
            <p class="product-size-admin">المقاس: {{ $product->size }}</p>
            @endif
            <p class="product-category">التصنيف: {{ $product->category->name ?? 'بدون تصنيف' }}</p>


            <div class="product-actions-admin">
                <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> تعديل
                </a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">
                        <i class="fas fa-trash"></i> حذف
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>لا توجد منتجات</h3>
        <p>أضف منتجك الأول الآن</p>
        <a href="{{ route('products.create') }}" class="btn-primary">إضافة منتج</a>
    </div>
    @endforelse
</div>

<div class="pagination-wrapper">
    {{ $products->links() }}
</div>

<style>
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e7e9f2;
    }

    .empty-state i {
        font-size: 4rem;
        color: #d1d5db;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        color: #1f2937;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #6b7280;
        margin-bottom: 25px;
    }

    .product-image-admin img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 12px;
    }

    .pagination-wrapper {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper .pagination {
        display: flex;
        gap: 8px;
        list-style: none;
    }

    .pagination-wrapper .pagination li a,
    .pagination-wrapper .pagination li span {
        padding: 8px 16px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        color: rgba(255, 255, 255, 0.6);
        transition: 0.3s;
    }

    .pagination-wrapper .pagination li.active span {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border-color: transparent;
    }

    .pagination-wrapper .pagination li a:hover {
        background: rgba(255, 255, 255, 0.06);
        color: #fff;
    }
</style>

@push('scripts')
<script>
    
</script>
@endpush
@endsection
