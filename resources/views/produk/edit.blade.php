<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Product</h2>

    <a href="{{ route('produk.index') }}" class="btn btn-secondary mb-3">
        ← Back
    </a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error) 
                    <li>{{ $error }}</li> 
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.update', $produk->id) }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" 
                   name="nama" 
                   class="form-control" 
                   value="{{ old('nama', $produk->nama) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" 
                   name="harga" 
                   class="form-control" 
                   value="{{ old('harga', $produk->harga) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="deskripsi" 
                      class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        @if(isset($kategoris))
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="kategori_id" class="form-select">
                <option value="">-- Choose Category --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="gambar" class="form-control mb-2">

            @if($produk->gambar)
                <img src="{{ asset('storage/'.$produk->gambar) }}" 
                     width="150" 
                     class="img-thumbnail"
                     alt="Product Image">
            @endif
        </div>

        <button type="submit" class="btn btn-success">
            Update Product
        </button>
    </form>
</div>
</body>
</html>
