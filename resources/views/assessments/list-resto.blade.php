<!DOCTYPE html>
<html lang="id">

<head>
    <title>Daftar Restoran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <h4>Penilaian oleh: {{ $user->name }}</h4>
                <small>Silakan pilih restoran untuk diberi nilai.</small>
            </div>
            <a href="{{ route('assessments.index') }}" class="btn btn-secondary">Ganti Juri</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Restoran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatives as $alt)
                            <tr>
                                <td>{{ $alt->code }}</td>
                                <td>{{ $alt->name }}</td>
                                <td class="text-center">
                                    <a href="{{ route('assessments.edit', [$user->id, $alt->id]) }}"
                                        class="btn btn-sm btn-warning fw-bold">
                                        Beri Nilai &rarr;
                                    </a>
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
