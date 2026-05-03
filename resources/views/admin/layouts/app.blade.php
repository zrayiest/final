<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            padding-top: 56px;
            /* biar gak ketutup navbar */
        }

        @media (max-width: 768px) {
            .content-area {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body>
    @include('admin.layouts.navbar')
    @include('admin.layouts.sidebar')

    <!-- CONTENT -->
    <div class="content-area p-4" style="margin-left:250px;">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>