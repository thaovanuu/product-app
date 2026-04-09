@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #fce7f3; color: #db2777; border: 1px solid #f9a8d4;">
        <strong>🎀 Thông báo:</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif