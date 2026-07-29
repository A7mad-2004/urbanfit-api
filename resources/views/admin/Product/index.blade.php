@extends('admin.layout.layout')

@section('title', 'المنتجات - UrbanFit')
@section('page-title', 'المنتجات')

@section('content')

<div class="products-header">
    <form action="{{ route('index.product')}}" method="get">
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
                <select class="filter-select" id="statusFilter" name="status" onchange="this.form.submit()" style="background-color: bl;">
                    <option value="" @selected($status==='letset')>الحالة</option>
                    <option value="1" @selected($status=== '1')>متاح</option>
                    <option value="0" @selected($status === '0')>غير متاح</option>
                </select>
            </div>


        </div>
    </form>
    <a href="{{ route('admin.product.create') }}" class="btn-add">
        <i class="fas fa-plus"></i> إضافة منتج جديد
    </a>
</div>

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
                <a href="{{ route('admin.product.edit', $product->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> تعديل
                </a>
                <button type="button" class="btn-delete" data-product-id="{{ $product->id }}">
                    <i class="fas fa-trash"></i> حذف
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <h3>لا توجد منتجات</h3>
        <p>أضف منتجك الأول الآن</p>
        <a href="{{ route('admin.product.create') }}" class="btn-primary">إضافة منتج</a>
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
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .empty-state i {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.1);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: rgba(255, 255, 255, 0.4);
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
    // حذف منتج
    // function deleteProduct(id) {
    //     if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
    //         fetch(`/admin/products/${id}`, {
    //                 method: 'DELETE',
    //                 headers: {
    //                     'X-CSRF-TOKEN': '{{ csrf_token() }}',
    //                     'Content-Type': 'application/json'
    //                 }
    //             })
    //             .then(response => response.json())
    //             .then(data => {
    //                 if (data.success) {
    //                     location.reload();
    //                 } else {
    //                     alert('حدث خطأ أثناء الحذف');
    //                 }
    //             });
    //     }
    // }

    // document.addEventListener('click', function(event) {
    //     const deleteButton = event.target.closest('.btn-delete');
    //     if (deleteButton) {
    //         deleteProduct(deleteButton.dataset.productId);
    //     }
    // });
</script>
@endpush
@endsection