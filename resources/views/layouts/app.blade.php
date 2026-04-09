<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Pink Product App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff1f2; }
        .pink-nav { background-color: #db2777 !important; }
        .card { border-radius: 20px; border: none; box-shadow: 0 10px 15px rgba(0,0,0,0.05); }
        .nav-link { color: #fbcfe8 !important; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: white !important; transform: scale(1.05); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark pink-nav mb-4 shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🌸 MY PRODUCT APP</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-bold {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">📊 Dashboard</a>
                    </li>
                    <li class="nav-item">
        <a class="nav-link fw-bold {{ request()->routeIs('categories.*') ? 'active' : '' }}" 
           href="{{ route('categories.index') }}">📂 Danh mục</a>
    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold {{ request()->routeIs('products.*') ? 'active' : '' }}" 
                           href="{{ route('products.index') }}">🛍️ Sản Phẩm</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" style="background-color: #fce7f3; color: #db2777; border-color: #f9a8d4;">
                🎀 <strong>Thông báo:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>