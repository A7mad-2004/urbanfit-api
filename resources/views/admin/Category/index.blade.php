@extends('admin.layout.layout')

@section('title', 'التصنيفات - UrbanFit')
@section('page-title', 'التصنيفات')

@section('content')

<div class="products-header">
    <form action="{{ route('categories.index')}}" method="get">
        <div class="products-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="بحث عن تصنيف..." name="name" value="{{ request('name') }}" onchange="this.form.submit()">
            </div>
        </div>
    </form>
    <a href="{{ route('categories.create') }}" class="btn-add">
        <i class="fas fa-plus"></i> إضافة تصنيف جديد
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

<div class="products-grid-admin" id="categoriesGrid">
    @forelse($categories as $category)
    <div class="product-card-admin" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
        <div class="product-image-admin">
            @if($category->image)
            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
            @else
            <i class="fas fa-tags"></i>
            @endif
        </div>
        <div class="product-info-admin">
            <h4>{{ $category->name }}</h4>
            <p class="product-category">عدد المنتجات: {{ $category->products_count }}</p>

            <div class="product-actions-admin">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> تعديل
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا التصنيف؟');">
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
        <i class="fas fa-tags"></i>
        <h3>لا توجد تصنيفات</h3>
        <p>أضف تصنيفك الأول الآن</p>
        <a href="{{ route('categories.create') }}" class="btn-primary">إضافة تصنيف</a>
    </div>
    @endforelse
</div>

<div class="pagination-wrapper">
    {{ $categories->links() }}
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

@endsection
