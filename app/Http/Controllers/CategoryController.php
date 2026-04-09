<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Hiển thị danh sách và form thêm
    public function index()
    {
        $categories = Category::latest()->get();
        return view('categories.index', compact('categories'));
    }

    // Xử lý lưu danh mục mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ], [
            'name.required' => 'Bạn chưa nhập tên danh mục!',
            'name.unique' => 'Danh mục này đã tồn tại rồi!'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Thêm danh mục thành công! 🎀');
    }

    // Xử lý xóa danh mục
    public function destroy(Category $category)
    {
        // Kiểm tra an toàn: Nếu danh mục đang có sản phẩm thì không cho xóa
        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Không thể xóa! Danh mục này đang chứa sản phẩm.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Đã xóa danh mục thành công! 🗑️');
    }
}