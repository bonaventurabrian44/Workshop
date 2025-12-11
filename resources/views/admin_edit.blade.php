<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit Produk</h2>

    <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" required>

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ $produk->kategori }}" required>

        <label>Harga</label>
        <input type="number" name="harga" value="{{ $produk->harga }}" required>

        <label>Jenis Kayu</label>
        <input type="text" name="jenis_kayu" value="{{ $produk->jenis_kayu }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ $produk->deskripsi }}</textarea>

        <label>Gambar Tambahan (bisa pilih banyak)</label>
        <input type="file" name="images[]" multiple>

        <p>Gambar Utama:</p>
        <img src="{{ asset($produk->gambar) }}" width="120">

        <p>Gambar Tambahan:</p>
        @foreach ($produk->images as $img)
            <img src="{{ asset('storage/' . $img->image_path) }}" width="100" style="margin-right:8px;">
        @endforeach

        <img src="{{ asset($produk->gambar) }}" width="120">

        <button type="submit">Update</button>
    </form>

</body>
</html>