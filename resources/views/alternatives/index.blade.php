<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Alternatif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Tempat Kuliner</h3>
            <div>
                <a href="/" class="btn btn-secondary">Kembali ke Dashboard</a>
                <a href="{{ route('alternatives.create') }}" class="btn btn-primary">+ Tambah Data</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Tempat Kuliner</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatives as $alt)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $alt->code }}</td>
                                <td>{{ $alt->name }}</td>
                                <td>
                                    <a href="{{ route('alternatives.edit', $alt->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('alternatives.destroy', $alt->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
