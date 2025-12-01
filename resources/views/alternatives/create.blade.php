<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Alternatif Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <h3>Tambah Tempat Kuliner Baru</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <form action="{{ route('alternatives.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Kode (Contoh: A36)</label>
                        <input type="text" name="code" class="form-control" placeholder="Masukkan kode unik..."
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Nama Tempat Kuliner</label>
                        <input type="text" name="name" class="form-control"
                            placeholder="Masukkan nama restoran..." required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                    <a href="{{ route('alternatives.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
