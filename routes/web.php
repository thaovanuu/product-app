<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. TRANG CHỦ & DASHBOARD (Thống kê)
// Khi gõ http://127.0.0.1:8000/ hoặc có chữ /dashboard đều sẽ ra trang thống kê
Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard', [ProductController::class, 'dashboard']);

// 2. QUẢN LÝ SẢN PHẨM
// Lệnh resource này tự động tạo tất cả các route: index, create, store, edit, update, destroy
Route::resource('products', ProductController::class);

// 3. QUẢN LÝ DANH MỤC
// Lệnh này chỉ tạo 3 route cần thiết cho danh mục: hiển thị danh sách (index), thêm (store) và xóa (destroy)
Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);