@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm" style="border-radius: 20px; border: none;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #db2777;">🛍️ Danh Sách Sản Phẩm</h2>
        <a href="{{ route('products.create') }}" class="btn text-white fw-bold rounded-pill px-4 shadow" style="background-color: #db2777;">
            + Thêm Sản Phẩm
        </a>
    </div>

    <div class="p-3 mb-4 rounded" style="background-color: #fce7f3;">
        <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control rounded-pill border-pink-300" 
                       placeholder="🔍 Tìm kiếm sản phẩm theo tên..." 
                       value="{{ request('search') }}">
            </div>
            
            <div class="col-md-4">
                <select name="sort" class="form-select rounded-pill border-pink-300">
                    <option value="">✨ Sắp xếp mặc định (Mới nhất)</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>📈 Giá: Thấp-Cao</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>📉 Giá: Cao-Thấp</option>
                </select>
            </div>
            
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn text-white fw-bold rounded-pill" style="background-color: #be185d;">
                    Lọc dữ liệu
                </button>
            </div>
        </form>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Danh mục</th>
                <th class="text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" width="60" height="60" class="rounded shadow-sm" style="object-fit: cover;">
                    @else
                        <span class="badge bg-secondary">No Image</span>
                    @endif
                </td>
                <td class="fw-bold text-dark">{{ $product->name }}</td>
                <td class="text-danger fw-bold">{{ number_format($product->price) }}đ</td>
                <td>{{ $product->quantity }}</td>
                <td>
                    <span class="badge rounded-pill text-dark" style="background-color: #fbcfe8;">
                        {{ $product->category->name }}
                    </span>
                </td>
                <td class="text-center">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">✏️ Sửa</a>
                    
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">🗑️ Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                    Không tìm thấy sản phẩm nào phù hợp. 😢
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $products->links() }}
    </div>
</div>
@endsection