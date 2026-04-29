<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Bankeliring BSIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="text-center mb-5">
                    <i class="bi bi-person-plus display-4 text-primary mb-4"></i>
                    <h1 class="h4 fw-bold mb-3">Daftar Akun Nasabah</h1>
                    <p class="lead text-muted">Isi form di bawah untuk membuat akun</p>
                </div>

                @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                    @endforeach
                </div>
                @endif

                <div class="card">
                    <div class="card-body p-4">
                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="Nama lengkap" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="email@example.com" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">WhatsApp</label>
                                <input type="tel" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror"
                                    value="{{ old('no_telp') }}" placeholder="08123456789" required>
                                @error('no_telp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_nasabah" class="form-select @error('kategori_nasabah') is-invalid @enderror" required>
                                    <option value="">Pilih</option>
                                    <option value="1" {{ old('kategori_nasabah') == '1' ? 'selected' : '' }}>Individu</option>
                                    <option value="2" {{ old('kategori_nasabah') == '2' ? 'selected' : '' }}>Instansi</option>
                                </select>
                                @error('kategori_nasabah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Min 8 karakter" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Ulangi password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">Daftar</button>

                            <div class="text-center">
                                <p class="small mb-0">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}">Masuk</a>
                                </p>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-house me-1"></i>
                                    Kembali ke Dashboard
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>