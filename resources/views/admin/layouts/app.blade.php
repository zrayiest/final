<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <title>@yield('title')</title>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            padding-top: 56px;
            background-color: #f8f9fa;
            /* Warna background biar lebih soft */
        }

        .content-area {
            transition: 0.3s;
        }

        @media (max-width: 768px) {
            .content-area {
                margin-left: 0 !important;
            }
        }

        /* Mempercantik tampilan list error di SweetAlert */
        .swal-error-list {
            text-align: left;
            font-size: 0.9rem;
            background: #fff5f5;
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid #feb2b2;
        }

        label.required::after {
            content: " *";
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    @include('admin.layouts.navbar')
    @include('admin.layouts.sidebar')

    <!-- CONTENT AREA -->
    <div class="content-area p-4" style="margin-left:250px;">

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" id="alert-success" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        {{-- Notifikasi Error (Jika ada validasi gagal) --}}
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" id="alert-error" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </ul>
        </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tunggu sampai halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', function() {

            // Cari alert sukses
            const successAlert = document.getElementById('alert-success');
            if (successAlert) {
                // Hilangkan setelah 3 detik (3000 milidetik)
                setTimeout(function() {
                    // Gunakan cara Bootstrap untuk menutup alert dengan halus
                    const alert = new bootstrap.Alert(successAlert);
                    alert.close();
                }, 2000);
            }

            // Cari alert error (Opsional: error biasanya dibiarkan agar dibaca, 
            // tapi kalau mau dihilangkan juga, tinggal ikuti cara di atas)
        });
    </script>
    @stack('script')
</body>

</html>