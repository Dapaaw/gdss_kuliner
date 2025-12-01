<!DOCTYPE html>
<html lang="id">

<head>
    <title>Login GDSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .card-login {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>

<body>
    <div class="card card-login shadow-sm border-0">
        <div class="card-body p-4">
            <h3 class="text-center mb-4 text-primary fw-bold">Login GDSS</h3>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="dm1@dispar.com">
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="******">
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>
            <div class="text-center mt-3 small text-muted">
                Sistem Pendukung Keputusan Kuliner Makassar
            </div>
        </div>
    </div>
</body>

</html>
