<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Dùng để xóa ảnh cũ

class ProductController extends Controller
{
    /**
     * 1. DASHBOARD - Trang thống kê tổng quan
     */
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $latestProducts = Product::with('category')->latest()->take(5)->get();

        return view('products.dashboard', compact('totalProducts', 'totalCategories', 'latestProducts'));
    }

    /**
     * 2. INDEX - Hiển thị danh sách, Tìm kiếm & Sắp xếp
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Tìm kiếm theo tên
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sắp xếp theo giá
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('price', 'asc'); // Tăng dần
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('price', 'desc'); // Giảm dần
            } else {
                $query->latest(); // Mới nhất
            }
        } else {
            $query->latest(); // Mặc định là mới nhất
        }

        // Phân trang (5 sản phẩm/trang) và giữ lại tham số tìm kiếm
        $products = $query->paginate(5)->appends($request->query());
        
        return view('products.index', compact('products'));
    }

    /**
     * 3. CREATE - Hiển thị form thêm sản phẩm
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * 4. STORE - Xử lý lưu sản phẩm mới vào Database
     */
    public function store(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048' // Tối đa 2MB
        ]);

        // Nếu có up ảnh thì lưu ảnh vào thư mục storage/app/public/products
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công! 🌸');
    }

    /**
     * 5. EDIT - Hiển thị form chỉnh sửa sản phẩm
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * 6. UPDATE - Xử lý cập nhật thông tin sản phẩm
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        // Nếu người dùng up ảnh mới
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ đi cho đỡ rác máy
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Lưu ảnh mới
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công! ✨');
    }

    /**
     * 7. DESTROY - Xử lý xóa sản phẩm
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Trước khi xóa sản phẩm thì xóa luôn ảnh trong thư mục
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công! 🗑️');
    }
}