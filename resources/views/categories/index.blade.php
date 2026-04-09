@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4 fw-bold text-center" style="color: #db2777;">📂 Quản Lý Danh Mục</h2>

        @if(session('error'))
            <div class="alert alert-danger" style="background-color: #fee2e2; color: #b91c1c;">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <div class="card p-4 mb-4 shadow-sm" style="border-radius: 15px; border: 2px dashed #f9a8d4;">
            <form action="{{ route('categories.store') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="text" name="name" class="form-control" placeholder="Nhập tên danh mục mới (vd: Phụ kiện, Tai nghe...)" required>
                <button type="submit" class="btn text-white fw-bold" style="background-color: #db2777; white-space: nowrap;">
                    + Thêm mới
                </button>
            </form>
            @error('name')
                <small class="text-danger mt-2">{{ $message }}</small>
            @enderror
        </div>

        <div class="card p-4 shadow-sm" style="border-radius: 15px; border: none;">
            <table class="table align-middle">
                <thead class="table-light" style="background-color: #fce7f3;">
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Số SP đang có</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td class="text-muted">#{{ $cat->id }}</td>
                        <td class="fw-bold" style="color: #be185d;">{{ $cat->name }}</td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">{{ $cat->products()->count() }}</span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if($categories->isEmpty())
                <div class="text-center text-muted py-3">Bạn chưa có danh mục nào.</div>
            @endif
        </div>
    </div>
</div>
@endsection