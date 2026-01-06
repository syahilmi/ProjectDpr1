<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Product List</h2>
    <form method="GET" action="{{ route('produk.index') }}" 
          class="mb-3 d-flex" style="gap:10px; max-width:400px;">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Search products..." 
               class="form-control">
        <button type="submit" class="btn btn-secondary">Search</button>
        <a href="{{ route('produk.index') }}" class="btn btn-light">Reset</a>
    </form>

    <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
        Add Product
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produks as $key => $produk)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($produk->gambar)
                        <img src="{{ asset('storage/'.$produk->gambar) }}" 
                             width="80" 
                             alt="Product Image">
                    @else
                        -
                    @endif
                </td>

                <td>{{ $produk->nama }}</td>

                <td>{{ $produk->kategori->nama ?? '-' }}</td>

                <td>
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </td>

                <td>{{ $produk->deskripsi ?? '-' }}</td>

                <td>
                    <a href="{{ route('produk.show', $produk->id) }}" 
                       class="btn btn-info btn-sm mb-1">
                        Detail
                    </a>

                    <a href="{{ route('produk.edit', $produk->id) }}" 
                       class="btn btn-warning btn-sm mb-1">
                        Edit
                    </a>

                    <form action="{{ route('produk.destroy', $produk->id) }}" 
                          method="POST" 
                          style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm mb-1"
                                onclick="return confirm('Are you sure you want to delete this product?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">
                    No products found
                    {{ request('search') ? 'for keyword "'.request('search').'"' : '' }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $produks->withQueryString()->links() }}
    </div>
</div>
</body>
</html>
