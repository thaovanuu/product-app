@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-5 border-pink-200 border-2" style="background: white; border-radius: 20px;">
            <h2 class="text-center mb-4" style="color: #db2777;">📝 Chỉnh sửa: {{ $product->name }}</h2>

            @if ($errors->any())
                <div class="alert alert-danger" style="background-color: #fee2e2; color: #b91c1c;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <div class="mb-3">
                    <label class="form-label fw-bold">Tên sản phẩm</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Giá bán</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Số lượng</label>
                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Danh mục</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Ảnh hiện tại</label><br>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" width="100" class="mb-2 rounded shadow-sm">
                    @endif
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted">Chỉ chọn tệp nếu bạn muốn đổi ảnh mới.</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow" style="background-color: #db2777; border: none;">
                        Lưu thay đổi 🌸
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-light rounded-pill">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection