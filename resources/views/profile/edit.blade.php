<h1>Edit Produk Kopi</h1>

<form action="/seller/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Nama Produk</label>
        <input type="text" name="name" value="{{ $product->name }}">
    </div>

    <br>

    <div>
        <label>Kategori</label>

        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>Deskripsi</label>
        <textarea name="description">{{ $product->description }}</textarea>
    </div>

    <br>

    <div>
        <label>Harga</label>
        <input type="number" name="price" value="{{ $product->price }}">
    </div>

    <br>

    <div>
        <label>Stok</label>
        <input type="number" name="stock" value="{{ $product->stock }}">
    </div>

    <br>

    <div>
        <label>Gambar Produk</label>
        <input type="file" name="image">

        @if($product->image)
            <br>
            <img src="{{ asset('storage/' . $product->image) }}" width="120">
        @endif
    </div>

    <br>

    <button type="submit">
        Update Produk
    </button>
</form>