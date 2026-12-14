<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Data Anggota Organisasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h5 class="mb-0 fw-bold">🔐 Login Sistem Organisasi</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger py-2">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email / Username</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@localhost.com') }}" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" value="@dmin#123" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">Masuk ke Aplikasi</button>
                        </form>

                        <div class="alert alert-info mt-3 mb-0 small">
                            <strong>Akun Demo Siap Pakai:</strong><br>
                            Email: <code>admin@localhost.com</code><br>
                            Password: <code>@dmin#123</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
