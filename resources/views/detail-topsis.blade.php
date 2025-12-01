<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail TOPSIS - {{ $user->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <a href="/" class="btn btn-secondary mb-3">&larr; Kembali ke Dashboard</a>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0">Hasil Perhitungan TOPSIS</h4>
                <small>Decision Maker: <strong>{{ $user->name }}</strong> ({{ $user->jabatan }})</small>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Ranking</th>
                            <th>Alternatif</th>
                            <th>Jarak Positif (D+)</th>
                            <th>Jarak Negatif (D-)</th>
                            <th>Nilai Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rank = 1; @endphp
                        @foreach ($results as $res)
                            <tr>
                                <td>#{{ $rank++ }}</td>
                                <td>
                                    <strong>{{ $res['alternative_name'] }}</strong>
                                    <br><small class="text-muted">{{ $res['alternative_code'] }}</small>
                                </td>
                                <td>{{ number_format($res['d_plus'], 4) }}</td>
                                <td>{{ number_format($res['d_minus'], 4) }}</td>
                                <td class="fw-bold text-primary">{{ number_format($res['preference'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>
