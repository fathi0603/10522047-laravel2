<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Produk</h2>
<form action="/produk/{{ $produk->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
    <label>Kategori Produk</label>

    <select name="id_kategori_produk" class="form-control">

        @foreach($kategori as $k)

            <option value="{{ $k->id }}"
                {{ $produk->id_kategori_produk == $k->id ? 'selected' : '' }}>

                {{ $k->nama_kategori }}

            </option>

        @endforeach

    </select>

</div>

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   class="form-control"
                   value="{{ $produk->nama_produk }}">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                    name="stok"
                    class="form-control"
                    value="{{ $produk->stok_produk }}">
        </div>

        <div class="mb-3">
            <label>Harga Produk</label>
            <input type="number"
                   name="harga_produk"
                   class="form-control"
                   value="{{ $produk->harga_produk }}">
        </div>

        <div class="mb-3">
            <label>Foto Produk</label><br>

            @if($produk->foto_produk)
                <img src="{{ asset('storage/' . $produk->foto_produk) }}" width="100" class="mb-2">
            @endif

            <input type="file" name="foto_produk" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="/produk" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>