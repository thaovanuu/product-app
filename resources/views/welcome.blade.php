<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào mừng đến với Product App</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Tự định nghĩa màu hồng nếu CDN gặp lỗi */
        .bg-custom-pink { background-color: #fff1f2; }
        .text-custom-pink { color: #db2777; }
    </style>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-lg w-full bg-white rounded-3xl shadow-2xl overflow-hidden p-10 border-t-8 border-pink-500">
        
        <div class="text-center mb-10">
            <div class="inline-block p-4 bg-pink-100 rounded-full mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h1 class="text-4xl font-black text-pink-600 tracking-tight">PRODUCT APP</h1>
            <p class="text-gray-500 mt-2 text-lg">Hệ thống quản lý sản phẩm thông minh</p>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <a href="{{ route('products.index') }}" 
               class="group relative flex items-center justify-center py-4 px-6 bg-pink-500 hover:bg-pink-600 text-white text-xl font-bold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-pink-200">
                <span>Xem danh sách sản phẩm</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>

            <a href="{{ route('products.create') }}" 
               class="flex items-center justify-center py-4 px-6 border-2 border-pink-500 text-pink-500 hover:bg-pink-50 text-lg font-semibold rounded-2xl transition-all duration-300">
                + Thêm sản phẩm mới
            </a>
        </div>

        <div class="mt-12 pt-6 border-t border-pink-100 text-center text-pink-300 text-sm">
            <p>Bài tập thực hành Chương 3 - Laravel ORM</p>
            <p class="font-bold">2026 &copy; Designed with ❤️</p>
        </div>
    </div>

</body>
</html>