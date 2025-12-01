<!DOCTYPE html>
<html lang="id">

<head>
    <title>Form Penilaian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width: 700px;">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Form Penilaian: {{ $alternative->name }}</h5>
                <small>Penilai: {{ $user->name }}</small>
            </div>
            <div class="card-body">
                <form action="{{ route('assessments.update', [$user->id, $alternative->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="alert alert-info py-2 small">
                        Isi nilai dengan skala <strong>1 sampai 5</strong>.
                    </div>

                    @foreach ($criteria as $c)
                        <div class="mb-3 row">
                            <label class="col-sm-8 col-form-label">
                                <strong>{{ $c->code }} - {{ $c->name }}</strong>
                                <br>
                                <span class="text-muted small">Tipe: {{ $c->type }}</span>
                            </label>
                            <div class="col-sm-4">
                                <select name="scores[{{ $c->id }}]" class="form-select" required>
                                    <option value="">Pilih...</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}"
                                            {{ isset($currentAssessments[$c->id]) && $currentAssessments[$c->id] == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg">Simpan Penilaian</button>
                        <a href="{{ route('assessments.list', $user->id) }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
