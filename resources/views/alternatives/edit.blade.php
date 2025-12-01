<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Alternatif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <h3>Edit Data Kuliner</h3>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('alternatives.update', $alternative->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Kode</label>
                        <input type="text" name="code" class="form-control" value="{{ $alternative->code }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Nama Tempat Kuliner</label>
                        <input type="text" name="name" class="form-control" value="{{ $alternative->name }}"
                            required>
                    </div>

                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="{{ route('alternatives.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
