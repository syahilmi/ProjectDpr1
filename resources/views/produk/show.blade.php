<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-3">Product Details</h2>

    <a href="{{ route('produk.index') }}" class="btn btn-secondary mb-3">← Back</a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="200">Product Image</th>
                    <td>
                        @if($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}" 
                                 width="150" 
                                 class="img-thumbnail"
                                 alt="Product Image">
                        @else
                            <span class="text-muted">No image available</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Product Name</th>
                    <td>{{ $produk->nama }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td>{{ $produk->kategori->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Price</th>
                    <td>
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $produk->deskripsi ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
</body>
</html>
