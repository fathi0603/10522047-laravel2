<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Pelanggan</h2>

    <form action="/pelanggan/{{ $pelanggan->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text"
                   name="nama_lengkap"
                   class="form-control"
                   value="{{ $pelanggan->nama_lengkap }}">
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
                <option value="Laki-laki" {{ $pelanggan->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="Perempuan" {{ $pelanggan->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Nomor HP</label>
            <input type="text"
                   name="nomor_hp"
                   class="form-control"
                   value="{{ $pelanggan->nomor_hp }}">
        </div>

        <div class="mb-3">
            <label>Alamat Email</label>
            <input type="email"
                   name="alamat_email"
                   class="form-control"
                   value="{{ $pelanggan->alamat_email }}">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="/pelanggan" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>