<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        #preview {
            max-width: 200px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>Create Product</h2>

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

    <form action="{{ route('produk.store') }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" 
                   name="nama" 
                   class="form-control" 
                   value="{{ old('nama') }}"
                   placeholder="Enter product name">
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" 
                   name="harga" 
                   class="form-control" 
                   value="{{ old('harga') }}"
                   placeholder="Enter product price">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="deskripsi" 
                      class="form-control" 
                      placeholder="Product description">{{ old('deskripsi') }}</textarea>
        </div>

        @if(isset($kategoris))
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="kategori_id" class="form-select">
                <option value="">-- Choose Category --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" 
                   name="gambar" 
                   class="form-control" 
                   accept="image/*" 
                   onchange="previewImage(event)">
            
            <img id="preview" 
                 src="#" 
                 alt="Image Preview" 
                 class="img-thumbnail"
                 style="display:none;">
        </div>

        <button type="submit" class="btn btn-success">
            Save Product
        </button>
    </form>
</div>

<script>
    function previewImage(event) {
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(event.target.files[0]);
        preview.style.display = 'block';

        preview.onload = function () {
            URL.revokeObjectURL(preview.src);
        }
    }
</script>
</body>
</html>
