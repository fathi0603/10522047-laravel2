<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Data Pelanggan</h2>

    <a href="/pelanggan/create" class="btn btn-primary mb-3">Tambah Pelanggan</a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Nomor HP</th>
            <th>Alamat Email</th>
            <th>Aksi</th>
            <th>Foto</th>
        </tr>

        @foreach($pelanggan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_lengkap }}</td>
            <td>{{ $p->jenis_kelamin }}</td>
            <td>{{ $p->nomor_hp }}</td>
            <td>{{ $p->alamat_email }}</td>
            <td>
                <a href="/pelanggan/{{ $p->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/pelanggan/{{ $p->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
            <td>
                @if($p->foto_pelanggan)
                    <img src="{{ asset('storage/' . $p->foto_pelanggan) }}" width="80">
                @else
                    <img src="https://via.placeholder.com/80?text=Pelanggan" width="80">
                @endif
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>