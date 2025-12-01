<!DOCTYPE html>
<html lang="id">

<head>
    <title>Pilih Penilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h3>Input Penilaian - Pilih Juri</h3>
        <a href="/" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>

        <div class="row">
            @foreach ($users as $user)
                <div class="col-md-3">
                    <div class="card shadow-sm mb-3">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $user->name }}</h5>
                            <p class="text-muted">{{ $user->jabatan }}</p>
                            <a href="{{ route('assessments.list', $user->id) }}" class="btn btn-primary w-100">Mulai
                                Menilai</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>

</html>
