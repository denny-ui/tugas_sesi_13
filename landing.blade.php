<!DOCTYPE html>
<html>
<head>
    <title>Toko Bangunan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h1 class="text-center mb-4">Toko Bangunan</h1>

    <!-- Daftar Kategori -->
    <div class="mb-4">
        <h4>Kategori</h4>
        <ul class="list-inline">
            @foreach($categories as $category)
                <li class="list-inline-item badge bg-primary p-2">{{ $category->name }}</li>
            @endforeach
        </ul>
    </div>

    <!-- Produk -->
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $product->image ?? 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($product->description, 60) }}</p>
                        <p class="fw-bold">Rp {{ number_format($product->price,0,',','.') }}</p>
                        <span class="badge bg-success">{{ $product->category->name }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>

</body>
</html>
