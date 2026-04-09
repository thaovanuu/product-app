@extends('layouts.app')

@section('content')
<div class="container mb-5">
    <h2 class="mb-4 fw-bold" style="color: #db2777;">📊 Dashboard Thống Kê</h2>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card p-4 text-center shadow-sm" style="border-radius: 15px; border-top: 5px solid #db2777;">
                <h4 class="text-muted mb-3">Tổng số sản phẩm</h4>
                <h1 class="display-4 fw-bold" style="color: #db2777;">{{ $totalProducts }}</h1>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4 text-center shadow-sm" style="border-radius: 15px; border-top: 5px solid #f9a8d4;">
                <h4 class="text-muted mb-3">Tổng số danh mục</h4>
                <h1 class="display-4 fw-bold" style="color: #db2777;">{{ $totalCategories }}</h1>
            </div>
        </div>
    </div>

    <div class="card p-4 shadow-sm" style="border-radius: 15px; border: none;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold" style="color: #be185d;">✨ 5 Sản phẩm mới nhất</h4>
            <a href="{{ route('products.index') }}" class="btn btn-sm rounded-pill px-3" style="background-color: #fce7f3; color: #db2777; font-weight: bold;">
                Xem tất cả ➔
            </a>
        </div>
        
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Ngày thêm</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestProducts as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50" class="rounded shadow-sm" style="object-fit: cover;">
                        @else
                            <span class="badge bg-secondary">No image</span>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $product->name }}</td>
                    <td class="text-danger">{{ number_format($product->price) }}đ</td>
                    <td>
                        <span class="badge rounded-pill text-dark" style="background-color: #fbcfe8;">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $product->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($latestProducts->isEmpty())
            <div class="text-center text-muted py-3">Chưa có sản phẩm nào.</div>
        @endif
    </div>
</div>
@endsection