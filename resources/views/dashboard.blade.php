<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GDSS Kuliner Makassar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">GDSS KULINER</a>
            <div class="d-flex align-items-center">
                @auth
                    <span class="text-white me-3">
                        Halo, {{ Auth::user()->name }}
                        <span class="badge bg-warning text-dark">{{ Auth::user()->role }}</span>
                    </span>

                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('alternatives.index') }}" class="btn btn-sm btn-light text-primary fw-bold me-2">
                            Kelola Data
                        </a>
                    @endif

                    @if (Auth::user()->role == 'dm')
                        <a href="{{ route('assessments.list', Auth::user()->id) }}"
                            class="btn btn-sm btn-light text-primary fw-bold me-2">
                            Mulai Menilai
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-4">

        @if ($top_resto)
            <div class="card bg-white border-0 shadow-sm mb-4 text-center p-4">
                <h5 class="text-muted">Rekomendasi Terbaik</h5>
                <h1 class="display-4 fw-bold text-primary">{{ $top_resto['name'] }}</h1>
                <p class="lead">Kode: {{ $top_resto['code'] }} | Total Poin Borda: {{ $top_resto['total_points'] }}
                </p>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Peringkat Tempat Kuliner (Metode Borda)</h5>
                <div>
                    <span class="text-muted small me-2">Lihat Detail Hitungan DM:</span>
                    <a href="{{ route('topsis.detail', 1) }}" class="btn btn-sm btn-outline-primary">DM 1</a>
                    <a href="{{ route('topsis.detail', 2) }}" class="btn btn-sm btn-outline-primary">DM 2</a>
                    <a href="{{ route('topsis.detail', 3) }}" class="btn btn-sm btn-outline-primary">DM 3</a>
                    <a href="{{ route('topsis.detail', 4) }}" class="btn btn-sm btn-outline-primary">DM 4</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="10%">Peringkat</th>
                                <th width="15%">Kode</th>
                                <th>Nama Tempat Kuliner</th>
                                <th class="text-center" width="20%">Total Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rankings as $resto)
                                <tr class="{{ $loop->first ? 'table-warning fw-bold' : '' }}">
                                    <td class="text-center">#{{ $resto['rank'] }}</td>
                                    <td><span class="badge bg-secondary">{{ $resto['code'] }}</span></td>
                                    <td>{{ $resto['name'] }}</td>
                                    <td class="text-center fw-bold">{{ $resto['total_points'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</body>

</html>
