<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UTS Pem Web')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-biodata { border: 0; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.08); overflow: hidden; min-height: 686px; }
        .card-biodata .foto { width: 100%; height: 416px; object-fit: cover; object-position: top; background: #e9ecef; }
        .card-biodata .card-body { display: flex; flex-direction: column; }
        .card-biodata .deskripsi { font-size: .875rem; color: #555; }
        .card-biodata .aksi { margin-top: auto; border-top: 1px solid #dee2e6; padding-top: 1rem; }
        .card-tambah { align-items: center; justify-content: center; }
        .btn-tambah {
            width: 115px; height: 115px; border-radius: 50%;
            background: linear-gradient(135deg, #6fbf6f 0%, #8fd08f 35%, #5fae5f 60%, #7cc47c 100%);
            color: #fff; font-size: 4rem; font-weight: 200; line-height: 1; text-decoration: none;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: transform .15s;
        }
        .btn-tambah:hover { transform: scale(1.06); color: #fff; }
        footer .nav-link { color: #555; }
    </style>
</head>
<body>

    @include('layouts.navbar')

    <main class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
