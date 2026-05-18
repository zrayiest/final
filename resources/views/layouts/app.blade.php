<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Beranda Nasabah' }}</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- LEAFLET (WAJIB DI HEAD) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 70px;
        }

        label.required::after {
            content: " *";
            color: red;
            font-weight: bold;
        }

        .loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);

            display: flex;
            align-items: center;
            justify-content: center;

            z-index: 99999;
        }

        .loading-box {
            padding: 20px 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .loading-overlay {
            opacity: 0;
            transition: 0.2s ease;
        }

        .loading-overlay:not(.d-none) {
            opacity: 1;
        }
    </style>

    @stack('styles')
</head>

<div id="loadingOverlay" class="loading-overlay d-none">
    <div class="loading-box text-center">
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <div class="fw-semibold">Memproses...</div>
        <small class="text-muted">Mohon tunggu sebentar</small>
    </div>
</div>

<body>

    @include('layouts.navbar')

    <main>
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm"
            role="alert"
            style="position: fixed; top: 90px; right: 20px; z-index: 9999; min-width: 300px;">

            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm"
            role="alert"
            style="position: fixed; top: 90px; right: 20px; z-index: 9999; min-width: 300px;">

            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"></button>
        </div>
        @endif
        @yield('content')
    </main>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- LEAFLET JS (WAJIB TANPA DEFER) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- SCRIPT PAGE -->
    @stack('script')

</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const overlay = document.getElementById('loadingOverlay');

        function showLoader() {
            overlay.classList.remove('d-none');
            document.body.style.overflow = 'hidden';
        }

        function hideLoader() {
            overlay.classList.add('d-none');
            document.body.style.overflow = '';
        }

        // AUTO: semua form akan pakai loading
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                showLoader();
            });
        });

        // expose manual trigger kalau perlu
        window.showLoader = showLoader;
        window.hideLoader = hideLoader;

    });
</script>

</html>